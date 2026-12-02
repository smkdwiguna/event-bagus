<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
            public function index(Request $request)
    {
        $query = Event::orderBy('event_date', 'asc');

        // 1. Filter Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
        }

        // 2. Filter Kategori (Festival, Konser, dll)
        if ($request->has('category') && $request->category != '') {
            $query->where('title', 'like', '%' . $request->category . '%');
        }

        // 3. Filter Status (Buka/Tutup)
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'open') {
                $query->where('is_closed', false)->where('quota', '>', DB::raw('(SELECT COUNT(*) FROM registrations WHERE registrations.event_id = events.id)'));
            } elseif ($request->status == 'closed') {
                $query->where(function($q) {
                    $q->where('is_closed', true)
                      ->orWhereRaw('quota <= (SELECT COUNT(*) FROM registrations WHERE registrations.event_id = events.id)');
                });
            }
        }

        $events = $query->get();
        return view('events.index', compact('events'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        $count = $event->registrations()->count();
        return view('events.show', compact('event', 'count'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'event_date' => 'required|date',
            'quota' => 'required|integer|min:1',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $validated['created_by'] = Auth::id();
        Event::create($validated);

        return Redirect::route('admin.dashboard')->with('success', 'Event berhasil dibuat');
    }

    // 2. Form Edit Event
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    // 3. Proses Update Event
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'event_date' => 'required|date',
            'quota' => 'required|integer|min:1',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            // Hapus poster lama jika ada
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($validated);

        return Redirect::route('admin.dashboard')->with('success', 'Event berhasil diperbarui');
    }

    // 4. Hapus Event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Hapus poster dari storage
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }

        // Hapus event (data registrasi akan otomatis terhapus jika ada relasi onDelete cascade)
        $event->delete();

        return Redirect::route('admin.dashboard')->with('success', 'Event berhasil dihapus');
    }
}
