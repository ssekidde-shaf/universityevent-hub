<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Event Registrations</h1>
                <p class="text-muted">View and manage event registrations</p>
            </div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar"></i> Manage Events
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
                @if($registrations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Contact Info</th>
                                    <th>Event</th>
                                    <th>Organizer</th>
                                    <th>Event Date</th>
                                    <th>Registered On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrations as $registration)
                                    <tr>
                                        <td>
                                            <strong>{{ $registration->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $registration->student_number }}</small>
                                        </td>
                                        <td>
                                            {{ $registration->email }}<br>
                                            <small class="text-muted">{{ $registration->phone }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $registration->event->title }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $registration->event->venue }}</small>
                                        </td>
                                        <td>
                                            <span class="badge
                                                @if($registration->event->organizer_type == 'university') bg-primary
                                                @elseif($registration->event->organizer_type == 'external') bg-success
                                                @else bg-warning text-dark @endif">
                                                {{ $registration->event->organizer }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $registration->event->date->format('M j, Y') }}<br>
                                            <small class="text-muted">{{ $registration->event->date->format('g:i A') }}</small>
                                        </td>
                                        <td>
                                            {{ $registration->created_at->format('M j, Y') }}<br>
                                            <small class="text-muted">{{ $registration->created_at->format('g:i A') }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.registrations.destroy', $registration) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this registration?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-people fs-1 text-muted mb-3"></i>
                        <h4 class="text-muted">No Registrations Yet</h4>
                        <p class="text-muted">When students register for events, they will appear here.</p>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-primary">
                            <i class="bi bi-calendar"></i> Manage Events
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
