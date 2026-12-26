<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairJob extends Model
{
    public const DEVICE_TYPES = [
        'VFD',
        'Solar Inverter',
        'Servo Drive',
        'Other',
    ];

    public const STATUSES = [
        'Pending',
        'Diagnosing',
        'In Repair',
        'Ready',
        'Completed',
    ];

    protected $fillable = [
        'job_id',
        'client_name',
        'phone',
        'device_type',
        'custom_device_type',
        'brand_model',
        'power_rating',
        'fault_description',
        'diagnostic_notes',
        'estimated_cost',
        'status',
        'show_on_website',
        'completed_at',
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
        'show_on_website' => 'boolean',
        'completed_at' => 'datetime',
    ];

    /**
     * Generate the next sequential human-readable ticket code (e.g., BT-REP-1001).
     */
    public static function generateNextJobId(): string
    {
        $maxSuffix = 1000;
        $existingIds = static::query()->pluck('job_id');

        foreach ($existingIds as $code) {
            if (preg_match('/^BT-REP-(\d+)$/i', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxSuffix) {
                    $maxSuffix = $num;
                }
            }
        }

        return 'BT-REP-' . ($maxSuffix + 1);
    }

    /**
     * Return safe public fields for the status tracker (omits phone and client name).
     */
    public function toPublicTrackArray(): array
    {
        return [
            'jobId' => $this->job_id,
            'deviceType' => $this->device_type,
            'customDeviceType' => $this->custom_device_type,
            'brandModel' => $this->brand_model,
            'powerRating' => $this->power_rating,
            'status' => $this->status,
            'diagnosticNotes' => $this->diagnostic_notes,
            'estimatedCost' => $this->estimated_cost !== null ? (float) $this->estimated_cost : null,
            'updatedAt' => optional($this->updated_at)->toIso8601String(),
            'updatedAtHuman' => optional($this->updated_at)->diffForHumans(),
        ];
    }

    public function displayDeviceType(): string
    {
        if ($this->device_type === 'Other' && filled($this->custom_device_type)) {
            return 'Other — ' . $this->custom_device_type;
        }

        return (string) $this->device_type;
    }
}
