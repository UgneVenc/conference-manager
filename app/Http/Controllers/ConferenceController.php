<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\View\View;
use App\Http\Requests\StoreConferenceRequest;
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

    public function store(StoreConferenceRequest $request): RedirectResponse
    {
        $conference = Conference::create($request->validated());

        return redirect()
            ->route('conferences.show', $conference)
            ->with('success', __('site.conference_created'));
    }
}