@extends('layouts.app')

@php
$header = "Tambah Perusahaan";
@endphp

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ url('perusahaan') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="form-group">
                <label>No Telp</label>
                <input type="text" name="no_telp" class="form-control">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"></textarea>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ url('perusahaan') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection