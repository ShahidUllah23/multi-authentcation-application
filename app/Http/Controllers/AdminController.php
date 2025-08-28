<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function view_category()
    {
        $data = Category::all();
        return view('admin.category', compact('data'));
    }

    public function add_category(Request $request)
    {
        $category = new Category;
        $category->category_name = $request->category_name;
        $category->save();
        Flasher::addSuccess('Category added successfully!');
        return redirect()->back();
    }
    public function delete_category($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function edit_category($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_category', compact('category'));
    }

    public function update_category(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category->category_name = $request->category_name;
        $category->save();

        return redirect('view_category')->with('success', 'Category updated successfully!');
    }

    public function add_product()
    {
        $category = Category::all();
        return view('admin.add_product', compact('category'));
    }

    public function upload_product(Request $request)
    {
        $data = new Product;
        $data->title = $request->title;
        $data->description = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public'); // saves to storage/app/public/products
            $data->image = $path; // e.g., products/abc123.jpg
        }

        $data->price = $request->price;
        $data->category = $request->category;
        $data->quantity = $request->quantity;
        $data->save();

        return redirect()->back()->with('success', 'Product added successfully!');
    }


    public function view_product(Request $request)
    {
        $search = $request->input('search');

        $products = Product::when($search, function ($query) use ($search) {
            $query->where('title', 'like', "%$search%")
                ->orWhere('category', 'like', "%$search%");
        })->paginate(10);

        return view('admin.view_product', compact('products'));
    }


    public function delete_product($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image); // delete from storage/app/public
            logger("Image deleted: " . $product->image);
        } else {
            logger("Image not found or already deleted: " . $product->image);
        }

        $product->delete();

        logger("Product deleted: ID " . $id);
        return redirect()->back()->with('success', 'Product and image deleted successfully!');
    }


    public function edit_product($id)
    {
        $product = Product::findOrFail($id);
        $category = Category::all();
        return view('admin.edit_product', compact('product', 'category'));
    }

    public function update_product(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Update basic fields
        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->category = $request->category;
        $product->quantity = $request->quantity;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Upload new image
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();

        return redirect('view_product')->with('success', 'Product updated successfully!');
    }

    public function index()
    {
        $orders = Order::latest()->with('items.product')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,shipped,delivered',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
