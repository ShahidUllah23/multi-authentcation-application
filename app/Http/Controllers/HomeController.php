<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function home()
    {
        $products = Product::all();
        if (Auth::id()) {
            $user = Auth::user();
            $userid = $user->id;

            $count = Cart::where('user_id', $userid)->count();
        } else {
            $count = "";
        }

        return view('home.index', compact('products', 'count'));
    }

    public function login_home()
    {
        $products = Product::all();
        if (Auth::id()) {
            $user = Auth::user();
            $userid = $user->id;

            $count = Cart::where('user_id', $userid)->count();
        } else {
            $count = 0;
        }


        return view('home.index', compact('products', 'count'));
    }


    public function show($id)
    {
        $product = Product::findOrFail($id);
        if (Auth::id()) {
            $user = Auth::user();
            $userid = $user->id;

            $count = Cart::where('user_id', $userid)->count();
        } else {
            $count = "";
        }

        return view('home.product_details', compact('product', 'count'));
    }

    public function add_cart($id)
    {
        $product_id = $id;
        $user = Auth::user();
        $user_id = $user->id;
        $data = new Cart;

        $data->user_id = $user_id;
        $data->product_id = $product_id;

        $data->save();

        return redirect()->back()->with('success', 'Product add to cart successfully!');
    }

    public function mycart()
    {
        $cartItems = [];
        $total = 0;

        if (Auth::check()) {
            $user = Auth::user();

            // Fetch cart items with related product
            $cartItems = Cart::with('product')
                ->where('user_id', $user->id)
                ->get();

            // Calculate total
            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
        }

        return view('home.mycart', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    public function removeCart($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();

        return redirect()->back()->with('success', 'Product removed from cart.');
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('product_id', $request->product_id)
            ->where('user_id', auth()->id()) // or session-based if you're not using auth
            ->first();

        if ($cartItem) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}
