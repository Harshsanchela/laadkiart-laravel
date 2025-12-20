<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\modelcategory;
// use Illuminate\Container\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// use Illuminate\Support\Facades\DB as FacadesDB;

class categorycontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorydata = DB::table('product_category')
            ->select('id', 'category_name')
            ->get();

        return view('admin.addcategory', compact('categorydata'));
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
            "category_name"=>"required || max:255"
        ]);

        $data=array(
            "category_name"=>$request->category_name
        );
        modelcategory::create($data);
            return redirect('/admin/addcategory')->with('success','Thanks for submitting category');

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
