<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')->paginate(10);

         return view('admin.events.index', compact('events'));
    }
    public function create()
    {
        return view('admin.events.create');
    }
    public function store(Request $request)
    {
        Event::create($request->all());
        return to_route('events.index');

    }

    public function edit($id)
    {
        $event=Event::findOrFail($id);
        return view('admin.events.edit',compact('event'));
    }

    public function update(Request $request , $id)
    {
        $event=Event::findOrFail($id);
        $event->update($request->all());
        return to_route('events.index');
    }
}
