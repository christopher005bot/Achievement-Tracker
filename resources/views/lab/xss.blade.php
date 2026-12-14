<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> XSS Lab</p>
        </header>

        <section class="achievement-page-heading" aria-labelledby="xss-heading">
            <div>
                <p class="dashboard-eyebrow">LOCAL SECURITY DEMONSTRATION</p>
                <h1 id="xss-heading">Stored XSS Rendering Simulation</h1>
                <p>Compare raw HTML rendering with Blade's escaped output. Input is rendered for this request only and is never saved.</p>
            </div>
        </section>

        <form class="achievement-form-card" method="GET" action="{{ route('lab.xss') }}">
            <div class="achievement-field">
                <label for="xss-payload">Demonstration input</label>
                <textarea
                    class="achievement-input achievement-textarea"
                    id="xss-payload"
                    name="payload"
                    rows="3"
                    maxlength="500"
                    aria-describedby="xss-payload-help"
                >{{ $payload }}</textarea>
                <p class="goal-form-help" id="xss-payload-help">Harmless proof payload: &lt;script&gt;alert("XSS lab proof")&lt;/script&gt;</p>
                @error('payload')
                    <p class="achievement-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="achievement-form-actions">
                <button class="achievement-primary-button" type="submit">Render comparison</button>
            </div>
        </form>

        <div class="achievement-card-grid">
            <section class="achievement-management-card" aria-labelledby="xss-vulnerable-heading">
                <p class="dashboard-eyebrow">INTENTIONALLY VULNERABLE</p>
                <h2 id="xss-vulnerable-heading">Raw HTML output</h2>
                <p>This panel inserts the submitted value as HTML. Use only harmless lab input.</p>
                <div id="xss-vulnerable-output">
                    @if ($payload === '')
                        <p>Submit text or the harmless alert example to see the raw output.</p>
                    @else
                        {!! $payload !!}
                    @endif
                </div>
            </section>

            <section class="achievement-management-card" aria-labelledby="xss-secure-heading">
                <p class="dashboard-eyebrow">PROTECTED</p>
                <h2 id="xss-secure-heading">Escaped Blade output</h2>
                <p>This panel treats the same submitted value as text.</p>
                <div id="xss-secure-output">{{ $payload }}</div>
            </section>
        </div>

        <aside class="sql-lab-warning" aria-label="Lab safety warning">
            <strong>Local-only lab</strong>
            <p>Use a local test account and synthetic text. The lab does not save input or access browser data. Only the harmless alert example is intended as proof.</p>
        </aside>
    </div>
</x-app-layout>
