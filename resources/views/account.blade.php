@extends('layout')
@section('title','Akun')
@section('content')
<h1>Pengaturan akun</h1>
<div class="split even">
<form class="panel stack" method="post" enctype="multipart/form-data">@csrf @method('put')
<div class="row"><x-avatar :user="$me"/><div><b>{{ $me->email }}</b><br>{{ $me::ROLES[$me->role] }}</div></div>
<label>Nama lengkap<input name="name" value="{{ old('name',$me->name) }}" required minlength="2" maxlength="80"></label>
<label>Nomor HP<input name="phone" pattern="[0-9]{10,15}" value="{{ old('phone',$me->phone) }}" required></label>
<label>Ganti foto (JPG atau PNG, maks. 2 MB)<input name="photo" type="file" accept="image/jpeg,image/png"></label>
<button>Simpan perubahan</button></form>
<form class="panel stack" action="/sandi" method="post">@csrf @method('put')
<h2>Ganti kata sandi</h2>
<label>Kata sandi saat ini<input type="password" name="current_password" autocomplete="current-password" required></label>
<label>Kata sandi baru<input type="password" minlength="8" name="password" autocomplete="new-password" required></label>
<label>Konfirmasi kata sandi baru<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
<button>Ganti kata sandi</button></form>
</div>
@endsection
