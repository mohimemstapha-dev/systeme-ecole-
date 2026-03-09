@extends('layouts.app')

@section('content')
<style>
    .form-container {
        background: #fff; border-radius: 16px; padding: 30px;
        border: 1px solid #f1f1f4; box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        max-width: 800px; margin: 0 auto;
    }
    .form-label { font-weight: 600; color: #4a5568; font-size: 14px; margin-bottom: 8px; }
    .form-control, .form-select {
        border-radius: 10px; padding: 12px 15px;
        border: 1px solid #e2e8f0; transition: all 0.3s ease;
    }
    .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); }
    .input-group-text { background: #f8f9fa; border-radius: 10px 0 0 10px; border: 1px solid #e2e8f0; }
</style>

<div class="container-fluid py-4">
    <div class="mb-4 text-center">
        <h3 class="fw-bold mb-1">Edit Event</h3>
        <p class="text-muted">Updating: <span class="text-primary">{{ $event->title }}</span></p>
    </div>

    <div class="form-container">
        <form action="{{ route('events.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Location</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $event->location) }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="upcoming" {{ $event->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="completed" {{ $event->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="canceled" {{ $event->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Event Date & Time</label>
                    <input type="datetime-local" name="event_date" class="form-control"
                           value="{{ old('event_date', \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i')) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="academic" {{ $event->category == 'academic' ? 'selected' : '' }}>Academic</option>
                        <option value="sports" {{ $event->category == 'sports' ? 'selected' : '' }}>Sports</option>
                        <option value="meeting" {{ $event->category == 'meeting' ? 'selected' : '' }}>Meeting</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $event->description) }}</textarea>
                </div>

                <div class="col-12 mt-5">
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('events.index') }}" class="btn btn-light px-4 rounded-pill">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">
                            <i class="bi bi-save me-2"></i> Update Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
