<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct(private readonly SecuritySettingsController $securitySettingsController)
    {
    }

    /**
     * Display immutable audit logs (read-only; Owner only via EnsureUserIsOwner middleware).
     */
    public function index(Request $request)
    {
        return view('owner.settings', $this->securitySettingsController->buildViewData($request, 'audit-log'));
    }
}
