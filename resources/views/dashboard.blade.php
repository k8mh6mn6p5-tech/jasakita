@extends('layout')
@section('title','Dasbor')
@section('content')
<div class="heading"><div><small>{{ $me::ROLES[$me->role] }}</small><h1>Halo, {{ str($me->name)->before(' ') }}!</h1></div>
@if($me->role==='customer')<a class="btn" href="/cari">Cari jasa <x-i n="search"/></a>
@elseif($me->role==='worker')<a class="btn" href="/profil">{{ $profile?'Edit':'Lengkapi' }} profil jasa</a>
@else<a class="btn" href="/admin/pengguna">Kelola pengguna</a>@endif</div>
@if($me->role==='worker')
@if($profile)
<div class="row wraprow">@include('rating',['p'=>$profile])<a href="/pekerja/{{ $profile->id }}">Lihat profil publik <x-i n="arrow-up-right"/></a><a href="/pesanan?status=PENDING">Permintaan masuk</a></div>
@else<div class="flash">Lengkapi profil dan pilih keahlian aktif agar Anda muncul di pencarian.</div>@endif
@endif
<div class="stats">@foreach($stats as $key=>$count)<div class="panel"><small>{{ $key }}</small><h2>{{ $count }}</h2></div>@endforeach</div>
<div class="heading"><h2>Pesanan terbaru</h2><a href="/pesanan">Lihat semua <x-i n="arrow-right"/></a></div>
@include('orderlist')
@endsection
