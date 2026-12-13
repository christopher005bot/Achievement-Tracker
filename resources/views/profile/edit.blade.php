<x-app-layout>
    <div class="dashboard-content">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">
                Workspace <span>/</span> Settings
            </p>
        </header>

        <section class="dashbaord-welcome" aria-labelledby="settings-heading">
            <div>
                <p class="dashboard-eyebrow">YOUR ACCOUNT</p>
                <h1 id="settings-heading">Settings</h1>
                <p class="dashboard-subtitle">
                    Manage your personal information, password and account security.
                </p>
            </div>
        </section>

        <div class="space-y-6">
            <section class="dashboard-panel">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="dashboard-panel">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section class="dashboard-panel">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
