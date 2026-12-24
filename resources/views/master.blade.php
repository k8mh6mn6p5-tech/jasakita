<form method="post" action="/admin/kategori/{{ $parent?'keahlian':'kategori' }}{{ $item?'/'.$item->id:'' }}" class="stack edit" @if($item) data-confirm="Terapkan perubahan pada data ini?" @endif>
@csrf
<div class="fields">
<label>Nama<input required maxlength="80" name="name" value="{{ $item?->name }}"></label>
<label>Status<select name="is_active"><option value="1">Aktif</option><option value="0" @selected($item&&!$item->is_active)>Nonaktif</option></select></label>
@if($parent)<label>Kategori<select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}" @selected($c->id===$parent->id)>{{ $c->name }}</option>@endforeach</select></label>@endif
</div>
@if(!$parent)<label>Deskripsi<input required maxlength="240" name="description" value="{{ $item?->description }}"></label>@if($item)<small>Slug otomatis · {{ $item->slug }}</small>@endif @endif
<div class="row"><button>Simpan</button>@if($item)<button class="danger" name="action" value="delete" formnovalidate>Hapus</button>@endif</div>
</form>
