<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class XssLabController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless(app()->environment('local'), 404);

        $localAddresses = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
        abort_unless(in_array($request->ip(), $localAddresses, true), 404);

        $defaultConnection = config('database.default');
        abort_unless(config("database.connections.{$defaultConnection}.driver") === 'sqlite', 404);

        $payload = $request->validate([
            'payload' => ['nullable', 'string', 'max:500'],
        ])['payload'] ?? '';

        return view('lab.xss', compact('payload'));
    }
}
