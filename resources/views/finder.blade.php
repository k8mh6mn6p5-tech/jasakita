<div class="finder">
<label><x-i n="search"/><input name="q" aria-label="Kata kunci" type="search" placeholder="Butuh jasa apa?" maxlength="100" value="{{ request('q') }}"></label>
<label><x-i n="map-pin"/><select aria-label="Kecamatan" name="area"><option value="">Semua area</option>
@foreach(\App\Models\WorkerProfile::AREAS as $area)<option @selected(request('area')===$area)>{{ $area }}</option>@endforeach
</select><x-i n="chevron-down"/></label>
<button>Cari Jasa</button>
</div>
