<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PollController extends Controller
{
    public function index(): View
    {
        $totalPolls = Poll::query()->count();
        $totalVotes = (int) PollOption::query()->sum('votes_count');

        return view('panel.polls.index', [
            'polls' => Poll::query()->with('options')->latest()->paginate(8),
            'kpis' => [
                'total' => $totalPolls,
                'active' => Poll::query()->where('is_active', true)->count(),
                'votes' => $totalVotes,
                'avg' => $totalPolls > 0 ? (int) round($totalVotes / $totalPolls) : 0,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'options' => ['required', 'string'],
        ]);

        Poll::query()->where('is_active', true)->update(['is_active' => false]);

        $poll = Poll::query()->create([
            'question' => $data['question'],
            'is_active' => true,
        ]);

        $lines = collect(explode("\n", $data['options']))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->take(6);

        foreach ($lines as $label) {
            $poll->options()->create(['label' => $label]);
        }

        return back()->with('success', 'Opinion Poll activated!');
    }

    public function update(Request $request, Poll $poll): RedirectResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'existing_options' => ['nullable', 'array'],
            'existing_options.*' => ['required', 'string', 'max:255'],
            'new_options' => ['nullable', 'array'],
            'new_options.*' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($poll, $data): void {
            $makeActive = (bool) ($data['is_active'] ?? false);

            if ($makeActive) {
                Poll::query()->whereKeyNot($poll->id)->where('is_active', true)->update(['is_active' => false]);
            }

            $poll->update([
                'question' => $data['question'],
                'is_active' => $makeActive,
            ]);

            $existing = $data['existing_options'] ?? [];
            $keptIds = array_map('intval', array_keys($existing));

            $poll->options()->whereNotIn('id', $keptIds)->delete();

            foreach ($existing as $optionId => $label) {
                $poll->options()->where('id', (int) $optionId)->update(['label' => trim($label)]);
            }

            foreach ($data['new_options'] ?? [] as $newLabel) {
                $trimmed = trim((string) $newLabel);
                if ($trimmed !== '') {
                    $poll->options()->create(['label' => $trimmed]);
                }
            }
        });

        return back()->with('success', 'Poll question and options updated.');
    }

    public function toggle(Poll $poll): RedirectResponse
    {
        if ($poll->is_active) {
            $poll->update(['is_active' => false]);

            return back()->with('success', 'Poll deactivated and hidden from homepage.');
        }

        Poll::query()->where('is_active', true)->update(['is_active' => false]);
        $poll->update(['is_active' => true]);

        return back()->with('success', 'Poll activated on homepage.');
    }

    public function destroy(Poll $poll): RedirectResponse
    {
        $poll->delete();

        return back()->with('success', 'Poll deleted.');
    }
}
