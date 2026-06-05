<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->keyword) {
            $query->where('userName', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%');
        }

        $users = $query->latest()->paginate(10);

        return view('admin.users.list', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'userName' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id . ',user_id',
            'role' => 'required',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'userName' => $request->userName,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật user thành công.');
    }

    public function destroy($id)
    {
        User::destroy($id);

        return back()->with('success', 'Xóa user thành công.');
    }
}