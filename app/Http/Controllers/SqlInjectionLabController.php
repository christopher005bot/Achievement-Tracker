<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use PDOException;

class SqlInjectionLabController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless(app()->environment('local'), 404);

        $localAddresses = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
        abort_unless(in_array($request->ip(), $localAddresses, true), 404);
        abort_unless(DB::connection()->getDriverName() === 'sqlite', 404);

        $search = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
        ])['q'] ?? '';

        $vulnerableSql = '';
        $vulnerableResults = collect();
        $vulnerableError = null;

        if ($search !== '') {
            $userId = (int) $request->user()->id;

            // UNSAFE LAB ONLY: raw concatenation inserts untrusted input into executable SQL.
            // A quote or SQL operator can change the WHERE clause. Never copy this into production.
            $vulnerableSql = "SELECT id, title, category, description, achieved_at
                FROM achievements
                WHERE user_id = {$userId}
                  AND id IN (
                      SELECT id FROM achievements
                      WHERE title LIKE '%{$search}%'
                  )
                LIMIT 20";

            try {
                $vulnerableResults = collect(DB::select($vulnerableSql));
            } catch (PDOException $exception) {
                Log::warning('SQL injection lab query failed.', [
                    'implementation' => 'vulnerable',
                    'exception_type' => $exception::class,
                ]);
                $vulnerableError = 'The vulnerable query could not be completed. Try a different harmless search.';
            }
        }

        $secureResults = collect();
        $secureError = null;

        if ($search !== '') {
            try {
                $secureResults = $request->user()
                    ->achievements()
                    ->where('title', 'like', '%'.$search.'%')
                    ->limit(20)
                    ->get();
            } catch (PDOException $exception) {
                Log::warning('SQL injection lab query failed.', [
                    'implementation' => 'secure',
                    'exception_type' => $exception::class,
                ]);
                $secureError = 'The protected query could not be completed. Please try again later.';
            }
        }

        return view('lab.sql-injection', [
            'search' => $search,
            'vulnerableSql' => $vulnerableSql,
            'vulnerableResults' => $vulnerableResults,
            'vulnerableError' => $vulnerableError,
            'secureResults' => $secureResults,
            'secureError' => $secureError,
        ]);
    }
}
