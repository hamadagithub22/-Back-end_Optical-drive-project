<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' =>'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:255|confirmed',
        ]);
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
        ]);
        return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('user.profile');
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
    public function updateName(Request $request, User $user){
        $request->validate([
            'name'=>'string|required|max:50'
        ]);
        $user->update([
            'name'=>$request->name
        ]);
        $user->save();
        return redirect()->back()->with('name', "Name hass been updated successfully");

    }
    public function updateEmail(Request $request, User $user){
        $request->validate([
            'email'=>"string|email|required|unique:users,email,$user->id"
        ]);
        $user->update([
            'email'=>$request->email
        ]);
        $user->save();
        return redirect()->back()->with('email', "email hass been updated successfully");

    }
    // update password function
    public function updatePassword(Request $request, User $user){
        $request->validate([
            'old_password'=>'string|required',
            'password'=>'required|string|min:8|confirmed'
        ]);
        if(!Hash::check($request->old_password, Auth::user()->password)){
            return back()->withErrors([
                'old_password'=>'invalid password'
            ]);
        }
        $user->update([
            'password'=>Hash::make($request->password)
        ]);
        //  $user->save();
        return redirect()->back()->with('password',"password hass been updated successfully");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // login page
    public function loginPage(){
        return view('auth.login');

    }
    // register page
    public function registerPage(){
        return view('auth.register');
    }
    public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

        if(Auth::guard()->attempt([
            'email'=>$request->email,
            'password'=>$request->password
        ])){
            $request->session()->regenerate();
            return redirect()->route('home');

        }


        //failed
        return back()->withErrors([
            'email'=> 'invalid email or password'
        ]);
    }

    public  function logut(Request $request){
        Auth::guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return  redirect()->route('home');

    }

}
