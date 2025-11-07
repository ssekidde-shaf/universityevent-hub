<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Manage Events</h1>
                <p class="text-muted">Create and manage university events</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create New Event
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                @if($events->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Event Title</th>
                                    <th>Date & Time</th>
                                    <th>Venue</th>
                                    <th>Organizer</th>
                                    <th>Type</th>
                                    <th>Capacity</th>
                                    <th>Registrations</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                    <tr>
                                        <td>
                                            <strong>{{ $event->title }}</strong>
                                            <br>
                                            <small class="text-muted">{{ Str::limit($event->description, 50) }}</small>
                                        </td>
                                        <td>
                                            {{ $event->date->format('M j, Y') }}<br>
                                            <small class="text-muted">{{ $event->date->format('g:i A') }}</small>
                                        </td>
                                        <td>{{ $event->venue }}</td>
                                        <td>
                                            <span class="badge
                                                @if($event->organizer_type == 'university') bg-primary
                                                @elseif($event->organizer_type == 'external') bg-success
                                                @else bg-warning text-dark @endif">
                                                {{ $event->organizer }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ ucfirst($event->event_type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($event->capacity)
                                                {{ $event->getAvailableSeats() }}/{{ $event->capacity }}
                                            @else
                                                <span class="text-muted">Unlimited</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $event->registrations->count() }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.events.edit', $event) }}"
                                                   class="btn btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.events.destroy', $event) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this event?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                        <h4 class="text-muted">No Events Created Yet</h4>
                        <p class="text-muted">Get started by creating your first event.</p>
                        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Create First Event
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
