<?php

namespace App\Http\Controllers;

use App\Models\modelcarts;
use Illuminate\Support\Facades\Auth;
use App\Models\modelproduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // 1. Show Cart Page
    
    public function index($user_id)
    {
           $cartItems = DB::table('carts')
    ->join('product', 'carts.product_id', '=', 'product.id')
    ->join('product_category', 'product.category_id', '=', 'product_category.id')
    ->where('carts.user_id', $user_id)
    ->select('carts.product_id', 'product.product_name', 'carts.quantity', 'product.price', 'product.image', 'product_category.category_name as category')
    ->get()
    ->keyBy('product_id')
    ->toArray();

$cartCount = array_sum(array_column($cartItems, 'quantity'));
return view('cart', compact('cartItems', 'cartCount'));
    }

    // 2. Add to Cart Logic
    public function add(Request $request)
    {
        // DD($request->all());
        $request->validate([
            'product_id' => 'required',
            'user_id'=>'required',
            'QTY' => 'required',
        ]);
        
        modelcarts::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'quantity' => $request->QTY,
        ]);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
   
    public function update(Request $request)
{
    $request->validate([
        'cart_id' => 'required|exists:modelcarts,id',
        'QTY' => 'required|integer|min:1',
    ]);

    $cart = modelcarts::findOrFail($request->cart_id);

    $cart->update([
        'quantity' => $request->QTY,
    ]);

    return redirect()->back()->with('success', 'Cart updated successfully!');
}

public function remove(Request $request)
{
    $request->validate([
        'cart_id' => 'required|exists:modelcarts,id',
    ]);

    modelcarts::where('id', $request->cart_id)->delete();

    return redirect()->back()->with('success', 'Product removed from cart!');
}
    // Update quantity
    // public function updateQuantity(Request $request, $productId)
    // {
    //     $request->validate([
    //         'change' => 'required|integer'
    //     ]);

    //     $change = $request->change;

    //     if (Auth::check()) {
    //         $user_id = Auth::id();
    //         $cartItem = modelcarts::where('user_id', $user_id)->where('product_id', $productId)->first();
    //         if ($cartItem) {
    //             $cartItem->quantity += $change;
    //             if ($cartItem->quantity <= 0) {
    //                 $cartItem->delete();
    //             } else {
    //                 $cartItem->save();
    //             }
    //             $count = modelcarts::where('user_id', $user_id)->sum('quantity');
    //             return response()->json(['success' => true, 'cartCount' => $count]);
    //         }
    //     } else {
    //         $cart = session()->get('cart', []);
    //         if (isset($cart[$productId])) {
    //             $cart[$productId]['quantity'] += $change;
    //             if ($cart[$productId]['quantity'] <= 0) {
    //                 unset($cart[$productId]);
    //             }
    //             session()->put('cart', $cart);
    //             return response()->json(['success' => true, 'cartCount' => array_sum(array_column($cart, 'quantity'))]);
    //         }
    //     }

    //     return response()->json(['success' => false]);
    // }

    // Remove from cart
    // public function removeFromCart($productId)
    // {
    //     if (Auth::check()) {
    //         $user_id = Auth::id();
    //         modelcarts::where('user_id', $user_id)->where('product_id', $productId)->delete();
    //         $count = modelcarts::where('user_id', $user_id)->sum('quantity');
    //         return response()->json(['success' => true, 'cartCount' => $count]);
    //     } else {
    //         $cart = session()->get('cart', []);
    //         if (isset($cart[$productId])) {
    //             unset($cart[$productId]);
    //             session()->put('cart', $cart);
    //             return response()->json(['success' => true, 'cartCount' => array_sum(array_column($cart, 'quantity'))]);
    //         }
    //     }

    //     return response()->json(['success' => false]);
    // }

}
