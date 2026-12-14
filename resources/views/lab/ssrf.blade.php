<x-app-layout>
    <div class="dashboard-content achievement-page">
        <header class="dashboard-topbar">
            <p class="dashboard-breadcrumb">Workspace <span>/</span> SSRF Lab</p>
        </header>

        <section class="achievement-page-heading" aria-labelledby="ssrf-heading">
            <div>
                <p class="dashboard-eyebrow">LOCAL SECURITY DEMONSTRATION</p>
                <h1 id="ssrf-heading">Server-Side Request Forgery Simulation</h1>
                <p>Choose between fixed synthetic destinations. The vulnerable side sends the selected destination without an allowlist check; the secure side validates it before requesting.</p>
            </div>
        </section>

        <form class="achievement-form-card" method="POST" action="{{ route('lab.ssrf.compare') }}">
            @csrf
            <div class="achievement-field">
                <label for="ssrf-destination">Controlled mock destination</label>
                <select class="achievement-input" id="ssrf-destination" name="destination" required>
                    <option value="approved" @selected($destination === 'approved')>
                        Approved mock — {{ \App\Services\SsrfLabHttpClient::APPROVED_MOCK_URL }}
                    </option>
                    <option value="unapproved" @selected($destination === 'unapproved')>
                        Unapproved mock — {{ \App\Services\SsrfLabHttpClient::UNAPPROVED_MOCK_URL }}
                    </option>
                </select>
                @error('destination')
                    <p class="achievement-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="achievement-form-actions">
                <button class="achievement-primary-button" type="submit">Compare destination handling</button>
            </div>
        </form>

        @if ($destinationUrl)
            <div class="achievement-card-grid">
                <section class="achievement-management-card" aria-labelledby="ssrf-vulnerable-heading">
                    <p class="dashboard-eyebrow">VULNERABLE SIMULATION</p>
                    <h2 id="ssrf-vulnerable-heading">Request without destination allowlisting</h2>
                    <p>The destination is selected from the fixed mock set, but this path does not check whether it is approved.</p>
                    <p><strong>Mock destination:</strong> {{ $vulnerableResult['destination'] }}</p>
                    <p><strong>Recorded fake-client requests:</strong> {{ count($vulnerableResult['request_urls']) }}</p>
                    <p><strong>Synthetic HTTP status:</strong> {{ $vulnerableResult['status'] }}</p>
                    <p><strong>Synthetic response:</strong></p>
                    <pre>{{ is_array($vulnerableResult['body']) ? json_encode($vulnerableResult['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $vulnerableResult['body'] }}</pre>
                </section>

                <section class="achievement-management-card" aria-labelledby="ssrf-secure-heading">
                    <p class="dashboard-eyebrow">SECURE COMPARISON</p>
                    <h2 id="ssrf-secure-heading">Exact destination allowlist</h2>
                    <p>The secure path checks the scheme, hostname, port, and path before requesting the destination.</p>
                    <p><strong>Mock destination:</strong> {{ $destinationUrl }}</p>
                    <p><strong>Decision:</strong> {{ $secureMessage }}</p>
                    <p><strong>Secure-path requests recorded:</strong> {{ count($secureRequestUrls) }}</p>
                    @if ($secureResult)
                        <p><strong>Synthetic HTTP status:</strong> {{ $secureResult['status'] }}</p>
                        <p><strong>Synthetic response:</strong></p>
                        <pre>{{ is_array($secureResult['body']) ? json_encode($secureResult['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $secureResult['body'] }}</pre>
                    @endif
                </section>
            </div>
        @else
            <p>Select a controlled destination and submit to view both handling paths.</p>
        @endif

        <aside class="sql-lab-warning" aria-label="SSRF lab safety warning">
            <strong>Mock-only, local lab</strong>
            <p>Only fixed <code>.test</code> destinations are available. A per-request fake HTTP client returns synthetic responses, blocks unmatched requests, and does not open network connections. Redirects are disabled.</p>
        </aside>
    </div>
</x-app-layout>
