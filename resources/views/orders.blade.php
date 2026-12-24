@extends('layout')
@section('title','Pesanan')
@section('content')
<h1>{{ $me->role==='worker'?'Pekerjaan saya':($me->role==='admin'?'Semua pesanan':'Pesanan saya') }}</h1>
<form class="fields filterbar"><label>Status<select name="status"><option value="">Semua status</option>@foreach(\App\Models\Booking::LABELS as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select></label>
<label>Jadwal<input type="date" name="date" value="{{ request('date') }}"></label><button>Filter</button><a href="/pesanan">Reset</a></form>
@include('orderlist')
@include('pager',['items'=>$orders])
@endsection
