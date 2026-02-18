<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = User::latest()->get();
        return view('user.index', compact('data'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('user')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = User::findOrFail($id);
        return view('user.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$item->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if($request->password){
            $data['password'] = Hash::make($request->password);
        }

        $item->update($data);

        return redirect('user')->with('success', 'User berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = User::findOrFail($id);
        $item->delete();

        return redirect('user')->with('success', 'User berhasil dihapus!');
    }
}