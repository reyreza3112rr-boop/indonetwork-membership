@extends('layouts.app')

@php
$header = "Edit Data Member";
@endphp

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ url('member/'.$item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Perusahaan</label>
                <select name="perusahaan_id" class="form-control" required>
                    @foreach($perusahaan as $p)
                        <option value="{{ $p->id }}" {{ $item->perusahaan_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Membership</label>
                <select name="membership_type_id" class="form-control" required>
                    @foreach($membership as $m)
                        <option value="{{ $m->id }}" {{ $item->membership_type_id == $m->id ? 'selected' : '' }}>
                            {{ $m->nama_membership }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $item->tanggal_mulai }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $item->tanggal_selesai }}" class="form-control" required>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ url('member') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection