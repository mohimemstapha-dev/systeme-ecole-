@extends('layouts.app')

@section('content')


<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">School Events</h3>
            <p class="text-muted mb-0">Manage all upcoming and past academic events</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-primary px-4 rounded-pill">
            <i class="bi bi-plus-lg me-2"></i> Add New Event
        </a>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event Details</th>
                        <th>Location</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $event->title }}</div>
                            <small class="text-muted">ID: #EV-{{ $event->id }}</small>
                        </td>
                        <td>
                            <i class="bi bi-geo-alt text-muted me-1"></i> {{ $event->location }}
                        </td>
                        <td>
                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($event->event_date)->format('D, d M Y') }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($event->event_date)->format('H:i A') }}</small>
                        </td>
                        <td>
                            @if(\Carbon\Carbon::parse($event->event_date)->isPast())
                                <span class="status-badge bg-secondary-subtle text-secondary">Completed</span>
                            @else
                                <span class="status-badge bg-success-subtle text-success">Upcoming</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('events.edit',$event->id) }}" class="btn btn-action btn-light text-primary" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button class="btn btn-action btn-light text-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/gray/calendar.svg" width="150" alt="No events" class="mb-3">
                            <p class="text-muted">No events found. Start by adding a new one!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection
