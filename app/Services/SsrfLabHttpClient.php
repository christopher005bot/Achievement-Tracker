<?php

namespace App\Services;

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;

class SsrfLabHttpClient
{
    public const APPROVED_MOCK_URL = 'https://approved-ssrf-mock.test:8443/synthetic/status';

    public const UNAPPROVED_MOCK_URL = 'https://unapproved-ssrf-mock.test:8443/synthetic/status';

    public const REDIRECT_TEST_MOCK_URL = 'https://redirect-ssrf-mock.test:8443/synthetic/redirect';

    private const SYNTHETIC_RESPONSES = [
        self::APPROVED_MOCK_URL => [
            'status' => 200,
            'headers' => ['Content-Type' => 'application/json'],
            'body' => '{"source":"approved-mock","message":"Synthetic approved response"}',
        ],
        self::UNAPPROVED_MOCK_URL => [
            'status' => 200,
            'headers' => ['Content-Type' => 'application/json'],
            'body' => '{"source":"unapproved-mock","message":"Synthetic unapproved response"}',
        ],
        self::REDIRECT_TEST_MOCK_URL => [
            'status' => 302,
            'headers' => ['Location' => self::UNAPPROVED_MOCK_URL],
            'body' => 'Synthetic redirect response; redirect following is disabled.',
        ],
    ];

    /**
     * Requests only known mock URLs. Unmatched URLs are blocked by the fake factory.
     *
     * @return array{destination: string, status: int, body: array|string|null, request_urls: list<string>}
     */
    public function fetch(string $destination): array
    {
        $factory = new Factory;
        $factory->preventStrayRequests();
        $factory->fake(function (Request $request) {
            $syntheticResponse = self::SYNTHETIC_RESPONSES[$request->url()] ?? null;

            if ($syntheticResponse === null) {
                return null;
            }

            return Factory::response(
                $syntheticResponse['body'],
                $syntheticResponse['status'],
                $syntheticResponse['headers']
            );
        });

        $response = $factory->createPendingRequest()
            ->withoutRedirecting()
            ->timeout(2)
            ->connectTimeout(1)
            ->get($destination);

        $requestUrls = $factory->recorded()
            ->map(static fn (array $pair): string => $pair[0]->url())
            ->values()
            ->all();

        return [
            'destination' => $destination,
            'status' => $response->status(),
            'body' => $response->json() ?? $response->body(),
            'request_urls' => $requestUrls,
        ];
    }
}
