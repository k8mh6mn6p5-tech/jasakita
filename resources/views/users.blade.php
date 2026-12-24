@extends('layout')
@section('title','Pengguna')
@section('content')
<h1>Kelola pengguna</h1>
<form class="fields filterbar">
<label>Cari<input type="search" placeholder="Nama atau email" name="q" value="{{ request('q') }}"></label>
<label>Peran<select name="role"><option value="">Semua peran</option>@foreach($me::ROLES as $role=>$label)<option value="{{ $role }}" @selected(request('role')===$role)>{{ $label }}</option>@endforeach</select></label>
<label>Status<select name="active"><option value="">Semua status</option><option value="1" @selected(request('active')==='1')>Aktif</option><option value="0" @selected(request('active')==='0')>Nonaktif</option></select></label>
<button>Filter</button><a href="/admin/pengguna">Reset</a></form>
<div class="stack">
@forelse($users as $user)<div class="panel row spread wraprow">
<div><h3>{{ $user->name }}</h3><small>{{ $user->email }}</small></div>
<span>{{ $me::ROLES[$user->role] }} · {{ $user->is_active?'Aktif':'Nonaktif' }}</span>
@if(!$me->is($user))<form action="/admin/pengguna/{{ $user->id }}" method="post" data-confirm="Ubah status akun ini?">@csrf @method('patch')
<button class="{{ $user->is_active?'danger':'alt' }}">{{ $user->is_active?'Nonaktifkan':'Aktifkan' }}</button></form>@else<b>Akun Anda</b>@endif
</div>@empty<p>Tidak ada pengguna yang sesuai.</p>@endforelse</div>
@include('pager',['items'=>$users])
@endsection
