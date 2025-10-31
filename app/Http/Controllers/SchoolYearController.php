<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchoolYearController extends Controller
{
    public function index(Request $request): Response
    {
        $schoolyears = SchoolYear::query()
            ->with('user')
            ->orderByDesc('entrydate')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('SchoolYears/Index', [
            'schoolyears' => $schoolyears,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('SchoolYears/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'schoolyear' => ['required', 'string', 'max:255'],
            'descriptions' => ['nullable', 'string', 'max:255'],
            'entrydate' => ['nullable', 'date'],
            'active' => ['nullable', 'string'],
        ]);

        if (! isset($validated['entrydate'])) {
            $validated['entrydate'] = now();
        }
        if (! isset($validated['active'])) {
            $validated['active'] = '1';
        }

        $data = $validated;
        $data['user_id'] = $request->user()->id;

        SchoolYear::create($data);

        return redirect()->route('schoolyears.index')->with('success', 'School year created.');
    }

    public function update(Request $request, SchoolYear $schoolyear): RedirectResponse
    {
        $validated = $request->validate([
            'schoolyear' => ['required', 'string', 'max:255'],
            'descriptions' => ['nullable', 'string', 'max:255'],
            'entrydate' => ['nullable', 'date'],
            'active' => ['nullable', 'string'],
        ]);

        $schoolyear->fill($validated);
        $schoolyear->user_id = $request->user()->id;
        $schoolyear->save();

        return redirect()->route('schoolyears.index')->with('success', 'School year updated.');
    }
}
