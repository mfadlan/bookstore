<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $carts = Cart::with('book')->where('user_id', auth()->id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        $total = $carts->sum(fn($c) => $c->book->price * $c->quantity);
        return view('user.checkout', compact('carts', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'notes'            => 'nullable|string',
        ]);

        $carts = Cart::with('book')->where('user_id', auth()->id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $total = $carts->sum(fn($c) => $c->book->price * $c->quantity);

        $order = Order::create([
            'user_id'          => auth()->id(),
            'order_number'     => 'ORD-' . strtoupper(Str::random(8)),
            'total_amount'     => $total,
            'status'           => 'pending',
            'payment_method'   => 'payment_at_delivery',
            'payment_status'   => 'unpaid',
            'shipping_address' => $request->shipping_address,
            'notes'            => $request->notes,
        ]);

        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id'  => $order->id,
                'book_id'   => $cart->book_id,
                'quantity'  => $cart->quantity,
                'price'     => $cart->book->price,
            ]);
            // Kurangi stok
            $cart->book->decrement('stock', $cart->quantity);
        }

        // Hapus cart setelah order
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('order.show', $order->id)
                         ->with('success', 'Pesanan berhasil dibuat! Bayar saat buku tiba.');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(10);
        return view('user.my-orders', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('orderItems.book')->where('user_id', auth()->id())->findOrFail($id);
        return view('user.order-detail', compact('order'));
    }
}