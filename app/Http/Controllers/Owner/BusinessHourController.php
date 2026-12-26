<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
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

        $siteContact = SiteSetting::getCompanyContact();

        return view('owner.business-hours.index', compact('hours', 'businessHoursNote', 'siteContact'));
    }

    public function updateContact(Request $request)
    {
        $validated = $request->validate([
            'company_phone' => ['required', 'string', 'max:50'],
            'company_whatsapp' => ['required', 'string', 'max:30'],
            'company_email' => ['required', 'email', 'max:150'],
            'company_address' => ['required', 'string', 'max:255'],
            'company_facebook_url' => ['nullable', 'url', 'max:255'],
            'company_facebook_label' => ['nullable', 'string', 'max:120'],
            'company_map_query' => ['nullable', 'string', 'max:120'],
            'notification_email' => ['nullable', 'email', 'max:150'],
        ]);

        // Sanitize WhatsApp digits only so wa.me links always resolve cleanly
        $whatsappDigits = preg_replace('/[^0-9]/', '', $validated['company_whatsapp']) ?: '94703850140';

        SiteSetting::setValue('company_phone', trim($validated['company_phone']));
        SiteSetting::setValue('company_whatsapp', $whatsappDigits);
        SiteSetting::setValue('company_email', trim($validated['company_email']));
        SiteSetting::setValue('company_address', trim($validated['company_address']));
        SiteSetting::setValue('company_facebook_url', trim((string) ($validated['company_facebook_url'] ?? '')));
        SiteSetting::setValue('company_facebook_label', trim((string) ($validated['company_facebook_label'] ?? 'BT Automation')));
        SiteSetting::setValue('company_map_query', trim((string) ($validated['company_map_query'] ?? '6.7263865,80.0680823')));
        SiteSetting::setValue('notification_email', trim((string) ($validated['notification_email'] ?? '')));

        AuditLogger::log(
            'company_settings_updated',
            'Settings',
            'Updated public company contact, WhatsApp, map, and notification email settings.',
            $request->user(),
            $request
        );

        return redirect()->route('owner.business-hours.index')->with('success', 'Company contact and WhatsApp settings updated successfully.');
    }

    public function updateNote(Request $request)
    {
        $validated = $request->validate([
            'business_hours_note' => ['required', 'string', 'max:500'],
        ]);

        SiteSetting::setValue('business_hours_note', trim($validated['business_hours_note']));

        AuditLogger::log(
            'business_hours_updated',
            'Business Hours',
            'Updated business hours footer notice.',
            $request->user(),
            $request
        );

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

        $hour = BusinessHour::create([
            'label' => trim($validated['label']),
            'hours_text' => trim($validated['hours_text']),
            'status_style' => $validated['status_style'],
            'sort_order' => $sortOrder,
        ]);

        AuditLogger::log(
            'business_hours_updated',
            'Business Hours',
            "Added business hour entry '{$hour->label}' ({$hour->hours_text}).",
            $request->user(),
            $request
        );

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

        AuditLogger::log(
            'business_hours_updated',
            'Business Hours',
            "Updated business hour entry '{$hour->label}' ({$hour->hours_text}).",
            $request->user(),
            $request
        );

        return redirect()->route('owner.business-hours.index')->with('success', 'Business hour entry updated.');
    }

    public function destroy($id)
    {
        $hour = BusinessHour::findOrFail($id);
        $label = $hour->label;
        $hour->delete();

        AuditLogger::log(
            'business_hours_updated',
            'Business Hours',
            "Deleted business hour entry '{$label}'.",
            request()->user(),
            request()
        );

        return redirect()->route('owner.business-hours.index')->with('success', 'Business hour entry deleted.');
    }
}
