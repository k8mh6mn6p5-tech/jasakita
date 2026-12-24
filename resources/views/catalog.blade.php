@extends('layout')
@section('title','Kategori dan keahlian')
@section('content')
<div class="medium stack"><h1>Kategori dan keahlian</h1>
<details class="panel"><summary>+ Tambah kategori</summary>@include('master',['item'=>null,'parent'=>null])</details>
@foreach($categories as $cat)
<details class="panel"><summary>{{ $cat->name }} · {{ $cat->skills->count() }} keahlian {{ $cat->is_active?'':' · Nonaktif' }}</summary>
@include('master',['item'=>$cat,'parent'=>null])
<h3>Keahlian</h3>
@foreach($cat->skills as $skill)
<details class="divider"><summary>{{ $skill->name }} {{ $skill->is_active?'':' · Nonaktif' }}</summary>@include('master',['item'=>$skill,'parent'=>$cat])</details>
@endforeach
<details class="divider"><summary>+ Tambah keahlian</summary>@include('master',['item'=>null,'parent'=>$cat])</details>
</details>
@endforeach</div>
@endsection
