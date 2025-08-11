<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        return view('auth.create_user');
    }

    public function registerPost(Request $request)
    {
        $this->validate($request, [
            'name' => [
                'required',
                'regex:/^[A-Za-z ]+$/',
            ],
            'email' => [
                'required',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'min:8',
            ],
        ], [
            'name.required' => 'Full name is required.',
            'name.regex' => 'Full name may only contain letters and spaces.',
            'email.required' => 'Email is required.',
            'email.unique' => 'Email is already taken.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->role = "member"; // default role
        $user->save();

        return redirect('/login')->with('success', 'Registration successful.');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function loginPost(Request $request)
    {
        $input = $request->all();

        $this->validate($request, [
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email is required.',
            'password.required' => 'Password is required.',
        ]);

        $user = User::where('email', $input['email'])->first();

        if ($user && Hash::check($input['password'], $user->password)) {
            auth()->login($user);
            if (auth()->user()->role === 'member') {
                return redirect()->route('member');
            }
            return redirect()->route('home');
        } else {
            return redirect()->route('login')
                ->with('error', 'Invalid Email or Password.');
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}
