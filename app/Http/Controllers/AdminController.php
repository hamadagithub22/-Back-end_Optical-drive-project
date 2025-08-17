<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.auth.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'name' => 'required|string|max:255',
            'email' =>'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:255|confirmed',
        ]);

        Admin::create([
             'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);
        return redirect()->route('admin.loginPage');
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        //
    }
      // login page
    public function loginPage(){
        return view('admin.auth.login');

    }

        public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

        if(Auth::guard('admin')->attempt([
            'email'=>$request->email,
            'password'=>$request->password
        ])){
            $request->session()->regenerate();
            return redirect()->route('home');

        }


        //failed
        return back()->withErrors([
            'email'=> 'invalid credentials'
        ]);
    }
    public function usersIndex(){
        $users=User::with('drives')->get();
        return view('admin.users.index',compact('users'));
    }

    public function dashboard(){
        return view('admin.dashboard');
    }
    //logout
     public  function logut(Request $request){
        Auth::guard('admin')->logout();
        return  redirect()->route('home');

    }

}
