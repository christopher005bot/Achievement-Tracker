<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> My Achievements</p>
            <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <span class="dashboard-profile-name">{{ auth()->user()->name }}</span>
                <span class="visually-hidden">Open profile settings</span>
            </a>
        </header>

        <section class="achievement-page-heading" aria-labelledby="achievements-heading">
            <div>
                <p class="dashboard-eyebrow">MILESTONES</p>
                <h1 id="achievements-heading">My Achievements</h1>
                <p>Keep track of the moments, wins, and milestones you’re proud of.</p>
            </div>
            <a class="achievement-primary-button" href="{{ route('achievements.create') }}">
                <span aria-hidden="true">+</span>
                Add achievement
            </a>
        </section>

        @if (session('status'))
            <div class="achievement-status" role="status">{{ session('status') }}</div>
        @endif

        @if ($achievements->isEmpty())
            <section class="achievement-empty-state" aria-labelledby="empty-achievements-heading">
                <span class="achievement-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"></path></svg>
                </span>
                <h2 id="empty-achievements-heading">Your next milestone starts here</h2>
                <p>You haven’t added any achievements yet. Record a win and it’ll be waiting here whenever you need a reminder of how far you’ve come.</p>
                <a class="achievement-primary-button" href="{{ route('achievements.create') }}">Add your first achievement</a>
            </section>
        @else
            <div class="achievement-list-heading">
                <h2>All achievements</h2>
                <span>{{ $achievements->total() }} {{ \Illuminate\Support\Str::plural('achievement', $achievements->total()) }}</span>
            </div>

            <div class="achievement-card-grid">
                @foreach ($achievements as $achievement)
                    <article class="achievement-management-card">
                        <div class="achievement-card-meta">
                            <span class="achievement-category-pill">{{ $achievement->category ?: 'Uncategorized' }}</span>
                            @if ($achievement->achieved_at)
                                <time datetime="{{ $achievement->achieved_at->toDateString() }}">{{ $achievement->achieved_at->format('M j, Y') }}</time>
                            @else
                                <span>Date not set</span>
                            @endif
                        </div>

                        <h3><a href="{{ route('achievements.show', $achievement) }}">{{ $achievement->title ?: 'Untitled achievement' }}</a></h3>
                        <p class="achievement-card-description">{{ $achievement->description ?: 'No description added.' }}</p>

                        <div class="achievement-card-actions">
                            <a class="achievement-text-link" href="{{ route('achievements.show', $achievement) }}">View details</a>
                            <a class="achievement-secondary-button" href="{{ route('achievements.edit', $achievement) }}">Edit</a>
                            <form method="POST" action="{{ route('achievements.destroy', $achievement) }}" onsubmit="return confirm('Delete this achievement? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button class="achievement-danger-button" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($achievements->hasPages())
                <nav class="achievement-pagination" aria-label="Achievements pagination">
                    @if ($achievements->onFirstPage())
                        <span aria-disabled="true">Previous</span>
                    @else
                        <a href="{{ $achievements->previousPageUrl() }}">Previous</a>
                    @endif

                    <span>Page {{ $achievements->currentPage() }} of {{ $achievements->lastPage() }}</span>

                    @if ($achievements->hasMorePages())
                        <a href="{{ $achievements->nextPageUrl() }}">Next</a>
                    @else
                        <span aria-disabled="true">Next</span>
                    @endif
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
