@extends('layouts.app')

@php
$header = "Edit User";
@endphp

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ url('user/'.$item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ $item->name }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ $item->email }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password (Opsional)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ url('user') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection