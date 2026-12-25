<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Services\ImageService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    // ------------------------------------------------------------------ //
    //  Dashboard
    // ------------------------------------------------------------------ //

    public function dashboard(): View
    {
        $stats = [
            'products'      => Product::count(),
            'orders_pending'=> Order::where('payment_status', 'pending')->count(),
            'orders_paid'   => Order::where('payment_status', 'paid')->count(),
            'revenue'       => Order::where('payment_status', 'paid')->sum('total_amount'),
            'tickets_open'  => SupportTicket::where('status', 'open')->count(),
        ];

        $recentOrders = Order::latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    // ------------------------------------------------------------------ //
    //  Orders
    // ------------------------------------------------------------------ //

    public function orders(): View
    {
        $orders = Order::with('items')->latest()->paginate(15);

        return view('admin.orders', compact('orders'));
    }

    public function approveOrder(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        if ($order->payment_status === 'paid') {
            return back()->with('info', "Order {$order->order_code} sudah berstatus lunas.");
        }

        if ($order->payment_status !== 'pending') {
            return back()->with('error', "Order {$order->order_code} tidak bisa di-approve (status: {$order->payment_status}).");
        }

        $orderService->markPaid($order);

        $this->audit($request, 'approve_order', $order, [
            'order_code' => $order->order_code,
            'total'      => $order->total_amount,
        ]);

        return back()->with('success', "Order {$order->order_code} ditandai lunas. Pembeli bisa mengunduh via halaman Cek Pesanan.");
    }

    public function cancelOrder(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $orderService->cancelOrder($order);

        $this->audit($request, 'cancel_order', $order, ['order_code' => $order->order_code]);

        return back()->with('success', "Order {$order->order_code} dibatalkan.");
    }

    public function refundOrder(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $orderService->refundOrder($order);

        $this->audit($request, 'refund_order', $order, [
            'order_code' => $order->order_code,
            'total'      => $order->total_amount,
        ]);

        return back()->with('success', "Order {$order->order_code} di-refund. Akses unduhan dicabut.");
    }

    // ------------------------------------------------------------------ //
    //  Tiket Support
    // ------------------------------------------------------------------ //

    public function tickets(): View
    {
        $tickets = SupportTicket::latest()->paginate(20);

        return view('admin.tickets', compact('tickets'));
    }

    public function replyTicket(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'admin_reply' => ['required', 'string', 'max:3000'],
        ]);

        $before = $ticket->only('admin_reply', 'status');
        $ticket->update(['admin_reply' => $data['admin_reply']]);

        $this->audit($request, 'reply_ticket', $ticket, [
            'before' => $before,
            'after'  => ['admin_reply' => $data['admin_reply']],
        ]);

        return back()->with('success', "Balasan tiket {$ticket->ticket_code} disimpan.");
    }

    public function closeTicket(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $ticket->update(['status' => 'resolved', 'resolved_at' => now()]);

        $this->audit($request, 'close_ticket', $ticket, ['ticket_code' => $ticket->ticket_code]);

        return back()->with('success', "Tiket {$ticket->ticket_code} ditutup.");
    }

    // ------------------------------------------------------------------ //
    //  Audit Log
    // ------------------------------------------------------------------ //

    public function auditLog(): View
    {
        $logs = AdminAuditLog::with('user')->latest()->paginate(50);

        return view('admin.audit-log', compact('logs'));
    }

    // ------------------------------------------------------------------ //
    //  Products CRUD
    // ------------------------------------------------------------------ //

    public function products(): View
    {
        $products = Product::with('category')->latest()->paginate(15);

        return view('admin.products', compact('products'));
    }

    public function createProduct(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $product    = new Product([
            'is_active'     => true,
            'version'       => 'v1.0',
            'compatibility' => 'FiveM Build 3095+',
            'file_size'     => '45 MB',
        ]);

        return view('admin.products-form', compact('product', 'categories'));
    }

    public function storeProduct(Request $request, ImageService $imageService): RedirectResponse
    {
        $data = $this->validateProduct($request);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $imageService->store(
                $request->file('thumbnail'),
                'products',
                'public'
            );
        }

        if ($request->hasFile('download_file')) {
            // File ZIP masuk ke disk PRIVAT dengan nama acak
            $data['download_file_path'] = $this->storePrivateZip($request);
        }

        $product = Product::create($data);

        $this->audit($request, 'create_product', $product, ['name' => $product->name, 'price' => $product->price]);

        return redirect()->route('admin.products')->with('success', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function editProduct(Product $product): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products-form', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product, ImageService $imageService): RedirectResponse
    {
        $before = $product->only('name', 'price', 'is_active');
        $data   = $this->validateProduct($request, $product);

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail_path) {
                Storage::disk('public')->delete($product->thumbnail_path);
            }
            $data['thumbnail_path'] = $imageService->store(
                $request->file('thumbnail'),
                'products',
                'public'
            );
        }

        if ($request->hasFile('download_file')) {
            if ($product->download_file_path) {
                Storage::disk('downloads')->delete($product->download_file_path);
            }
            $data['download_file_path'] = $this->storePrivateZip($request);
        }

        $product->update($data);

        $this->audit($request, 'update_product', $product, [
            'before' => $before,
            'after'  => $product->only('name', 'price', 'is_active'),
        ]);

        return redirect()->route('admin.products')->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroyProduct(Request $request, Product $product): RedirectResponse
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk memiliki riwayat pesanan; nonaktifkan saja agar data order tetap aman.');
        }

        if ($product->thumbnail_path) {
            Storage::disk('public')->delete($product->thumbnail_path);
        }

        if ($product->download_file_path) {
            Storage::disk('downloads')->delete($product->download_file_path);
        }

        $name = $product->name;
        $this->audit($request, 'delete_product', $product, ['name' => $name]);
        $product->delete();

        return redirect()->route('admin.products')->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    public function toggleProduct(Request $request, Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        $this->audit($request, 'toggle_product', $product, ['is_active' => $product->is_active]);

        return back()->with('success', 'Status produk diperbarui.');
    }

    // ------------------------------------------------------------------ //
    //  Helpers
    // ------------------------------------------------------------------ //

    /**
     * Simpan file ZIP ke disk privat dengan nama acak.
     */
    private function storePrivateZip(Request $request): string
    {
        $file     = $request->file('download_file');
        $ext      = $file->getClientOriginalExtension() ?: 'zip';
        $filename = Str::random(40).'.'.$ext;

        Storage::disk('downloads')->put($filename, file_get_contents($file->getRealPath()));

        return $filename;
    }

    /**
     * Tulis entri audit log.
     *
     * @param  array<string, mixed>  $context
     */
    private function audit(Request $request, string $action, object $target, array $context = []): void
    {
        AdminAuditLog::create([
            'user_id'     => $request->user()->id,
            'action'      => $action,
            'target_type' => class_basename($target),
            'target_id'   => $target->id,
            'context'     => $context,
            'ip'          => $request->ip(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $slugInput = $request->filled('slug')
            ? Str::slug($request->input('slug'))
            : Str::slug((string) $request->input('name'));
        $request->merge(['slug' => $slugInput]);

        $validated = $request->validate([
            'category_id'       => ['required', 'exists:categories,id'],
            'name'              => ['required', 'string', 'max:150'],
            'slug'              => ['required', 'string', 'max:170', Rule::unique('products', 'slug')->ignore($product?->id)],
            'short_description' => ['required', 'string', 'max:300'],
            'description'       => ['required', 'string'],
            'price'             => ['required', 'integer', 'min:0'],
            'compare_at_price'  => ['nullable', 'integer', 'min:0'],
            'version'           => ['required', 'string', 'max:40'],
            'compatibility'     => ['required', 'string', 'max:100'],
            'file_size'         => ['required', 'string', 'max:40'],
            'features_text'     => ['nullable', 'string'],
            'requirements_text' => ['nullable', 'string'],
            // Thumbnail: validasi MIME asli via extension + mimeTypes, tolak SVG
            'thumbnail'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            // ZIP: maks 100MB, hanya arsip
            'download_file'     => ['nullable', 'file', 'mimes:zip,rar,7z', 'max:102400'],
        ]);

        $validated['features']     = $this->linesToArray($validated['features_text'] ?? null);
        $validated['requirements'] = $this->linesToArray($validated['requirements_text'] ?? null);
        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_active']    = $request->boolean('is_active');

        unset($validated['features_text'], $validated['requirements_text'], $validated['thumbnail'], $validated['download_file']);

        return $validated;
    }

    /**
     * @return array<int, string>
     */
    private function linesToArray(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }
}
