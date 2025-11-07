<x-app-layout>
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="text-center mb-4">About University Event Hub</h1>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="mb-3">Our Mission</h3>
                        <p class="mb-4">
                            The University Event Hub serves as a centralized platform for the entire Makerere University
                            community to discover, register, and manage events from various organizers including university
                            departments, student organizations, and external partners.
                        </p>

                        <h3 class="mb-3">Event Organizers We Support</h3>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="text-center p-3">
                                    <i class="bi bi-building fs-1 text-primary"></i>
                                    <h5>University Departments</h5>
                                    <p class="text-muted">MUBS, CEDAT, COCIS, and all faculties</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3">
                                    <i class="bi bi-people fs-1 text-success"></i>
                                    <h5>Student Organizations</h5>
                                    <p class="text-muted">Guild, clubs, associations</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3">
                                    <i class="bi bi-briefcase fs-1 text-warning"></i>
                                    <h5>External Partners</h5>
                                    <p class="text-muted">Companies, NGOs, government</p>
                                </div>
                            </div>
                        </div>

                        <h3 class="mb-3">For Students</h3>
                        <p class="mb-4">
                            Discover events from across the university and beyond. From academic workshops and career
                            fairs to social gatherings and leadership summits - find everything in one place.
                        </p>

                        <h3 class="mb-3">For Event Organizers</h3>
                        <p>
                            Whether you're a university department, student group, or external organization,
                            our platform helps you reach the entire university community and manage registrations efficiently.
                        </p>

                        <div class="text-center mt-4">
                            <a href="{{ route('register-event.create') }}" class="btn btn-primary me-2">Register for Event</a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Browse Events</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
