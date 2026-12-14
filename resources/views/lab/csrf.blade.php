<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> CSRF Lab</p>
        </header>

        <section class="achievement-page-heading" aria-labelledby="csrf-heading">
            <div>
                <p class="dashboard-eyebrow">LOCAL SECURITY DEMONSTRATION</p>
                <h1 id="csrf-heading">Cross-Site Request Forgery Lab</h1>
                <p>Both forms submit to the same state-changing endpoint. Laravel's normal web middleware rejects the form without a valid CSRF token before the controller runs.</p>
            </div>
        </section>

        @if ($acceptedSubmission)
            <p role="status">
                The {{ $acceptedSubmission }} form was accepted. Only a value in this session was updated.
            </p>
        @endif

        <div class="achievement-card-grid">
            <section class="achievement-management-card" aria-labelledby="csrf-vulnerable-heading">
                <p class="dashboard-eyebrow">TOKEN OMITTED</p>
                <h2 id="csrf-vulnerable-heading">Unprotected form submission</h2>
                <p>This demonstration form intentionally omits <code>@@csrf</code>. The web middleware should reject its POST with HTTP 419.</p>
                <form id="csrf-vulnerable-form" method="POST" action="{{ route('lab.csrf.submit') }}">
                    <input type="hidden" name="source" value="vulnerable">
                    <button class="achievement-primary-button" type="submit">Submit without CSRF token</button>
                </form>
            </section>

            <section class="achievement-management-card" aria-labelledby="csrf-protected-heading">
                <p class="dashboard-eyebrow">TOKEN INCLUDED</p>
                <h2 id="csrf-protected-heading">Protected form submission</h2>
                <p>This form includes Laravel's session token and should be accepted by the same endpoint.</p>
                <form id="csrf-protected-form" method="POST" action="{{ route('lab.csrf.submit') }}">
                    @csrf
                    <input type="hidden" name="source" value="protected">
                    <button class="achievement-primary-button" type="submit">Submit with valid CSRF token</button>
                </form>
            </section>
        </div>

        <aside class="sql-lab-warning" aria-label="Lab safety warning">
            <strong>Local-only, session-only demonstration</strong>
            <p>The accepted request updates one session value and does not change user, achievement, or goal data. For browser use, run with <code>SESSION_DRIVER=file</code> so the lab session is not stored in SQLite.</p>
        </aside>
    </div>
</x-app-layout>
