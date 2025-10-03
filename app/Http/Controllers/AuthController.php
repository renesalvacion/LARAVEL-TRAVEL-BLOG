<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    
    public function register(Request $request)
    {
        //dd($request->all());
        //dd('Register method hit', $request->all());

        // Validate input
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'password.min' => 'Password must be at least 6 characters long.',
    ]);

        // Insert into database
        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password
            'created_at' => now(),
        ]);

        return redirect('/login')->with('success', 'Account created successfully!');
    }

    public function login(Request $request){
        // validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        //find the user
        $user = DB::table('users')
         -> where ('email', $request-> email) 
         -> first();

        //check user and password
        if($user && Hash::check($request->password, $user->password)){
            //store user info session
            Session::put('user', $user);
            $request->session()->regenerate();
            return redirect('/') 
                ->with('success', 'Logged in successfully');
        }

        /// 4. Invalid credentials
        return back()
            ->withErrors(['email' => 'Invalid credentials.'])
            ->withInput(['email' => $request->email]);
    }


   public function forgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email'
    ]);

    
    return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
        ? back()->with('success', 'Reset link sent to your email.')
        : back()->withErrors(['email' => __($status)]);
}

}
