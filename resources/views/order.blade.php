@extends('layout')
@section('title','Pesanan #'.$b->id)
@section('content')
<a href="/pesanan"><x-i n="chevron-left"/> Daftar pesanan</a>
<div class="split">
<div class="stack">
<section class="panel stack">
<div class="row spread"><h2>Pesanan #{{ $b->id }}</h2><span class="pill {{ $b->status }}">{{ $b::LABELS[$b->status] }}</span></div>
<div><h1>{{ $b->skill_name }}</h1><span><x-i n="calendar-days"/> {{ $b->scheduled_at->translatedFormat('d F Y, H:i') }} WIB</span> · {{ $b->service_area }}</div>
<div class="fields"><div><small>Pencari jasa</small><h3>{{ $b->customer->name }}</h3></div><div><small>Pekerja</small><h3>{{ $b->worker->name }}</h3></div></div>
<div><h3>Deskripsi kebutuhan</h3><p class="pre">{{ $b->description }}</p></div>
@if($b->reason)<div><h3>Alasan</h3><p>{{ $b->reason }}</p></div>@endif
@if($me->role!=='admin'&&in_array($b->status,['ACCEPTED','COMPLETED']))
<div class="flash"><b>Alamat dan kontak</b><p>{{ $b->address }}</p>Pencari jasa · {{ $b->customer->phone }}<br>Pekerja · {{ $b->worker->phone }}</div>
@elseif($b->status==='PENDING')<small>Alamat dan nomor HP hanya terbuka untuk kedua pihak setelah pesanan diterima.</small>@endif
<div class="divider">Estimasi <strong>Rp{{ number_format($b->estimated_amount,0,',','.') }}</strong> / {{ $b->rate_unit }}<br><small>Biaya akhir disepakati oleh kedua pihak.</small></div>
</section>
@if($b->status==='COMPLETED'&&$me->role==='customer')
<section class="panel stack"><h2>Ulasan Anda</h2>
@if(!$b->review)<a class="btn" href="/pesanan/{{ $b->id }}/ulasan">Beri ulasan</a>
@elseif($b->review->trashed())<span>Ulasan telah dihapus.</span>
@elseif(!$b->review->is_visible)<span>Ulasan disembunyikan oleh admin.</span>
@else
@include('comment',['review'=>$b->review])
<div class="row"><a href="/pesanan/{{ $b->id }}/ulasan">Ubah ulasan</a>
<form method="post" action="/pesanan/{{ $b->id }}/ulasan" data-confirm="Hapus ulasan? Pesanan tidak bisa diulas kembali.">@csrf @method('delete')<button class="danger">Hapus ulasan</button></form></div>
@endif</section>@endif
</div>
<aside class="stack">
@if($me->role!=='admin'&&in_array($b->status,['PENDING','ACCEPTED']))
<div class="panel stack">
@if($me->role==='worker')
<form class="stack" method="post" data-confirm="Konfirmasi perubahan status pekerjaan?">@csrf @method('patch')
@if($b->status==='PENDING')<button name="status" value="ACCEPTED">Terima</button>
@else<button name="status" value="COMPLETED">Tandai selesai</button>@endif</form>
@endif
@php($reject=$me->role==='worker'&&$b->status==='PENDING')
<form method="post" class="stack" data-confirm="Yakin ingin {{ $reject?'menolak':'membatalkan' }} pesanan ini?">@csrf @method('patch')
<label>Alasan {{ $reject?'penolakan':'pembatalan' }} {{ $me->role==='customer'||$reject?'(opsional)':'' }}<textarea maxlength="500" name="reason" @required($me->role==='worker'&&!$reject)></textarea></label>
<button class="danger" name="status" value="{{ $reject?'REJECTED':'CANCELLED' }}">{{ $reject?'Tolak':'Batalkan pesanan' }}</button></form>
</div>@endif
<section class="panel stack"><h3>Riwayat status</h3>
@foreach($events as $event)<div><b>{{ $b::LABELS[$event->status] }}</b><br><small>{{ \Illuminate\Support\Carbon::parse($event->created_at)->translatedFormat('d M Y, H:i') }} WIB</small></div>@endforeach</section>
</aside></div>
@endsection
