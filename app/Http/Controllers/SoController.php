<?php

namespace App\Http\Controllers;

use App\Models\So;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SoController extends Controller
{
    public function index(Request $request): Response
    {
        $sos = So::query()
            ->with('user')
            ->orderByDesc('entrydate')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Sos/Index', [
            'sos' => $sos,
            'nextSoNumber' => $this->generateNextSoNumber(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Sos/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'so_number' => ['nullable', 'string', 'regex:/^\d{4}-\d{5}$/', Rule::unique('sos', 'so_number')],
            'sodescriptions' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if ($value !== null && str_word_count($value) > 1000) {
                    $fail('The descriptions must not exceed 1000 words.');
                }
            }],
            'entrydate' => ['nullable', 'date'],
            'active' => ['nullable', 'string'],
        ]);

        if (! isset($validated['entrydate'])) {
            $validated['entrydate'] = now();
        }
        if (! isset($validated['active'])) {
            $validated['active'] = '1';
        }

        if (empty($validated['so_number'])) {
            $validated['so_number'] = $this->generateNextSoNumber();
        }

        $data = $validated;
        $data['user_id'] = $request->user()->id;

        So::create($data);

        return redirect()->route('sos.index')->with('success', 'Special order created.');
    }

    public function update(Request $request, So $so): RedirectResponse
    {
        $validated = $request->validate([
            'so_number' => ['required', 'string', 'regex:/^\d{4}-\d{5}$/', Rule::unique('sos', 'so_number')->ignore($so->id)],
            'sodescriptions' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if ($value !== null && str_word_count($value) > 1000) {
                    $fail('The descriptions must not exceed 1000 words.');
                }
            }],
            'entrydate' => ['nullable', 'date'],
            'active' => ['nullable', 'string'],
        ]);

        $so->fill($validated);
        $so->user_id = $request->user()->id;
        $so->save();

        return redirect()->route('sos.index')->with('success', 'Special order updated.');
    }

    protected function generateNextSoNumber(): string
    {
        $year = now()->year;
        $prefix = $year . '-';
        $last = So::query()
            ->where('so_number', 'like', $prefix . '%')
            ->orderByDesc('so_number')
            ->value('so_number');

        $nextSeq = 1;
        if ($last && preg_match('/^\\d{4}-(\\d{5})$/', $last, $m)) {
            $nextSeq = (int) $m[1] + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 5, '0', STR_PAD_LEFT);
    }
}
