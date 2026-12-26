<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\RepairDeviceType;
use App\Models\RepairJob;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RepairJobController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', 'All');

        $query = RepairJob::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('job_id', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%")
                    ->orWhere('brand_model', 'like', "%{$search}%");
            });
        }

        if ($status !== '' && $status !== 'All' && in_array($status, RepairJob::STATUSES, true)) {
            $query->where('status', $status);
        }

        $repairs = $query->latest('id')->paginate(10)->withQueryString();

        $kpis = [
            'activeJobs' => RepairJob::where('status', '!=', 'Completed')->count(),
            'pendingDiagnostics' => RepairJob::whereIn('status', ['Pending', 'Diagnosing'])->count(),
            'readyForPickup' => RepairJob::where('status', 'Ready')->count(),
            'completedRepairs' => RepairJob::where('status', 'Completed')->count(),
        ];

        $deviceTypes = RepairDeviceType::query()
            ->ordered()
            ->withCount('repairJobs')
            ->get();

        $activeDeviceTypes = $deviceTypes->where('is_active', true)->values();
        $activeDeviceTypeCount = $activeDeviceTypes->count();

        if ($request->wantsJson()) {
            return response()->json([
                'kpis' => $kpis,
                'repairs' => $repairs,
                'deviceTypes' => $deviceTypes,
            ]);
        }

        return view('owner.repairs.index', compact(
            'repairs',
            'kpis',
            'search',
            'status',
            'deviceTypes',
            'activeDeviceTypes',
            'activeDeviceTypeCount'
        ));
    }

    public function store(Request $request)
    {
        $allowedTypes = RepairDeviceType::query()
            ->where('is_active', true)
            ->pluck('name')
            ->push('Other')
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'device_type' => ['required', 'string', Rule::in($allowedTypes)],
            'custom_device_type' => ['nullable', 'string', 'max:120'],
            'brand_model' => ['required', 'string', 'max:255'],
            'power_rating' => ['nullable', 'string', 'max:100'],
            'fault_description' => ['required', 'string', 'max:2000'],
            'diagnostic_notes' => ['nullable', 'string', 'max:2000'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(RepairJob::STATUSES)],
            'show_on_website' => ['nullable', 'boolean'],
        ]);

        $isCompleted = $validated['status'] === 'Completed';
        $customType = $validated['device_type'] === 'Other' && filled($validated['custom_device_type'] ?? null)
            ? trim((string) $validated['custom_device_type'])
            : null;

        $job = RepairJob::create([
            'job_id' => RepairJob::generateNextJobId(),
            'client_name' => $validated['client_name'],
            'phone' => $validated['phone'],
            'device_type' => $validated['device_type'],
            'custom_device_type' => $customType,
            'brand_model' => $validated['brand_model'],
            'power_rating' => $validated['power_rating'] ?? null,
            'fault_description' => $validated['fault_description'],
            'diagnostic_notes' => $validated['diagnostic_notes'] ?? null,
            'estimated_cost' => $validated['estimated_cost'] ?? null,
            'status' => $validated['status'],
            'show_on_website' => $request->boolean('show_on_website'),
            'completed_at' => $isCompleted ? now() : null,
        ]);

        AuditLogger::log(
            'repair_created',
            'VFD Repairs',
            "Created repair ticket {$job->job_id} ({$job->brand_model}) for {$job->client_name}.",
            $request->user(),
            $request
        );

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Repair job created.', 'job' => $job], 201);
        }

        return back()->with('success', "Repair job {$job->job_id} created successfully.");
    }

    public function update(Request $request, $id)
    {
        $job = RepairJob::findOrFail($id);

        $allowedTypes = RepairDeviceType::query()
            ->pluck('name')
            ->push('Other')
            ->push($job->device_type)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'device_type' => ['required', 'string', Rule::in($allowedTypes)],
            'custom_device_type' => ['nullable', 'string', 'max:120'],
            'brand_model' => ['required', 'string', 'max:255'],
            'power_rating' => ['nullable', 'string', 'max:100'],
            'fault_description' => ['required', 'string', 'max:2000'],
            'diagnostic_notes' => ['nullable', 'string', 'max:2000'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(RepairJob::STATUSES)],
            'show_on_website' => ['nullable', 'boolean'],
        ]);

        $completedAt = $job->completed_at;
        if ($validated['status'] === 'Completed' && !$completedAt) {
            $completedAt = now();
        } elseif ($validated['status'] !== 'Completed') {
            $completedAt = null;
        }

        $customType = $validated['device_type'] === 'Other' && filled($validated['custom_device_type'] ?? null)
            ? trim((string) $validated['custom_device_type'])
            : null;

        $previousStatus = $job->status;
        $job->update([
            'client_name' => $validated['client_name'],
            'phone' => $validated['phone'],
            'device_type' => $validated['device_type'],
            'custom_device_type' => $customType,
            'brand_model' => $validated['brand_model'],
            'power_rating' => $validated['power_rating'] ?? null,
            'fault_description' => $validated['fault_description'],
            'diagnostic_notes' => $validated['diagnostic_notes'] ?? null,
            'estimated_cost' => $validated['estimated_cost'] ?? null,
            'status' => $validated['status'],
            'show_on_website' => $request->boolean('show_on_website'),
            'completed_at' => $completedAt,
        ]);

        $statusDetail = $previousStatus !== $job->status
            ? " ({$previousStatus} -> {$job->status})"
            : " ({$job->status})";

        AuditLogger::log(
            'repair_updated',
            'VFD Repairs',
            "Updated repair ticket {$job->job_id} ({$job->brand_model}){$statusDetail}.",
            $request->user(),
            $request
        );

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Repair job updated.', 'job' => $job]);
        }

        return back()->with('success', "Repair job {$job->job_id} updated successfully.");
    }

    public function receipt(string $id)
    {
        $job = RepairJob::findOrFail($id);
        $siteContact = SiteSetting::getCompanyContact();

        return view('owner.repairs.receipt', compact('job', 'siteContact'));
    }

    public function destroy(Request $request, $id)
    {
        $job = RepairJob::findOrFail($id);
        $jobCode = $job->job_id;
        $brandModel = $job->brand_model;
        $job->delete();

        AuditLogger::log(
            'repair_deleted',
            'VFD Repairs',
            "Deleted repair ticket {$jobCode} ({$brandModel}).",
            $request->user(),
            $request
        );

        if ($request->wantsJson()) {
            return response()->json(['message' => "Repair job {$jobCode} deleted."]);
        }

        return back()->with('success', "Repair job {$jobCode} deleted successfully.");
    }
}
