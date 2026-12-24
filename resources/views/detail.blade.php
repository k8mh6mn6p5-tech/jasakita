@extends('layout')
@section('title',$p->user->name)
@section('content')
<a href="/cari"><x-i n="chevron-left"/> Cari jasa</a>
<div class="split">
<div class="stack">
<section class="panel stack">
<div class="row identity"><x-avatar :user="$p->user"/><div><h1>{{ $p->user->name }}</h1>@include('rating')</div></div>
<div class="row wraprow">@foreach($p->skills as $s)<span class="chip">{{ $s->name }}</span>@endforeach</div>
<div><h3>Tentang saya</h3><p class="pre">{{ $p->bio }}</p></div>
@if($p->experience)<div><h3>Pengalaman kerja</h3><p class="pre">{{ $p->experience }}</p></div>@endif
@if($p->portfolio)<h3>Portofolio</h3><div class="portfolio">@foreach($p->portfolio as $file)<a href="/foto/{{ $file }}"><img src="/foto/{{ $file }}" alt="Contoh pekerjaan {{ $loop->iteration }}"></a>@endforeach</div>@endif
</section>
<section class="panel"><h2>Ulasan pelanggan</h2>
@forelse($reviews as $review)@include('comment')@empty<p>Belum ada ulasan</p>@endforelse
@include('pager',['items'=>$reviews])</section>
</div>
<aside class="panel stack"><div class="row spread"><span><x-i n="map-pin"/> {{ $p->service_area }}</span><span class="pill {{ !$p->available?'off':'' }}">{{ $p->available?'Tersedia':'Tidak tersedia' }}</span></div>
<div class="divider"><small>Estimasi tarif</small><div class="price">@include('price')</div></div>
<small>Biaya akhir disepakati langsung oleh kedua pihak.</small>
@if(!$p->available)<button disabled>Belum tersedia</button>
@elseif(!$me||$me->role==='customer')<a class="btn" href="/pesan/{{ $p->id }}">Ajukan Pemesanan <x-i n="arrow-right"/></a>
@else<small>Pemesanan hanya untuk akun pencari jasa.</small>@endif
</aside>
</div>
@endsection
