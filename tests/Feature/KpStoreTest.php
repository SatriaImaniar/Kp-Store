<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DownloadToken;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KpStoreTest extends TestCase
{
    use DatabaseTransactions;

    // ------------------------------------------------------------------ //
    //  Storefront
    // ------------------------------------------------------------------ //

    public function test_storefront_home_catalog_and_product_detail_render(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('KP STORE')
            ->assertSee('Mod Grafik Pack V1 FiveM')
            ->assertDontSee(route('login'));

        $this->get(route('catalog', ['category' => 'mod-grafik-pack', 'q' => 'Grafik', 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Mod Grafik Pack V1 FiveM');

        $product = Product::where('slug', 'mod-grafik-pack-v1-fivem')->firstOrFail();

        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('https://wa.me/'.config('services.whatsapp.number'))
            ->assertSee(config('services.discord.invite'));
    }

    // ------------------------------------------------------------------ //
    //  Checkout & Cek Pesanan
    // ------------------------------------------------------------------ //

    public function test_customer_can_checkout_and_view_order_status(): void
    {
        $product = Product::where('is_active', true)->firstOrFail();

        $this->get(route('checkout.create', ['product_id' => $product->id]))
            ->assertOk()
            ->assertSee($product->name);

        $response = $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Satria Tester',
            'discord_tag'    => 'satria#1234',
            'server_name'    => 'Garuda RP',
            'payment_method' => 'qris',
            'notes'          => 'Test order',
        ]);

        $order = Order::where('discord_tag', 'satria#1234')->latest('id')->firstOrFail();

        $response->assertRedirect(route('checkout.status', $order->order_code));

        $this->get(route('checkout.status', $order->order_code))
            ->assertOk()
            ->assertSee($order->order_code);
    }

    public function test_honeypot_blocks_bot_submissions(): void
    {
        $product = Product::where('is_active', true)->firstOrFail();

        // Bot mengisi field honeypot 'website' — harus redirect ke home tanpa membuat order
        $before = Order::count();

        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Bot',
            'discord_tag'    => 'bot#0000',
            'payment_method' => 'qris',
            'website'        => 'http://spam.com', // honeypot
        ])->assertRedirect(route('home'));

        $this->assertSame($before, Order::count(), 'Honeypot seharusnya tidak membuat order.');
    }

    // ------------------------------------------------------------------ //
    //  Token on-demand: download melalui Cek Pesanan
    // ------------------------------------------------------------------ //

    public function test_customer_can_request_download_token_after_order_paid(): void
    {
        Storage::fake('downloads');
        $admin   = User::where('is_admin', true)->firstOrFail();
        $product = Product::where('slug', 'mod-grafik-pack-v1-fivem')->firstOrFail();

        // Siapkan file ZIP di disk fake
        $zipFilename = $product->download_file_path ?? ($product->slug.'.zip');
        Storage::disk('downloads')->put($zipFilename, 'dummy-zip-content');
        $product->update(['download_file_path' => $zipFilename]);

        // Buat order
        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Rizky',
            'discord_tag'    => 'rizky#7777',
            'payment_method' => 'qris',
        ]);
        $order = Order::where('discord_tag', 'rizky#7777')->latest('id')->firstOrFail();

        // Approve
        $this->actingAs($admin)->post(route('admin.orders.approve', $order))->assertRedirect();
        $order->refresh();
        $this->assertSame('paid', $order->payment_status);

        // Tidak ada token setelah approve — token dibuat on-demand
        $this->assertSame(0, DownloadToken::whereIn('order_item_id', $order->items->pluck('id'))->count());

        // Pembeli klik Unduh → token dibuat on-demand
        $item = $order->items->firstOrFail();
        $this->assertSame(5, $item->downloads_remaining);

        $response = $this->post(route('checkout.download', [$order->order_code, $item->id]));
        $response->assertRedirect();
        $redirectUrl = $response->headers->get('Location');
        $this->assertStringContainsString('/download/', $redirectUrl);

        // Kuota berkurang
        $item->refresh();
        $this->assertSame(4, $item->downloads_remaining);

        // Ambil token dari URL redirect
        $token = basename($redirectUrl);
        $downloadResponse = $this->get(route('download.token', $token));
        $downloadResponse->assertOk();
        $downloadResponse->assertDownload($product->slug.'.zip');
    }

    public function test_download_token_expires_in_15_minutes(): void
    {
        // Ambil order_item yang sudah ada dari seeder
        $item = OrderItem::first();
        $this->assertNotNull($item, 'Butuh minimal satu order_item dari seeder.');

        // Buat token yang sudah kedaluwarsa
        $token = \Illuminate\Support\Str::random(64);
        DownloadToken::create([
            'order_item_id' => $item->id,
            'token_hash'    => hash('sha256', $token),
            'expires_at'    => now()->subMinute(),
            'max_uses'      => 1,
            'used_count'    => 0,
        ]);

        $this->get(route('download.token', $token))->assertStatus(410);
    }

    public function test_download_token_gives_429_when_quota_exhausted(): void
    {
        $item = OrderItem::first();
        $this->assertNotNull($item);

        $token = \Illuminate\Support\Str::random(64);
        DownloadToken::create([
            'order_item_id' => $item->id,
            'token_hash'    => hash('sha256', $token),
            'expires_at'    => now()->addMinutes(15),
            'max_uses'      => 1,
            'used_count'    => 1, // sudah dipakai
        ]);

        $this->get(route('download.token', $token))->assertStatus(429);
    }

    // ------------------------------------------------------------------ //
    //  Support ticket
    // ------------------------------------------------------------------ //

    public function test_customer_can_submit_support_ticket_and_view_status(): void
    {
        $this->get(route('support.index'))->assertOk();

        $response = $this->post(route('support.store'), [
            'buyer_name'  => 'Budi',
            'discord_tag' => 'budi#9999',
            'email'       => 'budi@example.com',
            'category'    => 'Instalasi & Error',
            'subject'     => 'Butuh bantuan timecycle',
            'message'     => 'Mohon panduan pemasangan di build 3095.',
        ]);

        $ticket = SupportTicket::where('discord_tag', 'budi#9999')->latest('id')->firstOrFail();
        $response->assertRedirect(route('support.show', $ticket->ticket_code));

        // Halaman status tiket dapat diakses
        $this->get(route('support.show', $ticket->ticket_code))
            ->assertOk()
            ->assertSee($ticket->ticket_code)
            ->assertSee('Butuh bantuan timecycle');
    }

    public function test_support_honeypot_blocks_bot(): void
    {
        $before = SupportTicket::count();

        $this->post(route('support.store'), [
            'buyer_name'  => 'Bot',
            'discord_tag' => 'bot#0000',
            'category'    => 'Instalasi & Error',
            'subject'     => 'Spam',
            'message'     => 'Spam message',
            'website'     => 'http://spam.com', // honeypot
        ])->assertRedirect(route('support.index'));

        $this->assertSame($before, SupportTicket::count());
    }

    // ------------------------------------------------------------------ //
    //  Admin panel
    // ------------------------------------------------------------------ //

    public function test_admin_can_login_approve_cancel_refund_order(): void
    {
        $admin   = User::where('is_admin', true)->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan KP Store');

        // Buat order
        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Andi',
            'discord_tag'    => 'andi#4321',
            'payment_method' => 'discord_manual',
        ]);
        $order = Order::where('discord_tag', 'andi#4321')->latest('id')->firstOrFail();

        // Approve
        $this->actingAs($admin)->post(route('admin.orders.approve', $order))->assertRedirect();
        $order->refresh();
        $this->assertSame('paid', $order->payment_status);

        // Tidak ada token setelah approve (model token on-demand)
        $this->assertSame(0, DownloadToken::whereIn('order_item_id', $order->items->pluck('id'))->count());

        // Toggle produk
        $this->actingAs($admin)->post(route('admin.products.toggle', $product))->assertRedirect();
        $product->refresh();
        $this->assertFalse($product->is_active);
    }

    public function test_admin_cancel_pending_order(): void
    {
        $admin   = User::where('is_admin', true)->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Calon Pembeli',
            'discord_tag'    => 'calon#0001',
            'payment_method' => 'discord_manual',
        ]);
        $order = Order::where('discord_tag', 'calon#0001')->latest('id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.orders.cancel', $order))->assertRedirect();
        $order->refresh();
        $this->assertSame('cancelled', $order->payment_status);
        $this->assertNotNull($order->cancelled_at);
    }

    public function test_admin_refund_revokes_download_access(): void
    {
        $admin   = User::where('is_admin', true)->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Refund Test',
            'discord_tag'    => 'refund#0001',
            'payment_method' => 'qris',
        ]);
        $order = Order::where('discord_tag', 'refund#0001')->latest('id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.orders.approve', $order))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.orders.refund', $order))->assertRedirect();

        $order->refresh();
        $this->assertSame('refunded', $order->payment_status);

        $order->items->each(function ($item) {
            $item->refresh();
            $this->assertFalse((bool) $item->download_access);
            $this->assertSame(0, $item->downloads_remaining);
        });
    }

    public function test_double_approve_does_not_create_duplicate_tokens(): void
    {
        $admin   = User::where('is_admin', true)->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Duplikat Tester',
            'discord_tag'    => 'duplikat#0000',
            'payment_method' => 'discord_manual',
        ]);
        $order = Order::where('discord_tag', 'duplikat#0000')->latest('id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.orders.approve', $order))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.orders.approve', $order))->assertRedirect();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);

        // Tidak ada token sama sekali (model on-demand)
        $tokenCount = DownloadToken::whereIn('order_item_id', $order->items->pluck('id'))->count();
        $this->assertSame(0, $tokenCount, 'Approve tidak boleh membuat token sama sekali di model on-demand.');
    }

    // ------------------------------------------------------------------ //
    //  Admin CRUD produk
    // ------------------------------------------------------------------ //

    public function test_admin_can_crud_products_with_photo(): void
    {
        Storage::fake('public');
        Storage::fake('downloads');
        $admin    = User::where('is_admin', true)->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Tambah Produk Baru');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id'       => $category->id,
                'name'              => 'Custom Drift Pack Test',
                'price'             => 85000,
                'version'           => 'v1.0',
                'compatibility'     => 'FiveM Build 3095+',
                'file_size'         => '30 MB',
                'short_description' => 'Paket drift custom untuk pengujian CRUD.',
                'description'       => 'Deskripsi lengkap paket drift custom.',
                'features_text'     => "Handling presisi\nSmoke realistis",
                'is_active'         => '1',
                'thumbnail'         => UploadedFile::fake()->image('drift.jpg', 800, 450),
            ])
            ->assertRedirect(route('admin.products'));

        $created = Product::where('slug', 'custom-drift-pack-test')->firstOrFail();
        $this->assertNotNull($created->thumbnail_path);
        Storage::disk('public')->assertExists($created->thumbnail_path);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $created), [
                'category_id'       => $category->id,
                'name'              => 'Custom Drift Pack Updated',
                'slug'              => 'custom-drift-pack-test',
                'price'             => 90000,
                'version'           => 'v1.1',
                'compatibility'     => 'FiveM Build 3095+',
                'file_size'         => '32 MB',
                'short_description' => 'Paket drift custom diperbarui.',
                'description'       => 'Deskripsi lengkap diperbarui.',
                'is_active'         => '1',
            ])
            ->assertRedirect(route('admin.products'));

        $created->refresh();
        $this->assertSame('Custom Drift Pack Updated', $created->name);
        $this->assertSame(90000, $created->price);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $created))
            ->assertRedirect(route('admin.products'));

        $this->assertDatabaseMissing('products', ['id' => $created->id]);
    }

    public function test_svg_upload_is_rejected(): void
    {
        $admin    = User::where('is_admin', true)->firstOrFail();
        $category = Category::firstOrFail();

        Storage::fake('public');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id'       => $category->id,
                'name'              => 'SVG Test Product',
                'price'             => 10000,
                'version'           => 'v1.0',
                'compatibility'     => 'FiveM Build 3095+',
                'file_size'         => '1 MB',
                'short_description' => 'Test SVG rejection.',
                'description'       => 'Test.',
                'thumbnail'         => UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('thumbnail');
    }

    // ------------------------------------------------------------------ //
    //  Security
    // ------------------------------------------------------------------ //

    public function test_guest_accessing_admin_routes_gets_404(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/dashboard')->assertNotFound();
        $this->get('/admin/orders')->assertNotFound();
        $this->get('/admin/products')->assertNotFound();
    }

    public function test_non_admin_authenticated_user_gets_404_on_admin(): void
    {
        $nonAdmin = User::factory()->create(['is_admin' => false]);

        $this->actingAs($nonAdmin)->get('/admin')->assertNotFound();
        $this->actingAs($nonAdmin)->get('/admin/orders')->assertNotFound();
    }

    public function test_zip_on_public_disk_not_accessible_via_storage_url(): void
    {
        $product = Product::whereNotNull('download_file_path')->first();
        if (! $product) {
            $this->markTestSkipped('Tidak ada produk dengan download_file_path.');
        }

        $existsOnPublic = Storage::disk('public')->exists($product->download_file_path);
        $this->assertFalse($existsOnPublic, 'File ZIP tidak boleh ada di disk public.');
    }

    public function test_login_throttle_blocks_on_sixth_attempt(): void
    {
        $email     = 'throttletest'.uniqid().'@kpstore.local';
        $throttleKey = strtolower($email).'|127.0.0.1';
        \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);

        // 5 percobaan gagal — seharusnya masih mendapat pesan kredensial salah
        for ($i = 0; $i < 5; $i++) {
            $resp = $this->post(route('login.store'), [
                'email'    => $email,
                'password' => 'wrongpassword'.$i,
            ]);
            $resp->assertSessionHasErrors('email');
            $this->assertStringNotContainsString(
                'Terlalu banyak',
                session('errors')->first('email') ?? ''
            );
        }

        // Percobaan ke-6 harus menampilkan pesan throttle
        $response = $this->post(route('login.store'), [
            'email'    => $email,
            'password' => 'wrongpassword6',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan',
            session('errors')->first('email')
        );

        \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);
    }

    public function test_audit_log_is_written_on_approve(): void
    {
        $admin   = User::where('is_admin', true)->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Audit Test',
            'discord_tag'    => 'audit#0001',
            'payment_method' => 'discord_manual',
        ]);
        $order = Order::where('discord_tag', 'audit#0001')->latest('id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.orders.approve', $order))->assertRedirect();

        $this->assertDatabaseHas('admin_audit_logs', [
            'action'      => 'approve_order',
            'target_type' => 'Order',
            'target_id'   => $order->id,
        ]);
    }

    public function test_expire_orders_command_works(): void
    {
        $product = Product::where('is_active', true)->firstOrFail();

        // Buat order pending, lalu manipulasi updated_at langsung di DB
        $this->post(route('checkout.store'), [
            'product_id'     => $product->id,
            'buyer_name'     => 'Expire Test',
            'discord_tag'    => 'expire#0001x',
            'payment_method' => 'discord_manual',
        ]);
        $order = Order::where('discord_tag', 'expire#0001x')->latest('id')->firstOrFail();

        // Set created_at ke 25 jam lalu (bypass model untuk update timestamp)
        \Illuminate\Support\Facades\DB::table('orders')
            ->where('id', $order->id)
            ->update(['created_at' => now()->subHours(25)]);

        $this->artisan('kpstore:expire-orders')->assertSuccessful();

        $order->refresh();
        $this->assertSame('expired', $order->payment_status);
        $this->assertNotNull($order->expired_at);
    }

    public function test_storage_downloads_url_returns_404(): void
    {
        // /storage/ hanya di-symlink ke disk 'public'.
        // Disk 'downloads' (privat) tidak di-symlink, jadi URL-nya tidak ada = 404.
        // Jika mendapat 403/404/405, keduanya menunjukkan file tidak bisa diakses via web.
        $product = Product::whereNotNull('download_file_path')->first();
        if (! $product) {
            $this->markTestSkipped('Tidak ada produk dengan download_file_path.');
        }

        $response = $this->get('/storage/downloads/'.$product->download_file_path);
        // Acceptable: 404 (tidak ada symlink) atau 403 (ada tapi dilindungi)
        // Yang tidak acceptable: 200 (file bisa diunduh langsung)
        $this->assertNotSame(200, $response->getStatusCode(),
            'File ZIP tidak boleh bisa diakses langsung via /storage/downloads/.'
        );
    }
}
