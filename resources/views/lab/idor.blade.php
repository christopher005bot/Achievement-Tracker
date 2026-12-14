<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> IDOR Lab</p>
        </header>

        <section class="achievement-page-heading" aria-labelledby="idor-heading">
            <div>
                <p class="dashboard-eyebrow">LOCAL SECURITY DEMONSTRATION</p>
                <h1 id="idor-heading">Insecure Direct Object Reference Lab</h1>
                <p>This comparison uses fixed synthetic identities and achievements only. Your authenticated account data and the achievement tables are not used by the demonstration.</p>
            </div>
        </section>

        <section class="achievement-management-card" aria-labelledby="idor-identities-heading">
            <h2 id="idor-identities-heading">Synthetic identities</h2>
            <p><strong>Authenticated lab identity:</strong> {{ $syntheticUserA['name'] }} ({{ $syntheticUserA['id'] }})</p>
            <p><strong>Other synthetic identity:</strong> {{ $syntheticUserB['name'] }} ({{ $syntheticUserB['id'] }})</p>
        </section>

        <form class="achievement-form-card" method="GET" action="{{ route('lab.idor') }}">
            <div class="achievement-field">
                <label for="idor-record-id">Synthetic achievement ID</label>
                <select class="achievement-input" id="idor-record-id" name="record_id">
                    <option value="101" @selected($recordId === 101)>101 — User A's synthetic achievement</option>
                    <option value="202" @selected($recordId === 202)>202 — User B's synthetic achievement</option>
                    <option value="999" @selected($recordId === 999)>999 — Unknown synthetic ID</option>
                </select>
                @error('record_id')
                    <p class="achievement-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="achievement-form-actions">
                <button class="achievement-primary-button" type="submit">Compare lookups</button>
            </div>
        </form>

        <div class="achievement-card-grid">
            <section class="achievement-management-card" id="idor-vulnerable-output" aria-labelledby="idor-vulnerable-heading">
                <p class="dashboard-eyebrow">INTENTIONALLY VULNERABLE</p>
                <h2 id="idor-vulnerable-heading">Lookup by ID only</h2>
                <p>The simulated vulnerable lookup uses the synthetic ID without checking its owner.</p>
                @if ($vulnerableRecord)
                    <p><strong>HTTP outcome:</strong> 200 OK</p>
                    <p><strong>Record owner:</strong> {{ $vulnerableRecord['owner_name'] }}</p>
                    <p><strong>Achievement:</strong> {{ $vulnerableRecord['title'] }}</p>
                @else
                    <p><strong>HTTP outcome:</strong> 404 Not Found</p>
                    <p>No synthetic record exists for ID {{ $recordId }}.</p>
                @endif
            </section>

            <section class="achievement-management-card" id="idor-secure-output" aria-labelledby="idor-secure-heading">
                <p class="dashboard-eyebrow">SECURE COMPARISON</p>
                <h2 id="idor-secure-heading">Lookup by ID and owner</h2>
                <p>The protected lookup only returns a record owned by the authenticated synthetic identity, User A.</p>
                @if ($secureRecord)
                    <p><strong>HTTP outcome:</strong> 200 OK</p>
                    <p><strong>Record owner:</strong> {{ $secureRecord['owner_name'] }}</p>
                    <p><strong>Achievement:</strong> {{ $secureRecord['title'] }}</p>
                @else
                    <p><strong>HTTP outcome:</strong> {{ $secureStatus }} Not Found</p>
                    <p>The requested record is unavailable to User A.</p>
                @endif
                <p>
                    <a href="{{ route('lab.idor.secure', ['recordId' => $recordId]) }}">
                        Request the protected endpoint (returns an actual 404 when inaccessible)
                    </a>
                </p>
            </section>
        </div>

        <aside class="sql-lab-warning" aria-label="Lab safety warning">
            <strong>Isolated demonstration</strong>
            <p>Only these fixed, in-memory synthetic records are used. The lab does not query or change real users, achievements, or goals.</p>
        </aside>
    </div>
</x-app-layout>
