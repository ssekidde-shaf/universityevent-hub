<x-app-layout>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Welcome to University Event Hub</h1>
            <p class="lead mb-4">Discover and register for exciting events across Makerere University and partner organizations</p>
            <a href="{{ route('register-event.create') }}" class="btn btn-warning btn-lg">Register for Events</a>
        </div>
    </section>

    <!-- Events Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Upcoming Events</h2>

            @if($events->count() > 0)
                <div class="row">
                    @foreach($events as $event)
                        <div class="col-md-4 mb-4">
                            <div class="card event-card h-100">
                                <div class="card-body">
                                    <!-- Organizer Badge -->
                                    @php
                                        $badgeColors = [
                                            'university' => 'bg-primary',
                                            'student_group' => 'bg-warning text-dark',
                                            'external' => 'bg-success'
                                        ];
                                        $badgeColor = $badgeColors[$event->organizer_type] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeColor }} mb-2">{{ $event->organizer }}</span>

                                    <h5 class="card-title">{{ $event->title }}</h5>

                                    <p class="card-text">
                                        <strong>Date:</strong>
                                        {{ $event->date->format('F j, Y | g:i A') }}
                                    </p>

                                    <p class="card-text">
                                        <strong>Venue:</strong> {{ $event->venue }}
                                    </p>

                                    <p class="card-text">{{ Str::limit($event->description, 120) }}</p>

                                    <!-- Event Type Badge -->
                                    <span class="badge bg-light text-dark border mb-2">
                                        {{ ucfirst($event->event_type) }}
                                    </span>

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <a href="{{ route('register-event.create') }}?event_id={{ $event->id }}"
                                           class="btn btn-primary">
                                            Register Now
                                        </a>
                                        <small class="text-muted">
                                            @if($event->capacity)
                                                Seats: {{ $event->getAvailableSeats() }}/{{ $event->capacity }}
                                            @else
                                                Unlimited
                                            @endif
                                        </small>
                                    </div>

                                    @if($event->target_audience)
                                        <small class="text-muted d-block mt-2">
                                            <i class="bi bi-people"></i> {{ $event->target_audience }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- No Events Message -->
                <div class="text-center py-5">
                    <div class="card">
                        <div class="card-body py-5">
                            <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                            <h4 class="text-muted">No Upcoming Events</h4>
                            <p class="text-muted">Check back later for new events!</p>
                            @auth
                                <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Create First Event
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <h3 class="text-primary">{{ $events->count() }}</h3>
                    <p class="text-muted">Upcoming Events</p>
                </div>
                <div class="col-md-3">
                    <h3 class="text-success">
                        {{ \App\Models\Registration::count() }}
                    </h3>
                    <p class="text-muted">Total Registrations</p>
                </div>
                <div class="col-md-3">
                    <h3 class="text-warning">
                        {{ \App\Models\Event::where('organizer_type', 'university')->count() }}
                    </h3>
                    <p class="text-muted">University Events</p>
                </div>
                <div class="col-md-3">
                    <h3 class="text-info">
                        {{ \App\Models\Event::where('organizer_type', 'external')->count() }}
                    </h3>
                    <p class="text-muted">External Events</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
