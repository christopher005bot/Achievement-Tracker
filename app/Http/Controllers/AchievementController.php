<?php

namespace App\Http\Controllers;

use App\Http\Requests\AchievementRequest;
use App\Models\Achievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $achievements = $user
            ->achievements()
            ->latest('achieved_at')
            ->latest('created_at')
            ->paginate(12);

        return view('achievements.index', compact('achievements'));
    }

    public function create(): View
    {
        return view('achievements.create', [
            'achievement' => new Achievement(),
        ]);
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $user->achievements()->create($request->validated());

        return redirect()
            ->route('achievements.index')
            ->with('status', 'Achievement created successfully.');
    }

    public function show(Request $request, int $achievement): View
    {
        return view('achievements.show', [
            'achievement' => $this->findOwnedAchievement($request, $achievement),
        ]);
    }

    public function edit(Request $request, int $achievement): View
    {
        return view('achievements.edit', [
            'achievement' => $this->findOwnedAchievement($request, $achievement),
        ]);
    }

    public function update(AchievementRequest $request, int $achievement): RedirectResponse
    {
        $ownedAchievement = $this->findOwnedAchievement($request, $achievement);
        $ownedAchievement->update($request->validated());

        return redirect()
            ->route('achievements.show', $ownedAchievement)
            ->with('status', 'Achievement updated successfully.');
    }

    public function destroy(Request $request, int $achievement): RedirectResponse
    {
        $this->findOwnedAchievement($request, $achievement)->delete();

        return redirect()
            ->route('achievements.index')
            ->with('status', 'Achievement deleted successfully.');
    }

    private function findOwnedAchievement(Request $request, int $achievement): Achievement
    {
        $user =$request->user();
        abort_if($user === null, 401);

        return $user
            ->achievements()
            ->findOrFail($achievement);
    }
}
