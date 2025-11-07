<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Edit Event</h1>
                <p class="text-muted">Update event details</p>
            </div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Events
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.events.update', $event) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Event Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                               id="title" name="title" value="{{ old('title', $event->title) }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="event_type" class="form-label">Event Type *</label>
                                        <select class="form-select @error('event_type') is-invalid @enderror"
                                                id="event_type" name="event_type" required>
                                            <option value="">Select Event Type</option>
                                            @foreach($eventTypes as $key => $value)
                                                <option value="{{ $key }}" {{ old('event_type', $event->event_type) == $key ? 'selected' : '' }}>
                                                    {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('event_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Event Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="4" required>{{ old('description', $event->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date" class="form-label">Event Date & Time *</label>
                                        <input type="datetime-local" class="form-control @error('date') is-invalid @enderror"
                                               id="date" name="date"
                                               value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" required>
                                        @error('date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="venue" class="form-label">Venue *</label>
                                        <input type="text" class="form-control @error('venue') is-invalid @enderror"
                                               id="venue" name="venue" value="{{ old('venue', $event->venue) }}" required>
                                        @error('venue')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="organizer_type" class="form-label">Organizer Type *</label>
                                        <select class="form-select @error('organizer_type') is-invalid @enderror"
                                                id="organizer_type" name="organizer_type" required>
                                            <option value="">Select Organizer Type</option>
                                            @foreach($organizerTypes as $key => $value)
                                                <option value="{{ $key }}" {{ old('organizer_type', $event->organizer_type) == $key ? 'selected' : '' }}>
                                                    {{ $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('organizer_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="organizer" class="form-label">Organizer Name *</label>
                                        <input type="text" class="form-control @error('organizer') is-invalid @enderror"
                                               id="organizer" name="organizer" value="{{ old('organizer', $event->organizer) }}" required>
                                        @error('organizer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="target_audience" class="form-label">Target Audience</label>
                                        <input type="text" class="form-control @error('target_audience') is-invalid @enderror"
                                               id="target_audience" name="target_audience"
                                               value="{{ old('target_audience', $event->target_audience) }}"
                                               placeholder="e.g., All Students, Business Students, etc.">
                                        @error('target_audience')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="capacity" class="form-label">Capacity</label>
                                        <input type="number" class="form-control @error('capacity') is-invalid @enderror"
                                               id="capacity" name="capacity" value="{{ old('capacity', $event->capacity) }}"
                                               placeholder="Leave empty for unlimited capacity" min="1">
                                        @error('capacity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Leave empty if there's no capacity limit</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Event
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
