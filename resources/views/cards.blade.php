<div class="grid">
@forelse($profiles as $p)
<a class="panel card" href="/pekerja/{{ $p->id }}">
<div class="row"><x-avatar :user="$p->user"/><div><h3>{{ $p->user->name }}</h3><span>{{ ($p->skills->firstWhere('id',request('skill')) ?? $p->skills->first())->name }}</span></div></div>
<div class="row spread"><small><x-i n="map-pin"/> {{ $p->service_area }}</small>@include('rating')</div>
<div class="row spread divider"><span>@include('price')</span><span class="pill {{ !$p->available?'off':'' }}">{{ $p->available?'Tersedia':'Tidak tersedia' }}</span></div>
</a>
@empty
<div class="panel empty"><h3>Belum ada pekerja yang cocok</h3><p>Coba kata kunci lain atau pilih area yang lebih luas.</p><a class="btn" href="/cari">Reset filter</a></div>
@endforelse</div>
