@extends('layout')
@section('title','Cari jasa')
@section('content')
<h1>Cari jasa di Bandung</h1>
<form action="/cari" class="stack filters">
@include('finder')
<div class="fields">
<label>Kategori<select name="category"><option value="">Semua kategori</option>
@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category')==$c->id)>{{ $c->name }}</option>@endforeach</select></label>
<label>Keahlian<select name="skill"><option value="">Semua keahlian</option>
@foreach($skills as $s)<option value="{{ $s->id }}" data-group="{{ $s->category_id }}" @selected(request('skill')==$s->id)>{{ $s->name }}</option>@endforeach</select></label>
<label>Urutkan<select name="sort"><option value="best">Rekomendasi</option><option value="price" @selected(request('sort')=='price')>Tarif terendah</option><option value="new" @selected(request('sort')=='new')>Profil terbaru</option></select></label>
<details @if(request()->anyFilled(['min','max','stars'])) open @endif><summary><x-i n="sliders-horizontal"/> Tarif dan rating</summary>
<div class="fields">
<label>Minimum (Rp)<input type="number" name="min" min="0" value="{{ request('min') }}"></label>
<label>Maksimum (Rp)<input type="number" name="max" min="0" value="{{ request('max') }}"></label>
<label>Rating minimal<select name="stars"><option value="">Semua rating</option>@foreach([5,4,3,2,1] as $i)<option value="{{ $i }}" @selected(request('stars')==$i)>{{ $i }} bintang</option>@endforeach</select></label>
</div></details>
</div><div class="row"><button>Terapkan filter</button><a href="/cari">Reset filter</a></div></form>
<div class="heading"><h2>{{ $profiles->total() }} pekerja ditemukan</h2></div>
@include('cards')
@include('pager',['items'=>$profiles])
@endsection
