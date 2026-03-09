@extends('layouts.app')

@section('content')
<style>
    .form-container {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        border: 1px solid #f1f1f4;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        max-width: 800px;
        margin: 0 auto;
    }
    .form-label {
        font-weight: 600;
        color: #4a5568;
        font-size: 14px;
        margin-bottom: 8px;
    }
    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    .input-group-text {
        background: #f8f9fa;
        border-radius: 10px 0 0 10px;
        border: 1px solid #e2e8f0;
    }
</style>

<div class="container-fluid py-4">
    <div class="mb-4 text-center">
        <h3 class="fw-bold mb-1">Create New Event</h3>
        <p class="text-muted">Fill in the details below to schedule a school activity</p>
    </div>

    <div class="form-container">
        <form action="{{ route('events.store') }}" method="POST">
            @csrf

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Science Fair, Staff Meeting..." required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Location</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="location" class="form-control" placeholder="Room A, Field, etc." required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Initial Status</label>
                    <select name="status" class="form-select">
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                        <option value="canceled">Canceled</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Event Date & Time</label>
                    <input type="datetime-local" name="event_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="academic">Academic</option>
                        <option value="sports">Sports</option>
                        <option value="meeting">Meeting</option>
                        <option value="holiday">Holiday</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Description (Optional)</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Briefly describe the purpose of this event..."></textarea>
                </div>

                <div class="col-12 mt-5">
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('events.index') }}" class="btn btn-light px-4 rounded-pill">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i> Save Event
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
