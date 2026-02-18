@extends('layouts.app')

@php
$header = "Edit Membership";
@endphp

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ url('membership-type/'.$item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Membership</label>
                <input type="text" name="nama_membership" value="{{ $item->nama_membership }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ $item->harga }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Membership</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ $item->deskripsi }}</textarea>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ url('membership-type') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection