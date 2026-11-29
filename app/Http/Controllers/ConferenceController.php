<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\View\View;
use App\Http\Requests\SaveConferenceRequest;
use Illuminate\Http\RedirectResponse;

class ConferenceController extends Controller
{
    public function index(): View
    {
        $conferences = Conference::query()
            ->orderBy('conference_date')
            ->get();

        return view('conferences.index', ['conferences' => $conferences]);
    }

    public function show(Conference $conference): View
    {
        return view('conferences.show', ['conference' => $conference]);
    }

    public function create(): View
    {
        return view('conferences.create');
    }

    public function store(SaveConferenceRequest $request): RedirectResponse
    {
        $conference = Conference::create($request->validated());

        return redirect()
            ->route('conferences.show', $conference)
            ->with('success', __('site.conference_created'));
    }

    public function edit(Conference $conference): View
    {
        return view('conferences.edit', ['conference' => $conference]);
    }

    public function update(
        SaveConferenceRequest $request,
        Conference $conference,
    ): RedirectResponse {
        $conference->update($request->validated());

        return redirect()
            ->route('conferences.show', $conference)
            ->with('success', __('site.conference_updated'));
    }

    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return redirect()
            ->route('conferences.index')
            ->with('success', __('site.conference_deleted'));
    }
}