<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CsrfLabController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureLabAccess($request);

        return view('lab.csrf', [
            'acceptedSubmission' => $request->session()->get('csrf_lab.accepted_submission'),
        ]);
    }

    public function submit(Request $request): RedirectResponse
    {
        $this->ensureLabAccess($request);

        $validated = $request->validate([
            'source' => ['required', 'in:vulnerable,protected'],
        ]);

        $request->session()->put('csrf_lab.accepted_submission', $validated['source']);

        return redirect()->route('lab.csrf');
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
