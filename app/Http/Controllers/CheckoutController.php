<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function create(Request $request): View
    {
        $product = Product::where('is_active', true)
            ->findOrFail($request->query('product_id'));

        return view('checkout', compact('product'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot — bot mengisi field ini, manusia tidak
        if ($request->filled('website')) {
            return redirect()->route('home');
        }

        $data = $request->validate([
            'product_id'     => ['required', 'exists:products,id'],
            'buyer_name'     => ['required', 'string', 'max:120'],
            'buyer_email'    => ['nullable', 'email', 'max:150'],
            'discord_tag'    => ['required', 'string', 'max:80'],
            'server_name'    => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'in:discord_manual,qris,transfer'],
            'notes'          => ['nullable', 'string', 'max:500'],
            'website'        => ['prohibited'],  // honeypot — harus kosong
        ]);

        $order = $this->orderService->createOrder($data, [
            ['product_id' => $data['product_id'], 'quantity' => 1],
        ]);

        return redirect()->route('checkout.status', $order->order_code);
    }

    public function status(string $orderCode): View
    {
        $order = Order::with('items.product', 'items.downloadTokens')
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return view('order-status', compact('order'));
    }

    /**
     * Buat token unduhan on-demand saat pembeli siap mengunduh.
     * Token berlaku 15 menit, 1x pakai. Kuota per item dikurangi.
     */
    public function requestDownload(Request $request, string $orderCode, OrderItem $item): RedirectResponse
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        abort_if($item->order_id !== $order->id, 404);

        $token = $this->orderService->createDownloadToken($order, $item);

        return redirect()->route('download.token', $token);
    }
}
