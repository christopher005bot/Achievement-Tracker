<x-app-layout>
    <div class="dashboard-content goal-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb"><a href="{{ route('goals.index') }}">My Goals</a> <span>/</span> Add</p>
            <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <span class="dashboard-profile-name">{{ auth()->user()->name }}</span>
                <span class="visually-hidden">Open profile settings</span>
            </a>
        </header>

        <section class="achievement-page-heading" aria-labelledby="goal-form-heading">
            <div>
                <p class="dashboard-eyebrow">MAKE A PLAN</p>
                <h1 id="goal-form-heading">Create a goal</h1>
                <p>Define what you’re working toward and start tracking your progress.</p>
            </div>
        </section>

        <section class="achievement-form-card">
            @include('goals._form', [
                'action' => route('goals.store'),
                'method' => 'POST',
                'submitLabel' => 'Create goal',
            ])
        </section>
    </div>
</x-app-layout>
