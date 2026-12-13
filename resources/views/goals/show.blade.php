<x-app-layout>
    <div class="dashboard-content goal-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb"><a href="{{ route('goals.index') }}">My Goals</a> <span>/</span> Details</p>
            <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <span class="dashboard-profile-name">{{ auth()->user()->name }}</span>
                <span class="visually-hidden">Open profile settings</span>
            </a>
        </header>

        @if (session('status'))
            <div class="achievement-status goal-status-message" role="status">{{ session('status') }}</div>
        @endif

        @php($isOverdue = $goal->status === \App\Models\Goal::STATUS_ACTIVE && $goal->deadline && $goal->deadline->lt(today()))
        <article class="achievement-detail-card goal-detail-card">
            <div class="goal-detail-meta">
                <span class="goal-category-badge">{{ $goal->category }}</span>
                <span class="goal-status-badge goal-status-{{ $goal->status }}">{{ ucfirst($goal->status) }}</span>
                @if ($goal->deadline)
                    <span class="goal-detail-deadline {{ $isOverdue ? 'is-overdue' : '' }}">
                        {{ $isOverdue ? 'Overdue · ' : 'Deadline · ' }}{{ $goal->deadline->format('M j, Y') }}
                    </span>
                @else
                    <span class="goal-detail-deadline">No deadline</span>
                @endif
            </div>

            <p class="dashboard-eyebrow">GOAL DETAILS</p>
            <h1>{{ $goal->title }}</h1>

            <div class="goal-detail-progress-label">
                <span>Overall progress</span>
                <strong>{{ $goal->progress }}%</strong>
            </div>
            <div class="goal-progress-track goal-progress-track-large" role="progressbar" aria-label="Progress for {{ $goal->title }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $goal->progress }}">
                <span style="width: {{ $goal->progress }}%"></span>
            </div>

            <div class="achievement-detail-description">
                @if ($goal->description)
                    <p>{{ $goal->description }}</p>
                @else
                    <p class="achievement-muted">No description was added for this goal.</p>
                @endif
            </div>

            <div class="achievement-detail-actions">
                <a class="achievement-secondary-button" href="{{ route('goals.index') }}">Back to goals</a>
                <a class="achievement-primary-button" href="{{ route('goals.edit', $goal) }}">Edit goal</a>
                <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('Delete this goal? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button class="achievement-danger-button" type="submit">Delete</button>
                </form>
            </div>
        </article>
    </div>
</x-app-layout>
