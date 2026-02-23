@extends('layouts.app')

@section('title','Dashboard')
@section('page_title','Start Page')

@section('content')
<div class="row">

  <div class="col-lg-4 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ $jumlahMember }}</h3>
        <p>Member</p>
      </div>
      <div class="icon">
        <i class="fas fa-crown"></i>
      </div>
      <a href="{{ url('member') }}" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-4 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ $jumlahPerusahaan }}</h3>
        <p>Perusahaan</p>
      </div>
      <div class="icon">
        <i class="fas fa-building"></i>
      </div>
      <a href="{{ url('perusahaan') }}" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-4 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>{{ $jumlahMembership }}</h3>
        <p>Membership</p>
      </div>
      <div class="icon">
        <i class="fas fa-id-card"></i>
      </div>
      <a href="{{ url('membership-type') }}" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

</div>
@endsection