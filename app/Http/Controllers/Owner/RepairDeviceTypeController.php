<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\RepairDeviceType;
use App\Models\RepairJob;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class RepairDeviceTypeController extends Controller
{
    public function index()
    {
        $types = RepairDeviceType::query()
            ->ordered()
            ->withCount('repairJobs')
            ->get()
            ->map(function (RepairDeviceType $type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'description' => $type->description,
                    'is_active' => (bool) $type->is_active,
                    'display_order' => (int) $type->display_order,
                    'repair_jobs_count' => (int) $type->repair_jobs_count,
                ];
            });

        return response()->json([
            'deviceTypes' => $types,
            'activeCount' => $types->where('is_active', true)->count(),
            'totalCount' => $types->count(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $cleanName = trim($validated['name']);

        if (strtolower($cleanName) === 'other') {
            return response()->json([
                'message' => '"Other" is reserved as the built-in fallback option.',
                'errors' => ['name' => ['"Other" is reserved as the built-in fallback option.']],
            ], 422);
        }

        $exists = RepairDeviceType::query()
            ->whereRaw('LOWER(name) = ?', [strtolower($cleanName)])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => "Device type \"{$cleanName}\" already exists.",
                'errors' => ['name' => ["Device type \"{$cleanName}\" already exists."]],
            ], 422);
        }

        $nextOrder = ($validated['display_order'] ?? null);
        if ($nextOrder === null) {
            $nextOrder = ((int) RepairDeviceType::max('display_order')) + 1;
        }

        $type = RepairDeviceType::create([
            'name' => $cleanName,
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'display_order' => $nextOrder,
        ]);

        $type->loadCount('repairJobs');

        AuditLogger::log(
            'repair_created',
            'VFD Repairs',
            "Added repair device type '{$type->name}'.",
            $request->user(),
            $request
        );

        return response()->json([
            'message' => "Device type \"{$type->name}\" added.",
            'deviceType' => [
                'id' => $type->id,
                'name' => $type->name,
                'description' => $type->description,
                'is_active' => (bool) $type->is_active,
                'display_order' => (int) $type->display_order,
                'repair_jobs_count' => (int) $type->repair_jobs_count,
            ],
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $type = RepairDeviceType::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'display_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $oldName = $type->name;

        if (array_key_exists('name', $validated)) {
            $cleanName = trim($validated['name']);

            if (strtolower($cleanName) === 'other') {
                return response()->json([
                    'message' => '"Other" is reserved as the built-in fallback option.',
                    'errors' => ['name' => ['"Other" is reserved as the built-in fallback option.']],
                ], 422);
            }

            $duplicate = RepairDeviceType::query()
                ->where('id', '!=', $type->id)
                ->whereRaw('LOWER(name) = ?', [strtolower($cleanName)])
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'message' => "Device type \"{$cleanName}\" already exists.",
                    'errors' => ['name' => ["Device type \"{$cleanName}\" already exists."]],
                ], 422);
            }

            $type->name = $cleanName;
        }

        if (array_key_exists('description', $validated)) {
            $type->description = $validated['description'] !== null ? trim((string) $validated['description']) : null;
        }

        if ($request->has('is_active')) {
            $type->is_active = $request->boolean('is_active');
        }

        if (array_key_exists('display_order', $validated)) {
            $type->display_order = (int) $validated['display_order'];
        }

        $type->save();

        if ($oldName !== $type->name) {
            RepairJob::where('device_type', $oldName)->update(['device_type' => $type->name]);
        }

        $type->loadCount('repairJobs');

        AuditLogger::log(
            'repair_updated',
            'VFD Repairs',
            "Updated repair device type '{$type->name}'.",
            $request->user(),
            $request
        );

        return response()->json([
            'message' => "Device type \"{$type->name}\" updated.",
            'deviceType' => [
                'id' => $type->id,
                'name' => $type->name,
                'description' => $type->description,
                'is_active' => (bool) $type->is_active,
                'display_order' => (int) $type->display_order,
                'repair_jobs_count' => (int) $type->repair_jobs_count,
            ],
        ]);
    }

    public function destroy($id)
    {
        $type = RepairDeviceType::findOrFail($id);
        $name = $type->name;
        $linkedJobs = RepairJob::where('device_type', $name)->count();

        // Historical repair_jobs keep their string device_type intact without breaking.
        $type->delete();

        AuditLogger::log(
            'repair_deleted',
            'VFD Repairs',
            "Removed repair device type '{$name}'.",
            request()->user(),
            request()
        );

        $note = $linkedJobs > 0
            ? "Device type \"{$name}\" removed ({$linkedJobs} existing repair job(s) preserved)."
            : "Device type \"{$name}\" removed.";

        return response()->json([
            'message' => $note,
            'deletedId' => (int) $id,
        ]);
    }
}
