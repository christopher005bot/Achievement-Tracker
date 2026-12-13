<x-app-layout>
    <div class="dashboard-content goal-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> My Goals</p>
            <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <span class="dashboard-profile-name">{{ auth()->user()->name }}</span>
                <span class="visually-hidden">Open profile settings</span>
            </a>
        </header>

        <section class="achievement-page-heading" aria-labelledby="goals-heading">
            <div>
                <p class="dashboard-eyebrow">FOCUS ON WHAT’S NEXT</p>
                <h1 id="goals-heading">My Goals</h1>
                <p>Set a direction, track your progress, and celebrate when you get there.</p>
            </div>
            <a class="achievement-primary-button" href="{{ route('goals.create') }}">
                <span aria-hidden="true">+</span>
                Add goal
            </a>
        </section>

        @if (session('status'))
            <div class="achievement-status" role="status">{{ session('status') }}</div>
        @endif

        <nav class="goal-filters" aria-label="Filter goals">
            @foreach (['all' => 'All goals', 'active' => 'Active', 'completed' => 'Completed', 'overdue' => 'Overdue'] as $value => $label)
                <a
                    class="goal-filter-link {{ $filter === $value ? 'is-selected' : '' }}"
                    href="{{ route('goals.index', ['filter' => $value]) }}"
                    @if ($filter === $value) aria-current="page" @endif
                >{{ $label }}</a>
            @endforeach
        </nav>

        @if ($goals->isEmpty())
            <section class="achievement-empty-state" aria-labelledby="empty-goals-heading">
                <span class="achievement-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><circle cx="12" cy="12" r="5"></circle><circle cx="12" cy="12" r="1"></circle></svg>
                </span>
                @if ($filter === 'all')
                    <h2 id="empty-goals-heading">Choose your next goal</h2>
                    <p>You haven’t added any goals yet. Start with one meaningful step and track your progress here.</p>
                    <a class="achievement-primary-button" href="{{ route('goals.create') }}">Add your first goal</a>
                @else
                    <h2 id="empty-goals-heading">No {{ $filter }} goals</h2>
                    <p>There are no goals in this filter right now.</p>
                    <a class="achievement-secondary-button" href="{{ route('goals.index') }}">View all goals</a>
                @endif
            </section>
        @else
            <div class="goal-list-heading">
                <h2>{{ ucfirst($filter) }} goals</h2>
                <span>{{ $goals->total() }} {{ \Illuminate\Support\Str::plural('goal', $goals->total()) }}</span>
            </div>

            <div class="goal-card-grid">
                @foreach ($goals as $goal)
                    @php($isOverdue = $goal->status === \App\Models\Goal::STATUS_ACTIVE && $goal->deadline && $goal->deadline->lt(today()))
                    <article class="goal-card">
                        <div class="goal-card-topline">
                            <span class="goal-category-badge">{{ $goal->category }}</span>
                            <span class="goal-status-badge goal-status-{{ $goal->status }}">{{ ucfirst($goal->status) }}</span>
                        </div>

                        <h3><a href="{{ route('goals.show', $goal) }}">{{ $goal->title }}</a></h3>
                        <p class="goal-card-description">{{ $goal->description ?: 'No description added.' }}</p>

                        <div class="goal-card-progress-label">
                            <span>Progress</span>
                            <strong>{{ $goal->progress }}%</strong>
                        </div>
                        <div class="goal-progress-track" role="progressbar" aria-label="Progress for {{ $goal->title }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $goal->progress }}">
                            <span style="width: {{ $goal->progress }}%"></span>
                        </div>

                        <div class="goal-deadline {{ $isOverdue ? 'is-overdue' : '' }}">
                            @if ($goal->deadline)
                                <span>{{ $isOverdue ? 'Overdue' : 'Deadline' }}</span>
                                <time datetime="{{ $goal->deadline->toDateString() }}">{{ $goal->deadline->format('M j, Y') }}</time>
                            @else
                                <span>No deadline</span>
                            @endif
                        </div>

                        <div class="goal-card-actions">
                            <a class="achievement-text-link" href="{{ route('goals.show', $goal) }}">View details</a>
                            <a class="achievement-secondary-button" href="{{ route('goals.edit', $goal) }}">Edit</a>
                            <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('Delete this goal? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button class="achievement-danger-button" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($goals->hasPages())
                <nav class="achievement-pagination" aria-label="Goals pagination">
                    @if ($goals->onFirstPage())
                        <span aria-disabled="true">Previous</span>
                    @else
                        <a href="{{ $goals->previousPageUrl() }}">Previous</a>
                    @endif

                    <span>Page {{ $goals->currentPage() }} of {{ $goals->lastPage() }}</span>

                    @if ($goals->hasMorePages())
                        <a href="{{ $goals->nextPageUrl() }}">Next</a>
                    @else
                        <span aria-disabled="true">Next</span>
                    @endif
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
