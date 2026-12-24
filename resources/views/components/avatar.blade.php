@props(['user'])
@if(str_starts_with($user->photo??'', 'seed:'))
@php($i=(int)substr($user->photo,5))
<span role="img" aria-label="Foto {{ $user->name }}" class="avatar seed" style="background-position:{{ ($i%4)*100/3 }}% {{ intdiv($i,4)*100/3 }}%"></span>
@elseif($user->photo)
<img class="avatar" src="/foto/{{ $user->photo }}" alt="Foto {{ $user->name }}">
@else
<span class="avatar">{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</span>
@endif
