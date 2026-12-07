<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">
                <a href="{{ route('achievements.index') }}">My Achievements</a>
                <span>/</span> Details
            </p>
            <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <span class="dashboard-profile-name">{{ auth()->user()->name }}</span>
                <span class="visually-hidden">Open profile settings</span>
            </a>
        </header>

        <article class="achievement-detail-card">
            <div class="achievement-card-meta">
                <span class="achievement-category-pill">{{ $achievement->category ?: 'Uncategorized' }}</span>
                @if ($achievement->achieved_at)
                    <time datetime="{{ $achievement->achieved_at->toDateString() }}">{{ $achievement->achieved_at->format('F j, Y') }}</time>
                @else
                    <span>Date not set</span>
                @endif
            </div>

            <p class="dashboard-eyebrow">ACHIEVEMENT DETAILS</p>
            <h1>{{ $achievement->title ?: 'Untitled achievement' }}</h1>
            <div class="achievement-detail-description">
                @if ($achievement->description)
                    <p>{{ $achievement->description }}</p>
                @else
                    <p class="achievement-muted">No description was added for this achievement.</p>
                @endif
            </div>

            <div class="achievement-detail-actions">
                <a class="achievement-secondary-button" href="{{ route('achievements.index') }}">Back to achievements</a>
                <a class="achievement-primary-button" href="{{ route('achievements.edit', $achievement) }}">Edit achievement</a>
                <form method="POST" action="{{ route('achievements.destroy', $achievement) }}" onsubmit="return confirm('Delete this achievement? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button class="achievement-danger-button" type="submit">Delete</button>
                </form>
            </div>
        </article>
    </div>
</x-app-layout>
