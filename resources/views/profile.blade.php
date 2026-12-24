@extends('layout')
@section('title','Profil jasa')
@section('content')
<div class="medium stack"><h1>Profil jasa</h1>
<form class="panel stack" method="post" enctype="multipart/form-data">@csrf @method('put')
<label>Deskripsi jasa<textarea required maxlength="1000" name="bio" placeholder="Apa yang bisa Anda bantu?">{{ old('bio',$p->bio) }}</textarea></label>
<label>Pengalaman kerja (opsional)<textarea maxlength="3000" name="experience">{{ old('experience',$p->experience) }}</textarea></label>
<h3>Keahlian</h3><small>Pilih minimal satu keahlian aktif.</small>
<div class="fields">
@foreach($categories as $cat)
@if($cat->skills->count())<fieldset><legend>{{ $cat->name }}</legend>
@foreach($cat->skills as $s)<label class="check"><input name="skills[]" value="{{ $s->id }}" type="checkbox" @checked(in_array($s->id,(array)old('skills',$p->skills->modelKeys())))>{{ $s->name }}</label>@endforeach
</fieldset>@endif
@endforeach
</div>
<div class="fields">
<label>Tarif (Rp)<input type="number" min="1" max="999999999" name="estimated_rate" required value="{{ old('estimated_rate',$p->estimated_rate) }}"></label>
<label>Satuan<select name="rate_unit">@foreach($p::UNITS as $unit)<option value="{{ $unit }}" @selected(old('rate_unit',$p->rate_unit)===$unit)>Per {{ $unit }}</option>@endforeach</select></label>
<label>Area layanan<select name="service_area" required><option value="">Pilih kecamatan</option>@foreach($p::AREAS as $area)<option @selected(old('service_area',$p->service_area)===$area)>{{ $area }}</option>@endforeach</select></label>
<label>Ketersediaan<select name="available"><option value="1">Tersedia</option><option value="0" @selected(!old('available',$p->available??true))>Tidak tersedia</option></select></label></div>
<label>Ganti foto profil<input type="file" name="photo" accept="image/jpeg,image/png"></label>
<label>Ganti portofolio (maks. 3 foto)<input type="file" multiple name="portfolio[]" accept="image/jpeg,image/png"></label>
@if($p->portfolio)<label class="check"><input type="checkbox" name="clear" value="1">Kosongkan portofolio</label>@endif
<small>Gunakan JPG atau PNG maksimal 2 MB per foto. Foto dan deskripsi dapat dilihat publik. Jangan cantumkan alamat lengkap atau nomor HP.</small>
<button>Simpan profil jasa</button></form>
@if($p->exists)<form method="post" data-confirm="Hapus profil jasa dari pencarian? Riwayat tetap tersimpan.">@csrf @method('delete')<button class="danger">Hapus profil jasa</button></form>@endif
</div>
@endsection
