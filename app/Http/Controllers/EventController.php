<?php

namespace App\Http\Controllers;
use App\Models\{Event, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->withCount('participants')->orderBy('start_date')->paginate(9);
        return view('events.index', compact('events'));
    }
    public function show(Event $event)
    {
        $event->loadCount('participants');
        $registered = auth()->check() && $event->participants()->whereKey(auth()->id())->exists();
        return view('events.show', compact('event', 'registered'));
    }
    public function create() { return $this->form(new Event); }
    public function edit(Event $event) { return $this->form($event); }
    private function form(Event $event)
    {
        return view('admin.event-form', ['event' => $event, 'categories' => Category::orderBy('name')->get()]);
    }
    public function store(Request $r)
    {
        $r->user()->events()->create($this->withImage($r, $this->data($r)));
        return redirect()->route('events.index')->with('ok', 'Événement créé.');
    }
    public function update(Request $r, Event $event)
    {
        $data = $this->data($r);
        if ($data['capacity'] < $event->participants()->count()) {
            return back()->withErrors(['capacity' => 'Capacité inférieure au nombre d’inscrits.'])->withInput();
        }
        $old = $event->image;
        $event->update($this->withImage($r, $data));
        if ($old && $old !== $event->image) Storage::disk('public')->delete($old);
        return redirect()->route('events.show', $event)->with('ok', 'Événement modifié.');
    }
    public function destroy(Event $event)
    {
        if ($event->image) Storage::disk('public')->delete($event->image);
        $event->delete();
        return redirect()->route('events.index')->with('ok', 'Événement supprimé.');
    }
    private function withImage(Request $r, array $data): array
    {
        unset($data['image']);
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('events', 'public');
        return $data;
    }
    private function data(Request $r): array
    {
        return $r->validate(['title' => 'required|max:255', 'description' => 'nullable',
            'start_date' => 'required|date', 'end_date' => 'required|date|after:start_date',
            'capacity' => 'required|integer|min:1', 'price' => 'required|numeric|min:0|max:999999',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
    }
}
