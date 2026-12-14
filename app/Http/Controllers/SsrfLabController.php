<?php

namespace App\Http\Controllers;

use App\Services\SsrfLabHttpClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SsrfLabController extends Controller
{
    private const APPROVED_DESTINATION = [
        'scheme' => 'https',
        'host' => 'approved-ssrf-mock.test',
        'port' => 8443,
        'path' => '/synthetic/status',
    ];

    public function index(Request $request): View
    {
        $this->ensureLabAccess($request);

        return view('lab.ssrf', [
            'destination' => 'unapproved',
            'destinationUrl' => null,
            'vulnerableResult' => null,
            'secureResult' => null,
            'secureRequestUrls' => [],
            'secureMessage' => null,
        ]);
    }

    public function compare(Request $request, SsrfLabHttpClient $httpClient): View
    {
        $this->ensureLabAccess($request);

        $validated = $request->validate([
            'destination' => ['required', 'in:approved,unapproved'],
        ]);

        $destination = $validated['destination'] === 'approved'
            ? SsrfLabHttpClient::APPROVED_MOCK_URL
            : SsrfLabHttpClient::UNAPPROVED_MOCK_URL;

        $vulnerableResult = $httpClient->fetch($destination);
        $secureResult = null;
        $secureRequestUrls = [];

        if ($this->isApprovedDestination($destination)) {
            $secureResult = $httpClient->fetch($destination);
            $secureRequestUrls = $secureResult['request_urls'];
            $secureMessage = 'Approved by the destination allowlist; the synthetic request was made.';
        } else {
            $secureMessage = 'Rejected by the destination allowlist before making a request.';
        }

        return view('lab.ssrf', [
            'destination' => $validated['destination'],
            'destinationUrl' => $destination,
            'vulnerableResult' => $vulnerableResult,
            'secureResult' => $secureResult,
            'secureRequestUrls' => $secureRequestUrls,
            'secureMessage' => $secureMessage,
        ]);
    }

    private function isApprovedDestination(string $destination): bool
    {
        $parts = parse_url($destination);

        return is_array($parts)
            && ($parts['scheme'] ?? null) === self::APPROVED_DESTINATION['scheme']
            && ($parts['host'] ?? null) === self::APPROVED_DESTINATION['host']
            && ($parts['port'] ?? null) === self::APPROVED_DESTINATION['port']
            && ($parts['path'] ?? null) === self::APPROVED_DESTINATION['path']
            && ! isset($parts['user'])
            && ! isset($parts['pass'])
            && ! isset($parts['query'])
            && ! isset($parts['fragment']);
    }

    private function ensureLabAccess(Request $request): void
    {
        abort_unless(app()->environment('local'), 404);

        $localAddresses = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
        abort_unless(in_array($request->ip(), $localAddresses, true), 404);

        $connectionName = config('database.default');
        abort_unless(
            is_string($connectionName)
                && config("database.connections.{$connectionName}.driver") === 'sqlite',
            404
        );
    }
}
