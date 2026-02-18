<?php

namespace App\Http\Controllers;

use App\Member;
use App\MembershipType;
use App\Perusahaan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahMember = Member::count();
        $jumlahMembership = MembershipType::count();
        $jumlahPerusahaan = Perusahaan::count();

        return view('dashboard.index', compact('jumlahMember','jumlahMembership','jumlahPerusahaan'));
    }
}