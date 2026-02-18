<?php

namespace App\Http\Controllers;

use App\MembershipType;
use Illuminate\Http\Request;

class MembershipTypeController extends Controller
{
    public function index()
    {
        $data = MembershipType::latest()->get();
        return view('membership_type.index', compact('data'));
    }

    public function create()
    {
        return view('membership_type.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_membership' => 'required',
            'harga' => 'required|numeric',
        ]);

        MembershipType::create($request->all());

        return redirect('membership-type')->with('success', 'Membership berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = MembershipType::findOrFail($id);
        return view('membership_type.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = MembershipType::findOrFail($id);

        $request->validate([
            'nama_membership' => 'required',
            'harga' => 'required|numeric',
        ]);

        $item->update($request->all());

        return redirect('membership-type')->with('success', 'Membership berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = MembershipType::findOrFail($id);
        $item->delete();

        return redirect('membership-type')->with('success', 'Membership berhasil dihapus!');
    }
}