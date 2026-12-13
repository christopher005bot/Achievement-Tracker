<?php

namespace App\Http\Controllers;

use App\Http\Requests\GoalRequest;
use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'filter' => ['sometimes', 'in:all,active,completed,overdue'],
        ]);
        $filter = $validated['filter'] ?? 'all';
        $goalsQuery = $request->user()->goals();

        if ($filter === Goal::STATUS_ACTIVE || $filter === Goal::STATUS_COMPLETED) {
            $goalsQuery->where('status', $filter);
        } elseif ($filter === 'overdue') {
            $goalsQuery
                ->where('status', Goal::STATUS_ACTIVE)
                ->whereDate('deadline', '<', today());
        }

        $goals = $goalsQuery
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('goals.index', compact('goals', 'filter'));
    }

    public function create(): View
    {
        return view('goals.create', [
            'goal' => new Goal(),
        ]);
    }

    public function store(GoalRequest $request): RedirectResponse
    {
        $goal = $request->user()->goals()->create($request->validated());

        return redirect()
            ->route('goals.show', $goal)
            ->with('status', 'Goal created successfully.');
    }

    public function show(Request $request, int $goal): View
    {
        return view('goals.show', [
            'goal' => $this->findOwnedGoal($request, $goal),
        ]);
    }

    public function edit(Request $request, int $goal): View
    {
        return view('goals.edit', [
            'goal' => $this->findOwnedGoal($request, $goal),
        ]);
    }

    public function update(GoalRequest $request, int $goal): RedirectResponse
    {
        $ownedGoal = $this->findOwnedGoal($request, $goal);
        $ownedGoal->update($request->validated());

        return redirect()
            ->route('goals.show', $ownedGoal)
            ->with('status', 'Goal updated successfully.');
    }

    public function destroy(Request $request, int $goal): RedirectResponse
    {
        $this->findOwnedGoal($request, $goal)->delete();

        return redirect()
            ->route('goals.index')
            ->with('status', 'Goal deleted successfully.');
    }

    private function findOwnedGoal(Request $request, int $goal): Goal
    {
        return $request->user()
            ->goals()
            ->findOrFail($goal);
    }
}
