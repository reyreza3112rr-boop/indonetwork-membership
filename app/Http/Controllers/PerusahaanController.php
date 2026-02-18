<?php

namespace App\Http\Controllers;

use App\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    public function index()
    {
        $data = Perusahaan::latest()->get();
        return view('perusahaan.index', compact('data'));
    }

    public function create()
    {
        return view('perusahaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required',
        ]);

        Perusahaan::create($request->all());

        return redirect('perusahaan')->with('success', 'Perusahaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = Perusahaan::findOrFail($id);
        return view('perusahaan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Perusahaan::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required',
        ]);

        $item->update($request->all());

        return redirect('perusahaan')->with('success', 'Perusahaan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = Perusahaan::findOrFail($id);
        $item->delete();

        return redirect('perusahaan')->with('success', 'Perusahaan berhasil dihapus!');
    }
}