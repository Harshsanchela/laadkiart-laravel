<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class homecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = DB::table('product')
            ->join('product_category', 'product.category_id', '=', 'product_category.id')
            ->join('product_subcategory', 'product.subcategory_id', '=', 'product_subcategory.id')
            ->select('product.id', 'product.product_name', 'product.price', 'product.quantity', 'product.description', 'product.image', 'product_category.category_name', 'product_subcategory.subcategory_name')
            ->get();

        return view('home', compact('products'));

    }    public function register()
    {
        return view('register');
    }

    public function showProduct($id)
    {
        $product = DB::table('product')
            ->join('product_category', 'product.category_id', '=', 'product_category.id')
            ->join('product_subcategory', 'product.subcategory_id', '=', 'product_subcategory.id')
            ->where('product.id', $id)
            ->select('product.id', 'product.product_name', 'product.price', 'product.quantity', 'product.description', 'product.image', 'product_category.category_name', 'product_subcategory.subcategory_name')
            ->first();

        if (!$product) {
            return redirect('/')->with('error', 'Product not found');
        }

        return view('product-detail', compact('product'));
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
            'name' => 'required|string|max:255',
           'email' => 'required|string|email:rfc|max:255|unique:users,email',
            'password' => 'required|confirmed|min:6|max:8',
            'address' => 'required|string|max:255',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
        ]);

        // create user
          $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->address = $validated['address'];
        $user->state = $validated['state'];
        $user->city = $validated['city'];
        $user->save();
        return redirect('/login')->with('success', 'User created successfully');

    }
    public function login()
    {
        return view('login');
    }
    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|max:8',
        ]);

        $user = User::where('email', $validated['email'])->first();
        if ($user) {
            if (Hash::check($validated['password'], $user->password)) {
                $request->session()->put('user', $user);
                return redirect()->route('home')->with('success', 'You have logged in successfully!');

            } else {
                return back()->with('error', 'Invalid password');
            }
        } else {
            return back()->with('error', 'User not found');
        }
    }
    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect('/login');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
