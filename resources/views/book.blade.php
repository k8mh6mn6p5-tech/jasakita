@extends('layout')
@section('title','Ajukan pemesanan')
@section('content')
<div class="medium stack"><h1>Ajukan pemesanan</h1>
<form method="post" class="panel stack">@csrf
<div class="row"><x-avatar :user="$p->user"/><div><h3>{{ $p->user->name }} · {{ $p->service_area }}</h3>@include('price')</div></div>
<small>Tarif berupa estimasi. Biaya akhir disepakati langsung oleh kedua pihak.</small>
<div class="fields">
<label>Keahlian<select name="skill_id" required>@foreach($p->skills as $s)<option value="{{ $s->id }}" @selected(old('skill_id')==$s->id)>{{ $s->name }}</option>@endforeach</select></label>
<label>Tanggal dan waktu (WIB)<input name="scheduled_at" type="datetime-local" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" value="{{ old('scheduled_at') }}" required></label>
</div>
<label>Alamat lengkap<textarea name="address" required maxlength="500" placeholder="Nama jalan, nomor rumah, dan patokan">{{ old('address') }}</textarea></label>
<small>Pekerja baru dapat melihat alamat dan nomor HP Anda setelah menerima pesanan.</small>
<label>Deskripsi kebutuhan<textarea name="description" required minlength="20" maxlength="1000" placeholder="Ceritakan pekerjaan dalam 20–1.000 karakter. Jangan masukkan alamat dan nomor HP di sini.">{{ old('description') }}</textarea></label>
<button>Kirim permintaan</button></form></div>
@endsection
