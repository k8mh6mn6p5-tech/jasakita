@extends('layout')
@section('title','Ulasan')
@section('content')
<form class="panel narrow stack" method="post">@csrf @if($b->review) @method('put') @endif
<h1>Bagaimana hasilnya?</h1><span>{{ $b->skill_name }} · {{ $b->worker->name }}</span>
<fieldset><legend>Penilaian</legend><div class="row stars">
@for($i=1;$i<=5;$i++)<label class="check"><input required type="radio" name="rating" value="{{ $i }}" @checked(old('rating',$b->review?->rating)==$i)>{{ $i }}★</label>@endfor</div></fieldset>
<label>Komentar<textarea required minlength="10" maxlength="500" name="comment" placeholder="Ceritakan pengalaman Anda dalam 10–500 karakter.">{{ old('comment',$b->review?->comment) }}</textarea></label>
<button>Simpan ulasan</button></form>
@endsection
