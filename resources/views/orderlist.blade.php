<div class="stack">
@forelse($orders as $b)
<a class="panel row spread listing" href="/pesanan/{{ $b->id }}"><div><h3>#{{ $b->id }} · {{ $b->skill_name }}</h3><small>{{ $b->customer->name }} → {{ $b->worker->name }}</small></div>
<span>{{ $b->scheduled_at->translatedFormat('d M Y, H:i') }} WIB · {{ $b->service_area }}</span>
<span class="pill {{ $b->status }}">{{ $b::LABELS[$b->status] }}</span><x-i n="chevron-right"/></a>
@empty<div class="panel empty">Belum ada pesanan untuk ditampilkan.</div>@endforelse</div>
