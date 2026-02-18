@extends('layouts.app')

@php
$header = "Data Membership";
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ url('member/create') }}" class="btn btn-primary btn-sm">Tambah Data Member</a>
        <a href="{{ url('member/print') }}" class="btn btn-danger btn-sm">Print PDF</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="bg-dark text-white">
                <tr>
                    <th width="50">No</th>
                    <th>Perusahaan</th>
                    <th>Membership</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->perusahaan->nama_perusahaan }}</td>
                    <td>{{ $row->membershipType->nama_membership }}</td>
                    <td>{{ $row->tanggal_mulai }}</td>
                    <td>{{ $row->tanggal_selesai }}</td>
                    <td>
                        <a href="{{ url('member/'.$row->id.'/edit') }}" class="btn btn-success btn-sm">Edit</a>

                        <form action="{{ url('member/'.$row->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection