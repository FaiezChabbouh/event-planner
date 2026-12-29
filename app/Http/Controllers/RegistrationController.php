<?php

namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index()
    {
        $events = auth()->user()->registeredEvents()->orderBy('start_date')->get();
        return view('events.mine', compact('events'));
    }
    public function store(Event $event)
    {
        // Transaction + verrou : évite de dépasser la capacité en cas de requêtes simultanées
        $error = DB::transaction(function () use ($event) {
            $locked = Event::lockForUpdate()->findOrFail($event->id);
            if ($locked->participants()->whereKey(auth()->id())->exists()) return 'Vous êtes déjà inscrit.';
            if ($locked->participants()->count() >= $locked->capacity) return 'Événement complet.';
            $locked->participants()->attach(auth()->id());
            return null;
        });
        return $error ? back()->withErrors($error) : back()->with('ok', 'Inscription confirmée.');
    }
    public function destroy(Event $event)
    {
        $event->participants()->detach(auth()->id());
        return back()->with('ok', 'Désinscription effectuée.');
    }
}
