<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusinessHourController extends Controller
{
    public function index()
    {
        $hours = BusinessHour::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $businessHoursNote = SiteSetting::getValue(
            'business_hours_note',
            'We are open daily for component inquiries, consultation, and engineering support.'
        );

        return view('owner.business-hours.index', compact('hours', 'businessHoursNote'));
    }

    public function updateNote(Request $request)
    {
        $validated = $request->validate([
            'business_hours_note' => ['required', 'string', 'max:500'],
        ]);

        SiteSetting::setValue('business_hours_note', trim($validated['business_hours_note']));

        return redirect()->route('owner.business-hours.index')->with('success', 'Business hours description updated.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'hours_text' => ['required', 'string', 'max:100'],
            'status_style' => ['required', Rule::in(array_keys(BusinessHour::STATUS_STYLES))],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $sortOrder = $validated['sort_order'] ?? ((int) BusinessHour::max('sort_order') + 1);

        BusinessHour::create([
            'label' => trim($validated['label']),
            'hours_text' => trim($validated['hours_text']),
            'status_style' => $validated['status_style'],
            'sort_order' => $sortOrder,
        ]);

        return redirect()->route('owner.business-hours.index')->with('success', 'Business hour entry added.');
    }

    public function update(Request $request, $id)
    {
        $hour = BusinessHour::findOrFail($id);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'hours_text' => ['required', 'string', 'max:100'],
            'status_style' => ['required', Rule::in(array_keys(BusinessHour::STATUS_STYLES))],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $hour->update([
            'label' => trim($validated['label']),
            'hours_text' => trim($validated['hours_text']),
            'status_style' => $validated['status_style'],
            'sort_order' => $validated['sort_order'] ?? $hour->sort_order,
        ]);

        return redirect()->route('owner.business-hours.index')->with('success', 'Business hour entry updated.');
    }

    public function destroy($id)
    {
        $hour = BusinessHour::findOrFail($id);
        $hour->delete();

        return redirect()->route('owner.business-hours.index')->with('success', 'Business hour entry deleted.');
    }
}
