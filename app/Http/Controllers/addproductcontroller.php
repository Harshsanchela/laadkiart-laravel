<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\modelproduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class addproductcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorydata = DB::table('product_category')
            ->select('id', 'category_name')
            ->get();
            $subcategorydata = DB::table('product_subcategory')
            ->select('id', 'subcategory_name')
            ->get();
            $products = DB::table('product')
            ->join('product_category', 'product.category_id', '=', 'product_category.id')
            ->join('product_subcategory', 'product.subcategory_id', '=', 'product_subcategory.id')
            ->select('product.id', 'product.product_name', 'product.price', 'product.quantity', 'product.description', 'product.image', 'product_category.category_name', 'product_subcategory.subcategory_name')
            ->get();
            return view('admin.addproduct', compact('categorydata','subcategorydata', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "category_id" => "required|exists:product_category,id",
            "subcategory_id" => "required|exists:product_subcategory,id",
            "product_name" => "required|max:255",
            "price" => "required|numeric|min:0",
            "quantity" => "required|integer|min:1",
            "description" => "nullable|max:1000",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048"
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName);
        }

        $data = [
            "category_id" => $request->category_id,
            "subcategory_id" => $request->subcategory_id,
            "product_name" => $request->product_name,
            "price" => $request->price,
            "quantity" => $request->quantity,
            "description" => $request->description,
            "image" => $imageName
        ];

        modelproduct::create($data);
        return redirect('/admin/addproduct')->with('success', 'Product added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = DB::table('product')
            ->join('product_category', 'product.category_id', '=', 'product_category.id')
            ->join('product_subcategory', 'product.subcategory_id', '=', 'product_subcategory.id')
            ->where('product.id', $id)
            ->select('product.*', 'product_category.category_name', 'product_subcategory.subcategory_name')
            ->first();

        if (!$product) {
            return redirect('/admin/addproduct')->with('error', 'Product not found');
        }

        $categorydata = DB::table('product_category')->select('id', 'category_name')->get();
        $subcategorydata = DB::table('product_subcategory')->select('id', 'subcategory_name')->get();

        return view('admin.editproduct', compact('product', 'categorydata', 'subcategorydata'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            "category_id" => "required|exists:product_category,id",
            "subcategory_id" => "required|exists:product_subcategory,id",
            "product_name" => "required|max:255",
            "price" => "required|numeric|min:0",
            "quantity" => "required|integer|min:1",
            "description" => "nullable|max:1000",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048"
        ]);

        $product = modelproduct::find($id);
        if (!$product) {
            return redirect('/admin/addproduct')->with('error', 'Product not found');
        }

        $imageName = $product->image;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && File::exists(public_path('images/products/' . $product->image))) {
                File::delete(public_path('images/products/' . $product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName);
        }

        $product->update([
            "category_id" => $request->category_id,
            "subcategory_id" => $request->subcategory_id,
            "product_name" => $request->product_name,
            "price" => $request->price,
            "quantity" => $request->quantity,
            "description" => $request->description,
            "image" => $imageName
        ]);

        return redirect('/admin/addproduct')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = modelproduct::find($id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        // Delete image if exists
        if ($product->image && File::exists(public_path('images/products/' . $product->image))) {
            File::delete(public_path('images/products/' . $product->image));
        }

        $product->delete();
        return response()->json(['success' => true, 'message' => 'Product deleted successfully!']);
    }

    /**
     * Display all products with images
     */
    public function showproducts()
    {
        $products = DB::table('product')
            ->join('product_category', 'product.category_id', '=', 'product_category.id')
            ->join('product_subcategory', 'product.subcategory_id', '=', 'product_subcategory.id')
            ->select('product.id', 'product.product_name', 'product.price', 'product.description', 'product.image', 'product_category.category_name', 'product_subcategory.subcategory_name')
            ->get();

        return view('admin.showproducts', compact('products'));
    }
}
