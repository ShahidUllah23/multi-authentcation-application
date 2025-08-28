<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('checkout.index', compact('cartItems'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rec_address' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,online',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // Create the main order
        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'rec_address' => $request->rec_address,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        $grandTotal = 0;

        foreach ($request->products as $productData) {
            $product = Product::findOrFail($productData['product_id']);
            $quantity = $productData['quantity'];

            // Check stock limit
            if ($quantity > $product->quantity) {
                return redirect()->back()->with('error', "Insufficient stock for {$product->title}");
            }

            $price = $product->price;
            $subtotal = $price * $quantity;

            // Save order item with backup product name
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->title, // Store product name for future reference
                'quantity' => $quantity,
                'price' => $price,
                'total' => $subtotal,
            ]);

            // Deduct stock
            $product->quantity -= $quantity;
            $product->save();

            $grandTotal += $subtotal;
        }

        // Update grand total
        $order->update([
            'grand_total' => $grandTotal,
        ]);

        // Clear user's cart after placing the order
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }



    public function viewOrders()
    {
        $orders = Order::with('orderItems.product')->where('user_id', auth()->id())->get();
        return view('checkout.vieworder', compact('orders'));
    }

    public function updateInfo(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'rec_address' => 'required|string|max:500',
        ]);

        $order = Order::findOrFail($id);
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->rec_address = $request->rec_address;
        $order->save();

        return redirect()->back()->with('success', 'Order info updated successfully.');
    }
}
