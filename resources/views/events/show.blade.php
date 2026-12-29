@extends('layout')
@section('content')
<div class="card">
@if($event->image)<img class="cover big" src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}">@endif
<span class="badge">{{ $event->category->name }}</span>
<h1>{{ $event->title }}</h1>
<p>{{ $event->description }}</p>
<p class="mut">🗓 Du {{ $event->start_date->format('d/m/Y H:i') }} au {{ $event->end_date->format('d/m/Y H:i') }}<br>💰 {{ $event->price }} TND<br>👥 {{ $event->capacity - $event->participants_count }} place(s) restante(s)</p>
@auth
 @if($registered)
  <form method="post" action="{{ route('events.unregister', $event) }}">@csrf @method('DELETE')<button>Se désinscrire</button></form>
 @elseif($event->participants_count < $event->capacity)
  <form method="post" action="{{ route('events.register', $event) }}">@csrf<button>S’inscrire</button></form>
 @else
  <p class="err">Complet</p>
 @endif
 @if(auth()->user()->isAdmin())
  <p><a href="{{ route('events.edit', $event) }}">✏️ Modifier</a></p>
  <form method="post" action="{{ route('events.destroy', $event) }}" data-confirm="Supprimer cet événement ?">@csrf @method('DELETE')<button>Supprimer</button></form>
 @endif
@else
 <a class="btn" href="{{ route('login') }}">Connectez-vous pour vous inscrire</a>
@endauth
</div>
@endsection
