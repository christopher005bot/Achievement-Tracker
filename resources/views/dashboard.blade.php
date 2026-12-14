<x-app-layout>
    <div class="dashboard-content" id="overview">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> Overview</p>

            <div class="dashboard-topbar-actions">
                <div class="dashboard-search" role="search">
                    <label class="visually-hidden" for="dashboard-search">Search achievements</label>
                    <svg aria-hidden="true" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m16 16 4 4"></path>
                    </svg>
                    <input id="dashboard-search" type="search" placeholder="Search achievements" autocomplete="off">
                </div>

                <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                    <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of($user->name)->substr(0, 1)->upper() }}</span>
                    <span class="dashboard-profile-name">{{ $user->name }}</span>
                    <span class="visually-hidden">Open profile settings</span>
                </a>
            </div>
        </header>

        <section class="dashboard-welcome" aria-labelledby="welcome-heading">
            <div>
                <p class="dashboard-eyebrow">YOUR ACHIEVEHUB</p>
                <h1 id="welcome-heading">Welcome back, {{ $user->name }}</h1>
                <p class="dashboard-subtitle">A quick look at your achievements and what’s ahead.</p>
            </div>
        </section>

        <section class="dashboard-stats" aria-label="Your statistics">
            <article class="dashboard-stat-card">
                <span class="stat-icon stat-icon-purple" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"></path></svg>
                </span>
                <p>Total achievements</p>
                <strong>{{ number_format($totalAchievements) }}</strong>
                <span class="stat-caption">Recorded in your account</span>
            </article>

            <article class="dashboard-stat-card">
                <span class="stat-icon stat-icon-cyan" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                </span>
                <p>Total goals</p>
                <strong>{{ number_format($totalGoals) }}</strong>
                <span class="stat-caption">Across all categories</span>
            </article>

            <article class="dashboard-stat-card">
                <span class="stat-icon stat-icon-blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 19V5"></path><path d="M4 19h16"></path><path d="m7 15 4-4 3 2 5-6"></path></svg>
                </span>
                <p>Active goals</p>
                <strong>{{ number_format($activeGoals) }}</strong>
                <span class="stat-caption">Still in progress</span>
            </article>

            <article class="dashboard-stat-card">
                <span class="stat-icon stat-icon-purple" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path></svg>
                </span>
                <p>Completed goals</p>
                <strong>{{ number_format($completedGoals) }}</strong>
                <span class="stat-caption">Goals reached</span>
            </article>

            <article class="dashboard-stat-card">
                <span class="stat-icon stat-icon-blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 19V5"></path><path d="M4 19h16"></path><path d="m7 15 4-4 3 2 5-6"></path></svg>
                </span>
                <p>Goal completion</p>
                <strong>{{ $goalCompletionPercentage }}%</strong>
                <span class="stat-caption">Average progress across goals</span>
            </article>
        </section>

        <div class="dashboard-panels">
            <section class="dashboard-panel achievements-panel" id="achievements" aria-labelledby="achievements-heading">
                <header class="panel-heading">
                    <div>
                        <p class="dashboard-eyebrow">MILESTONES</p>
                        <h2 id="achievements-heading">Recent achievements</h2>
                    </div>
                    <div class="achievement-panel-actions">
                        <span class="panel-count">{{ number_format($totalAchievements) }} total</span>
                        <a class="achievement-text-link" href="{{ route('achievements.index') }}">View all</a>
                    </div>
                </header>

                @if ($achievements->isEmpty())
                    <div class="dashboard-empty-state" role="status">
                        <span class="empty-state-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"></path></svg>
                        </span>
                        <h3>Your next milestone starts here</h3>
                        <p>No achievements have been recorded yet. When you add one, it’ll show up here.</p>
                        <a class="achievement-text-link" href="{{ route('achievements.create') }}">Add your first achievement</a>
                    </div>
                @else
                    <ul class="achievement-list">
                        @foreach ($achievements as $achievement)
                            <li class="achievement-item">
                                <span class="achievement-mark" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path></svg>
                                </span>
                                <div class="achievement-details">
                                    <h3>{{ $achievement->title }}</h3>
                                    <span class="achievement-category">{{ $achievement->category }}</span>
                                </div>
                                @if ($achievement->achieved_at)
                                    <time class="achievement-date" datetime="{{ $achievement->achieved_at->toDateString() }}">
                                        {{ $achievement->achieved_at->format('M j, Y') }}
                                    </time>
                                @else
                                    <span class="achievement-date">Date not set</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="dashboard-panel goals-panel" id="goals" aria-labelledby="goals-heading">
                <header class="panel-heading">
                    <div>
                        <p class="dashboard-eyebrow">KEEP MOVING</p>
                        <h2 id="goals-heading">Goals &amp; progress</h2>
                    </div>
                    <a class="achievement-text-link" href="{{ route('goals.index') }}">View all</a>
                </header>

                @if ($goals->isEmpty())
                    <div class="dashboard-empty-state goals-empty-state" id="progress" role="status">
                        <span class="empty-state-icon empty-state-icon-cyan" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 19V5"></path><path d="M4 19h16"></path><path d="m7 15 4-4 3 2 5-6"></path></svg>
                        </span>
                        <h3>Your goals will live here</h3>
                        <p>Create a goal to start tracking your progress.</p>
                        <a class="achievement-text-link" href="{{ route('goals.create') }}">Add your first goal</a>
                    </div>
                @else
                    <div class="dashboard-goal-list" id="progress">
                        @foreach ($goals as $goal)
                            <article class="dashboard-goal-item">
                                <div class="dashboard-goal-heading">
                                    <a href="{{ route('goals.show', $goal) }}">{{ $goal->title }}</a>
                                    <span class="goal-status-badge goal-status-{{ $goal->status }}">{{ ucfirst($goal->status) }}</span>
                                </div>
                                <div class="dashboard-goal-progress" role="progressbar" aria-label="Progress for {{ $goal->title }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $goal->progress }}">
                                    <span style="width: {{ $goal->progress }}%"></span>
                                </div>
                                <div class="dashboard-goal-meta">
                                    <span>{{ $goal->progress }}% complete</span>
                                    @if ($goal->deadline)
                                        <span>Due {{ $goal->deadline->format('M j') }}</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
