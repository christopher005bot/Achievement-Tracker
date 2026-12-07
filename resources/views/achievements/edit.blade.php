<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">
                <a href="{{ route('achievements.index') }}">My Achievements</a>
                <span>/</span> Edit
            </p>
            <a class="dashboard-profile" href="{{ route('profile.edit') }}">
                <span class="dashboard-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <span class="dashboard-profile-name">{{ auth()->user()->name }}</span>
                <span class="visually-hidden">Open profile settings</span>
            </a>
        </header>

        <section class="achievement-page-heading" aria-labelledby="achievement-form-heading">
            <div>
                <p class="dashboard-eyebrow">KEEP YOUR STORY CURRENT</p>
                <h1 id="achievement-form-heading">Edit achievement</h1>
                <p>Update the details of this milestone.</p>
            </div>
        </section>

        <section class="achievement-form-card">
            @include('achievements._form', [
                'action' => route('achievements.update', $achievement),
                'method' => 'PUT',
                'submitLabel' => 'Save changes',
            ])
        </section>
    </div>
</x-app-layout>
