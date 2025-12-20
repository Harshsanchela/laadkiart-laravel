<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\modelsubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class subcategorycontroller extends Controller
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
            ->join('product_category', 'product_subcategory.category_id', '=', 'product_category.id')
            ->select('product_subcategory.id', 'product_category.category_name', 'product_subcategory.subcategory_name')
            ->get();

        return view('admin.addsubcategory', compact('categorydata', 'subcategorydata'));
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
            "subcategory_name" => "required|max:255"
        ]);

        $data = array(
            "category_id" => $request->category_id,
            "subcategory_name" => $request->subcategory_name
        );
        modelsubcategory::create($data);
        return redirect('/admin/addsubcategory')->with('success', 'Thanks for submitting subcategory');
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
