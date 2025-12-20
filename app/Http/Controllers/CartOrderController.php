<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\modelcarts;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartOrderController extends Controller
{
    // 1. List all active Carts as "Orders"
    public function index()
    {
        // Get all unique User IDs currently in the carts table
        $userIds = modelcarts::distinct()->pluck('user_id');

        $orders = [];

        foreach($userIds as $id) {
            // Fetch User Details from Login System (users table)
            $user = User::find($id);

            // If user no longer exists (deleted account), skip or handle gracefully
            if (!$user) {
                // Optional: Delete orphaned cart items
                // modelcarts::where('user_id', $id)->delete();
                continue; 
            }

            // Get all items for this specific user
            // NOTE: Ensure your table name is 'product' or 'products' in the join below
            $items = DB::table('carts')
                        ->join('product', 'carts.product_id', '=', 'product.id')
                        ->where('carts.user_id', $id)
                        ->select(
                            'carts.id as cart_id',
                            'carts.user_id', 
                            'carts.quantity', 
                            'carts.status', // Ensure you added this column!
                            'product.product_name', 
                            'product.price', 
                            'product.image'
                        )
                        ->get();

            if ($items->isEmpty()) continue;

            // Calculate Total Price for this User's "Order"
            $total = 0;
            foreach($items as $item) {
                $total += $item->price * $item->quantity;
            }

            // Get Status (Default to Pending)
            $status = $items->first()->status ?? 'Pending';

            // Push to array
            $orders[] = [
                'user' => $user,     // Contains name, email, id
                'items' => $items,   // List of products
                'total' => $total,
                'status' => $status
            ];
        }

        return view('admin.orders', compact('orders'));
    }
    public function billing($user_id)
{
    // 1. Get User
    $user = User::find($user_id);
    if (!$user) return redirect()->back()->with('error', 'User not found');

    // 2. Get Items
    $items = DB::table('carts')
        ->join('product', 'carts.product_id', '=', 'product.id')
        ->where('carts.user_id', $user_id)
        ->select(
            'carts.quantity',
            'product.product_name',
            'product.price'
        )
        ->get();

    if ($items->isEmpty()) return redirect()->back()->with('error', 'No items to bill');

    // 3. Calculate Total
    $total = 0;
    foreach($items as $item) {
        $total += $item->price * $item->quantity;
    }

    // 4. Generate Invoice Number (Random based on User ID + Date)
    $invoice_no = 'INV-' . date('Ymd') . '-' . $user_id;

    return view('admin.billing', compact('user', 'items', 'total', 'invoice_no'));
}

    // 2. Update Status (e.g., Pending -> Completed)
    public function updateStatus(Request $request, $user_id)
    {
        // Bulk update all items in this user's cart
        modelcarts::where('user_id', $user_id)->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    // 3. Delete Order (Clear Cart)
    public function destroy($user_id)
    {
        modelcarts::where('user_id', $user_id)->delete();
        return redirect()->back()->with('success', 'Order/Cart deleted successfully');
    }

}