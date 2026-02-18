@extends('layouts.app')

@php
$header = "Tambah User";
@endphp

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ url('user') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ url('user') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection