<?php

namespace App\Http\Controllers;

use App\Member;
use App\Perusahaan;
use App\MembershipType;
use Illuminate\Http\Request;

use PDF;

class MemberController extends Controller
{
    public function index()
    {
        $data = Member::with(['perusahaan','membershipType'])->latest()->get();
        return view('member.index', compact('data'));
    }

    public function create()
    {
        $perusahaan = Perusahaan::all();
        $membership = MembershipType::all();

        return view('member.create', compact('perusahaan','membership'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'perusahaan_id' => 'required',
            'membership_type_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        Member::create($request->all());

        return redirect('member')->with('success', 'Data Member berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = Member::findOrFail($id);

        $perusahaan = Perusahaan::all();
        $membership = MembershipType::all();

        return view('member.edit', compact('item','perusahaan','membership'));
    }

    public function update(Request $request, $id)
    {
        $item = Member::findOrFail($id);

        $request->validate([
            'perusahaan_id' => 'required',
            'membership_type_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $item->update($request->all());

        return redirect('member')->with('success', 'Data Member berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = Member::findOrFail($id);
        $item->delete();

        return redirect('member')->with('success', 'Data Member berhasil dihapus!');
    }

    // ===============================
    // PRINT PDF DATA MEMBER
    // ===============================
    public function print()
    {
        $data = Member::with(['perusahaan','membershipType'])->get();
        $pdf = PDF::loadView('member.print', compact('data'));
        return $pdf->download('data-member.pdf');
    }
}