@extends('layouts.app')

@php
$header = "Daftar Membership";
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ url('membership-type/create') }}" class="btn btn-primary btn-sm">Buat Membership</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="bg-dark text-white">
                <tr>
                    <th width="50">No</th>
                    <th>Membership</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->nama_membership }}</td>
                    <td>{{ $row->deskripsi }}</td>
                    <td>Rp {{ number_format($row->harga,0,',','.') }}</td>
                    <td>
                        <a href="{{ url('membership-type/'.$row->id.'/edit') }}" class="btn btn-success btn-sm">Edit</a>

                        <form action="{{ url('membership-type/'.$row->id) }}" method="POST" style="display:inline;">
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