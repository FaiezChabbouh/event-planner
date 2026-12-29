@extends('layout')
@section('content')
<h1>Catégories</h1><form method="post" action="{{ route('categories.store') }}">@csrf<input name="name" placeholder="Nouvelle catégorie" required><button>Ajouter</button></form>
@foreach($categories as $c)<div class="card"><form method="post" action="{{ route('categories.update', $c) }}">@csrf @method('PUT')<input name="name" value="{{ $c->name }}"><button>Renommer</button></form>
<form method="post" action="{{ route('categories.destroy', $c) }}" data-confirm="Supprimer ?">@csrf @method('DELETE')<button>Supprimer ({{ $c->events_count }} événement(s))</button></form></div>@endforeach
@endsection
