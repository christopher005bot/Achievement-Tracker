<aside class="dashboard-sidebar" aria-label="Dashboard sidebar">
    <a class="dashboard-brand" href="{{ route('dashboard') }}">
        <span class="dashboard-brand-mark" aria-hidden="true">✦</span>
        <span>Achieve<span class="dashboard-brand-highlight">Hub</span></span>
    </a>

    <nav class="dashboard-nav" aria-label="Primary navigation">
        <p class="sidebar-section-label">Workspace</p>

        <a @class(['sidebar-link', 'is-active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect></svg>
            <span>Overview</span>
        </a>

        <a @class(['sidebar-link', 'is-active' => request()->routeIs('achievements.*')]) href="{{ route('achievements.index') }}" @if (request()->routeIs('achievements.*')) aria-current="page" @endif>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"></path></svg>
            <span>My Achievements</span>
        </a>

        <a @class(['sidebar-link', 'is-active' => request()->routeIs('goals.*')]) href="{{ route('goals.index') }}" @if (request()->routeIs('goals.*')) aria-current="page" @endif>
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><circle cx="12" cy="12" r="5"></circle><circle cx="12" cy="12" r="1"></circle></svg>
            <span>My Goals</span>
        </a>

        <a class="sidebar-link" href="{{ route('dashboard') }}#progress">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 19V5"></path><path d="M4 19h16"></path><path d="m7 15 4-4 3 2 5-6"></path></svg>
            <span>Progress</span>
        </a>

        @if (app()->environment('local'))
            <a @class(['sidebar-link', 'is-active' => request()->routeIs('lab.sql-injection')]) href="{{ route('lab.sql-injection') }}" @if (request()->routeIs('lab.sql-injection')) aria-current="page" @endif>
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M8 9l-4 3 4 3"></path><path d="M16 9l4 3-4 3"></path><path d="M14 5l-4 14"></path></svg>
                <span>SQLi Lab</span>
            </a>
            <a @class(['sidebar-link', 'is-active' => request()->routeIs('lab.xss')]) href="{{ route('lab.xss') }}" @if (request()->routeIs('lab.xss')) aria-current="page" @endif>
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v2"></path><path d="M12 19v2"></path><path d="m4.2 4.2 1.4 1.4"></path><path d="m18.4 18.4 1.4 1.4"></path><path d="M3 12h2"></path><path d="M19 12h2"></path><path d="m4.2 19.8 1.4-1.4"></path><path d="m18.4 5.6 1.4-1.4"></path><circle cx="12" cy="12" r="5"></circle></svg>
                <span>XSS Lab</span>
            </a>
        @endif

        <a class="sidebar-link" href="{{ route('profile.edit') }}">
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"></circle><path d="M5 21a7 7 0 0 1 14 0"></path></svg>
            <span>Settings</span>
        </a>
    </nav>

    <div class="dashboard-sidebar-footer">
        <div class="sidebar-account">
            <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
            <span class="sidebar-account-details">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->email }}</span>
            </span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-logout" type="submit">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5"></path><path d="M15 12H3"></path><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path></svg>
                <span>Log out</span>
            </button>
        </form>
    </div>
</aside>
