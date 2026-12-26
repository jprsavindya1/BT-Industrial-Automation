<?php

namespace App\Http\Controllers;

use App\Models\RepairDeviceType;
use App\Models\RepairJob;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class RepairController extends Controller
{
    public function index()
    {
        $baseQuery = RepairJob::query()
            ->where('status', 'Completed')
            ->where('show_on_website', true)
            ->orderByDesc('completed_at')
            ->orderByDesc('id');

        $completedTotalCount = (clone $baseQuery)->count();
        $completedRepairs = $baseQuery->limit(20)->get();
        $initialCompletedItems = $completedRepairs->map(fn (RepairJob $job) => $this->formatCompletedRepair($job))->values();

        $deviceTypes = RepairDeviceType::query()
            ->where('is_active', true)
            ->ordered()
            ->get();

        $deviceTypeCount = $deviceTypes->count();

        return view('vfd-repair', compact(
            'completedRepairs',
            'completedTotalCount',
            'initialCompletedItems',
            'deviceTypes',
            'deviceTypeCount'
        ));
    }

    public function deviceTypes()
    {
        $deviceTypes = RepairDeviceType::query()
            ->where('is_active', true)
            ->ordered()
            ->get(['id', 'name', 'description', 'display_order']);

        return response()->json([
            'deviceTypes' => $deviceTypes,
            'totalCount' => $deviceTypes->count(),
        ]);
    }

    public function store(Request $request)
    {
        // Silent honeypot protection against automated form spam
        if ($request->filled('website_url')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Repair request submitted successfully.',
                    'jobId' => 'BT-REP-0000',
                ], 201);
            }
            return back()->with('repair_success_id', 'BT-REP-0000');
        }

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
        ]);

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
            'status' => 'Pending',
            'show_on_website' => false,
        ]);

        $notifyEmail = SiteSetting::getCompanyContact()['notification_email'] ?? null;
        if ($notifyEmail && filter_var($notifyEmail, FILTER_VALIDATE_EMAIL) && config('mail.default') !== 'log') {
            try {
                Mail::raw(
                    "New Repair Ticket: {$job->job_id}\nClient: {$job->client_name} ({$job->phone})\nDevice: {$job->display_device_type} — {$job->brand_model}\nPower: " . ($job->power_rating ?: 'N/A') . "\n\nFault:\n{$job->fault_description}",
                    function ($mail) use ($notifyEmail, $job) {
                        $mail->to($notifyEmail)->subject("New Repair Request {$job->job_id} — {$job->brand_model}");
                    }
                );
            } catch (\Throwable) {
                // Non-blocking fallback
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Repair request submitted successfully.',
                'jobId' => $job->job_id,
                'job' => $job->toPublicTrackArray(),
            ], 201);
        }

        return back()->with('repair_success_id', $job->job_id);
    }

    public function track(string $jobId)
    {
        $normalized = strtoupper(trim($jobId));

        $job = RepairJob::query()
            ->whereRaw('UPPER(job_id) = ?', [$normalized])
            ->first();

        if (!$job) {
            return response()->json([
                'message' => 'No repair ticket found with ID "' . e($normalized) . '". Please check your ticket number and try again.',
            ], 404);
        }

        return response()->json($job->toPublicTrackArray());
    }

    public function completed(Request $request)
    {
        $baseQuery = RepairJob::query()
            ->where('status', 'Completed')
            ->where('show_on_website', true);

        $totalCount = (clone $baseQuery)->count();

        $deviceType = trim((string) $request->input('deviceType', ''));
        $search = trim((string) $request->input('search', ''));

        $query = (clone $baseQuery)
            ->orderByDesc('completed_at')
            ->orderByDesc('id');

        if ($deviceType !== '' && strcasecmp($deviceType, 'All') !== 0) {
            $query->where('device_type', $deviceType);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('brand_model', 'like', "%{$search}%")
                    ->orWhere('fault_description', 'like', "%{$search}%")
                    ->orWhere('device_type', 'like', "%{$search}%")
                    ->orWhere('custom_device_type', 'like', "%{$search}%");
            });
        }

        $filteredCount = (clone $query)->count();

        if ($request->boolean('paginated') || $request->has('page')) {
            $perPage = min(max((int) $request->input('perPage', 12), 1), 24);
            $paginator = $query->paginate($perPage);

            return response()->json([
                'totalCount' => $totalCount,
                'filteredCount' => $filteredCount,
                'items' => collect($paginator->items())->map(fn (RepairJob $job) => $this->formatCompletedRepair($job))->values(),
                'pagination' => [
                    'currentPage' => $paginator->currentPage(),
                    'lastPage' => $paginator->lastPage(),
                    'total' => $paginator->total(),
                    'from' => $paginator->firstItem() ?? 0,
                    'to' => $paginator->lastItem() ?? 0,
                ],
            ]);
        }

        $items = $query->limit(20)->get()->map(fn (RepairJob $job) => $this->formatCompletedRepair($job))->values();

        return response()->json([
            'totalCount' => $totalCount,
            'filteredCount' => $filteredCount,
            'items' => $items,
        ]);
    }

    private function formatCompletedRepair(RepairJob $job): array
    {
        return [
            'id' => $job->id,
            'deviceType' => $job->device_type,
            'displayDeviceType' => $job->displayDeviceType(),
            'brandModel' => $job->brand_model,
            'powerRating' => $job->power_rating,
            'faultDescription' => $job->fault_description,
            'completedAt' => optional($job->completed_at)->diffForHumans() ?? optional($job->updated_at)->diffForHumans(),
            'status' => $job->status,
        ];
    }
}
