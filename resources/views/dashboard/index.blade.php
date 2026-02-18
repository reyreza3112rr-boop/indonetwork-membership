@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Dashboard</h3>
      </div>
      <img src="{{ asset('assets/img/logo-indonetwork.png') }}" width="170">
      <div class="card-body">
        Selamat datang di Aplikasi Pendataan Membership PT Indonetwork.
      </div>
    </div>
  </div>
</div>
@endsection


