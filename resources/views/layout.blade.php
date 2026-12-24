<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Cari jasa di Bandung') · JasaKita</title>
<link href="/assets/mark.svg" rel="icon" type="image/svg+xml">
<link href="/assets/main.css" rel="stylesheet">
<script defer src="/assets/ui.js"></script>
</head>
<body class="{{ request()->is('/')?'front':'' }}">

<header><div class="wrap bar">
<a class="brand" href="/"><img src="/assets/mark.svg" alt="" width="36" height="36">Jasa<span>Kita</span></a>
<nav id="nav">
@guest
<a href="/" @class(['current'=>request()->is('/')])>Beranda</a>
<a href="/cari" @class(['current'=>request()->is('cari','pekerja/*')])>Cari Jasa</a>
<a href="/#kategori">Kategori</a>
<a href="/#cara">Cara Kerja</a>
@else
@php($links=match($me->role){'admin'=>['dashboard'=>'Dasbor','admin/pengguna'=>'Pengguna','admin/kategori'=>'Kategori','pesanan'=>'Pesanan','ulasan'=>'Ulasan'],'worker'=>['dashboard'=>'Dasbor','profil'=>'Profil Jasa','pesanan'=>'Pekerjaan','ulasan'=>'Ulasan'],default=>['dashboard'=>'Dasbor','cari'=>'Cari Jasa','pesanan'=>'Pesanan Saya']})
@foreach($links as $path=>$label)<a href="/{{ $path }}" @class(['current'=>request()->is($path,$path.'/*')])>{{ $label }}</a>@endforeach
@endguest
</nav>
<div class="row actions">
@guest<a class="link" href="/masuk">Masuk</a><a class="btn" href="/daftar">Daftar</a>
@else<a class="row link" href="/akun"><x-avatar :user="$me"/> Akun</a>
<form method="post" action="/keluar">@csrf<button class="plain" aria-label="Keluar" title="Keluar"><x-i n="log-out"/></button></form>@endguest
<button class="plain mobile" aria-expanded="false" aria-label="Menu" aria-controls="nav"><x-i n="menu"/></button>
</div>
</div></header>
<main class="wrap">
@if($errors->any())<div class="flash bad" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@if(session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
@yield('content')
</main>
<footer><div class="wrap row spread"><b>JasaKita</b><span>Bandung &nbsp; · &nbsp; Proyek Pemrograman Web Kelas D</span><a href="/cari">Cari jasa <x-i n="arrow-right"/></a></div></footer>
</body></html>
