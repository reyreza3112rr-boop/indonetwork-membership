@extends('layouts.app')

@php
$header = "Tampil Data Users";
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ url('user/create') }}" class="btn btn-primary btn-sm">Tambah User</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="bg-dark text-white">
                <tr>
                    <th width="50">No</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->email }}</td>
                    <td>
                        <a href="{{ url('user/'.$row->id.'/edit') }}" class="btn btn-success btn-sm">Edit</a>

                        <form action="{{ url('user/'.$row->id) }}" method="POST" style="display:inline;">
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