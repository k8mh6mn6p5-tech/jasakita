@extends('layout')
@section('content')
<section class="hero">
<div class="copy">
<span class="eyebrow"><x-i n="map-pin"/> Kota Bandung</span>
<h1>Temukan jasa<br>tepat <em>di dekatmu.</em></h1>
<p>Dari perbaikan rumah sampai urusan harian, pilih pekerja lokal berdasarkan tarif dan ulasan pelanggan.</p>
<form action="/cari">@include('finder')</form>
<div class="row popular"><b>Populer</b>@foreach(['Servis AC','Tukang kayu','Bersih rumah'] as $q)<a href="/cari?q={{ urlencode($q) }}">{{ $q }}</a>@endforeach</div>
</div>
<div class="heroimg"><img src="/assets/hero.webp" alt="Dua pekerja jasa kebersihan dan pertukangan" fetchpriority="high">
@if($profiles->first()?->ratings_count)
<a href="/pekerja/{{ $profiles->first()->id }}" class="float"><span class="star"><x-i n="star"/></span><span><strong>{{ number_format($profiles->first()->ratings_avg_rating,1,',','.') }} / 5</strong><small>{{ $profiles->first()->user->name }}</small></span></a>
@endif</div>
</section>
<section class="section" id="kategori">
<div class="heading"><h2>Kategori jasa</h2><a href="/cari">Lihat semua jasa <x-i n="arrow-right"/></a></div>
<div class="categories">
@foreach($categories as $cat)
<a class="category c{{ $loop->index%8 }}" href="/cari?category={{ $cat->id }}" title="{{ $cat->description }}">
<span><x-i :n="['hammer','wrench','sparkles','truck','trees','hand-helping','car','scissors'][$cat->id-1]??'tag'"/></span>
<b>{{ $cat->name }}</b><small>{{ $counts[$cat->id]??0 }} pekerja</small></a>
@endforeach
</div></section>
<section class="section">
<div class="heading"><h2>Pekerja pilihan</h2><a href="/cari">Lihat semua <x-i n="arrow-right"/></a></div>
@include('cards')
</section>
<section class="section" id="cara"><h2>Cara kerja JasaKita</h2>
<div class="grid">
@foreach([['Cari pekerja','Pilih keahlian dan area, lalu bandingkan tarif serta ulasan.'],['Ajukan pesanan','Kirim jadwal dan kebutuhan. Kontak terbuka setelah pekerja menerima.'],['Beri ulasan','Sepakati biaya langsung dengan pekerja. Beri penilaian setelah pekerjaan selesai.']] as [$step,$explain])
<div><em>0{{ $loop->iteration }}</em><h3>{{ $step }}</h3><p>{{ $explain }}</p></div>@endforeach
</div>
@guest<a class="btn" href="/daftar?role=worker">Daftar sebagai pekerja <x-i n="arrow-right"/></a>@endguest</section>
@endsection
