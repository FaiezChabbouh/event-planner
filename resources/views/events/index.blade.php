@extends('layout')
@section('content')
<section class="hero">
<h1>Vivez vos prochains événements</h1>
<p>Découvrez les conférences et ateliers à venir, puis réservez votre place en un clic.</p>
</section>
<div class="grid">
@forelse($events as $event)
<article class="card">
@if($event->image)<img class="cover" src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}">@else<div class="cover"></div>@endif
<div class="body">
<span class="badge">{{ $event->category->name }}</span>
<h3>{{ $event->title }}</h3>
<span class="mut">🗓 {{ $event->start_date->format('d/m/Y à H:i') }}</span>
<span class="mut">👥 {{ $event->capacity - $event->participants_count }} place(s) restante(s)</span>
<a class="btn" href="{{ route('events.show', $event) }}">Voir les détails</a>
</div>
</article>
@empty
<p class="mut">Aucun événement.</p>
@endforelse
</div>
{{ $events->links('pagination::simple-default') }}
@endsection
