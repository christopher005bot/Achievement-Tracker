<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IdorLabController extends Controller
{
    private const SYNTHETIC_USER_A = [
        'id' => 'user-a',
        'name' => 'User A',
    ];

    private const SYNTHETIC_RECORDS = [
        101 => [
            'id' => 101,
            'owner_id' => 'user-a',
            'owner_name' => 'User A',
            'title' => 'Synthetic User A achievement',
        ],
        202 => [
            'id' => 202,
            'owner_id' => 'user-b',
            'owner_name' => 'User B',
            'title' => 'Synthetic User B achievement',
        ],
    ];

    public function index(Request $request): View
    {
        $this->ensureLabAccess($request);

        $validated = $request->validate([
            'record_id' => ['nullable', 'integer', 'min:1', 'max:999999'],
        ]);
        $recordId = (int) ($validated['record_id'] ?? 202);

        $vulnerableRecord = self::SYNTHETIC_RECORDS[$recordId] ?? null;
        $secureRecord = $vulnerableRecord !== null
            && $vulnerableRecord['owner_id'] === self::SYNTHETIC_USER_A['id']
                ? $vulnerableRecord
                : null;

        return view('lab.idor', [
            'recordId' => $recordId,
            'syntheticUserA' => self::SYNTHETIC_USER_A,
            'syntheticUserB' => ['id' => 'user-b', 'name' => 'User B'],
            'vulnerableRecord' => $vulnerableRecord,
            'secureRecord' => $secureRecord,
            'secureStatus' => $secureRecord === null ? 404 : 200,
        ]);
    }

    public function secure(Request $request, int $recordId): JsonResponse
    {
        $this->ensureLabAccess($request);

        $record = self::SYNTHETIC_RECORDS[$recordId] ?? null;
        abort_unless(
            $record !== null && $record['owner_id'] === self::SYNTHETIC_USER_A['id'],
            404
        );

        return response()->json(['record' => $record]);
    }

    private function ensureLabAccess(Request $request): void
    {
        abort_unless(app()->environment('local'), 404);

        $localAddresses = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
        abort_unless(in_array($request->ip(), $localAddresses, true), 404);

        $connectionName = config('database.default');
        abort_unless(
            config("database.connections.{$connectionName}.driver") === 'sqlite',
            404
        );
    }
}
