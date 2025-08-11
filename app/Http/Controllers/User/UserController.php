<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $title = "User";
        $users = User::whereNull('deleted_at')->paginate(10);
        return view('user.index', compact('title','users'));
    }

    public function create()
    {
        $title = "Add New User";
        return view('user.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
            'role'     => 'required|in:admin,librarian,member',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'address'  => $request->address,
            'role'     => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $title = 'Edit User';
        $users = User::whereNull('deleted_at')->findOrFail($id);
    
        return view('user.edit', compact('title', 'users'));
    }

    public function update(Request $request, $id)
    {
        $user = User::whereNull('deleted_at')->findOrFail($id);
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|unique:users,email,' . $user->id,
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
            'role'     => 'required|string|in:admin,librarian,member',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'role'    => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::whereNull('deleted_at')->findOrFail($id);
        $user->delete(); // Soft delete
        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}