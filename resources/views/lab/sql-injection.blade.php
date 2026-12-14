<x-app-layout>
    <div class="dashboard-content sql-lab-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> SQL Injection Lab</p>
        </header>

        <section class="sql-lab-heading">
            <p class="dashboard-eyebrow">LOCAL SECURITY DEMONSTRATION</p>
            <h1>Achievement Title Search Lab</h1>
            <p>This route is restricted to <strong>local</strong> environments and loopback addresses. Use only test achievements and harmless inputs.</p>
        </section>

        <form class="sql-lab-search" method="GET" action="{{ route('lab.sql-injection') }}">
            <label for="achievement-search">Search achievement titles</label>
            <div class="sql-lab-search-row">
                <input
                    id="achievement-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    maxlength="200"
                    placeholder="Try Cybersecurity or a lab payload"
                >
                <button type="submit">Search</button>
            </div>
        </form>

        <div class="sql-lab-grid">
            <section class="sql-lab-panel sql-lab-vulnerable" aria-labelledby="vulnerable-heading">
                <div class="sql-lab-panel-heading">
                    <span class="sql-lab-badge is-danger">UNSAFE DEMONSTRATION</span>
                    <h2 id="vulnerable-heading">Raw SQL concatenation</h2>
                </div>
                <p>This implementation builds a SQL string by inserting your input directly into the query. It is intentionally unsafe and must never be copied into production code.</p>

                @if ($vulnerableSql)
                    <pre class="sql-lab-code">{{ $vulnerableSql }}</pre>
                @endif

                @if ($vulnerableError)
                    <p class="sql-lab-empty" role="alert">{{ $vulnerableError }}</p>
                @else
                    @include('lab.partials.result-list', [
                        'results' => $vulnerableResults,
                        'emptyText' => $search !== '' ? 'No titles matched.' : 'Enter a search term.',
                    ])
                @endif

            </section>

            <section class="sql-lab-panel sql-lab-secure" aria-labelledby="secure-heading">
                <div class="sql-lab-panel-heading">
                    <span class="sql-lab-badge is-safe">SECURE COMPARISON</span>
                    <h2 id="secure-heading">Parameterized Eloquent query</h2>
                </div>
                <p>This implementation uses the authenticated user's relationship and Eloquent parameter binding. SQL syntax characters are treated as title text.</p>

                @if ($secureError)
                    <p class="sql-lab-empty" role="alert">{{ $secureError }}</p>
                @else
                    @include('lab.partials.result-list', [
                        'results' => $secureResults,
                        'emptyText' => $search !== '' ? 'No titles matched; the input was treated as data.' : 'Enter a search term.',
                    ])
                @endif

            </section>
        </div>

        <aside class="sql-lab-warning" aria-label="Lab safety warning">
            <strong>Safe-use boundary</strong>
            <p>Use a local test account and synthetic achievement titles only. Do not use this endpoint on a public server or with real personal data. It performs only <code>SELECT</code> statements and never deletes or changes records.</p>
        </aside>
    </div>
</x-app-layout>
