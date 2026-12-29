@extends('layout')
@section('content')
<div class="panel wide">
<h1>{{ $event->exists ? 'Modifier l’événement' : 'Nouvel événement' }}</h1>
<form method="post" enctype="multipart/form-data" action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}">
@csrf @if($event->exists) @method('PUT') @endif
<label>Titre<input name="title" value="{{ old('title', $event->title) }}" required></label>
<label>Image (JPG, PNG ou WEBP, 2 Mo max)<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></label>
<label>Description<textarea name="description" rows="4">{{ old('description', $event->description) }}</textarea></label>
<label>Début<input type="datetime-local" name="start_date" value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}" required></label>
<label>Fin<input type="datetime-local" name="end_date" value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}" required></label>
<label>Capacité<input type="number" min="1" name="capacity" value="{{ old('capacity', $event->capacity) }}" required></label>
<label>Prix (TND)<input type="number" min="0" step="0.01" name="price" value="{{ old('price', $event->price ?? 0) }}" required></label>
<label>Catégorie<select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $event->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
<button>Enregistrer</button>
</form>
</div>
@endsection
