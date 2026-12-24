@extends('layout')
@section('title','Ulasan')
@section('content')
<div class="medium stack">
<h1>{{ $me->role==='admin'?'Moderasi ulasan':'Ulasan saya' }}</h1>
@if($me->role==='worker' && ($p=\App\Models\WorkerProfile::cards()->whereUserId($me->id)->first()))@include('rating')@endif
@forelse($reviews as $review)
<section class="panel">
<a href="/pesanan/{{ $review->booking_id }}">#{{ $review->booking_id }} · {{ $review->worker->name }}</a>
@include('comment')
@if($me->role==='admin')
@if($review->moderation_note)<p>Catatan terakhir · {{ $review->moderation_note }}</p>@endif
<form class="stack" action="/admin/ulasan/{{ $review->id }}" method="post" data-confirm="Ubah visibilitas ulasan ini?">@csrf @method('patch')
<input type="hidden" name="is_visible" value="{{ $review->is_visible?0:1 }}">
<label>Alasan moderasi<input name="moderation_note" required maxlength="250"></label>
<button class="{{ $review->is_visible?'danger':'alt' }}">{{ $review->is_visible?'Sembunyikan':'Tampilkan kembali' }}</button>
</form>@endif</section>
@empty<div class="panel">Belum ada ulasan</div>@endforelse
@include('pager',['items'=>$reviews])</div>
@endsection
