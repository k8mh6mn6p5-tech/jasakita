@extends('layout')
@section('title',$register?'Daftar':'Masuk')
@section('content')
<form method="post" class="panel stack narrow">@csrf
<div><h1>{{ $register?'Buat akun':'Selamat datang kembali' }}</h1><p>{{ $register?'Pilih peran Anda di JasaKita.':'Masuk untuk mengelola pesanan dan profil.' }}</p></div>
@if($register)
<label>Jenis akun<select name="role"><option value="customer">Pencari jasa</option><option value="worker" @selected(old('role',request('role'))==='worker')>Pekerja</option></select></label>
<label>Nama lengkap<input required name="name" minlength="2" maxlength="80" autocomplete="name" value="{{ old('name') }}"></label>
<label>Nomor HP<input required name="phone" inputmode="tel" pattern="[0-9]{10,15}" autocomplete="tel" value="{{ old('phone') }}" placeholder="10–15 digit"></label>
@endif
<label>Email<input required name="email" type="email" autocomplete="email" value="{{ old('email') }}"></label>
<label>Kata sandi<input required name="password" type="password" autocomplete="{{ $register?'new-password':'current-password' }}" minlength="8" placeholder="Minimal 8 karakter"></label>
@if($register)<label>Konfirmasi kata sandi<input required name="password_confirmation" type="password" autocomplete="new-password"></label>@endif
<button>{{ $register?'Daftar':'Masuk' }}</button>
<span>{{ $register?'Sudah punya akun?':'Belum punya akun?' }} <a href="{{ $register?'/masuk':'/daftar' }}">{{ $register?'Masuk':'Daftar' }}</a></span>
</form>
@endsection
