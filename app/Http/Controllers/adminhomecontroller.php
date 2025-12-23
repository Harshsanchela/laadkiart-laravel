<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\modelcarts;
use App\Models\User;
// use Illuminate\Container\Attri\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class adminhomecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalUsers = User::count();
        $pendingOrders = modelcarts::where('status', 'pending')->count();
        $recentActivity = modelcarts::with('user')->latest()->take(5)->get();
       return view('admin.dashboard',compact('totalUsers', 'pendingOrders','recentActivity'));
    }

    public function showusre(){
        return view('admin.showuser');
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
        //
    }

    /**
     * Display the specified resource.
     */
  public function show()
{

     $userdata = DB::table('users')
        ->select('id', 'name', 'address', 'state', 'city')
        ->get();

    return view('admin.showuser', compact('userdata'));


    //  return view('admin.showuser', ['users' => $userdata]);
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
