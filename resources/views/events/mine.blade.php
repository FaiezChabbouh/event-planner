@extends('layout')
@section('content')
<h1>Mes inscriptions</h1>
@forelse($events as $event)<div class="card"><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a> · {{ $event->start_date->format('d/m/Y H:i') }}</div>
@empty <p>Aucune inscription.</p> @endforelse
@endsection
