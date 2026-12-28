<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\SessionDeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffManagementController extends Controller
{
    public function __construct(
        private readonly SessionDeviceService $sessionDeviceService,
        private readonly SecuritySettingsController $securitySettingsController
    ) {
    }

    public function index(Request $request)
    {
        return view('owner.settings', $this->securitySettingsController->buildViewData($request, 'staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_OWNER, User::ROLE_STAFF])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $newUser = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        AuditLogger::log(
            'staff_created',
            'Staff',
            "Created {$newUser->role} account for {$newUser->name} ({$newUser->email})",
            $request->user(),
            $request
        );

        return redirect()
            ->route('owner.settings.staff')
            ->with('success', "Account created for {$newUser->name} ({$newUser->email}).");
    }

    public function toggleStatus(Request $request, string $id)
    {
        /** @var User $actor */
        $actor = $request->user();
        $target = User::findOrFail($id);

        if ((int) $target->id === (int) $actor->id) {
            return redirect()
                ->route('owner.settings.staff')
                ->with('error', 'You cannot disable your own active account.');
        }

        if ($target->is_active && $target->isOwner() && !$this->hasOtherActiveOwner($target)) {
            return redirect()
                ->route('owner.settings.staff')
                ->with('error', 'Cannot disable the last active Owner account.');
        }

        $nextActive = !$target->is_active;
        $target->is_active = $nextActive;

        if (!$nextActive) {
            $target->setRememberToken(Str::random(60));
            $target->save();
            $this->sessionDeviceService->invalidateAllUserSessions($target);

            AuditLogger::log(
                'staff_disabled',
                'Staff',
                "Disabled account {$target->name} ({$target->email}) and terminated all active sessions",
                $actor,
                $request
            );

            return redirect()
                ->route('owner.settings.staff')
                ->with('success', "Account {$target->name} disabled and all active sessions terminated.");
        }

        $target->save();

        AuditLogger::log(
            'staff_enabled',
            'Staff',
            "Re-enabled account {$target->name} ({$target->email})",
            $actor,
            $request
        );

        return redirect()
            ->route('owner.settings.staff')
            ->with('success', "Account {$target->name} re-enabled.");
    }

    public function updateRole(Request $request, string $id)
    {
        /** @var User $actor */
        $actor = $request->user();
        $target = User::findOrFail($id);

        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_OWNER, User::ROLE_STAFF])],
        ]);

        $newRole = $validated['role'];
        if ($target->isOwner() && $newRole !== User::ROLE_OWNER && !$this->hasOtherActiveOwner($target)) {
            return redirect()
                ->route('owner.settings.staff')
                ->with('error', (int) $target->id === (int) $actor->id
                    ? 'You cannot demote your own last active Owner account.'
                    : 'Cannot demote the last active Owner account.');
        }

        $oldRole = $target->role;
        $target->update(['role' => $newRole]);

        AuditLogger::log(
            'staff_enabled',
            'Staff',
            "Updated role for {$target->name} ({$target->email}) from {$oldRole} to {$newRole}",
            $actor,
            $request
        );

        return redirect()
            ->route('owner.settings.staff')
            ->with('success', "Updated role for {$target->name} to " . ucfirst($newRole) . '.');
    }

    public function resetPassword(Request $request, string $id)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        /** @var User $actor */
        $actor = $request->user();
        $target = User::findOrFail($id);

        $target->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        if ((int) $target->id === (int) $actor->id) {
            $request->session()->regenerate();
        } else {
            $this->sessionDeviceService->invalidateAllUserSessions($target);
        }

        AuditLogger::log(
            'staff_password_reset',
            'Staff',
            "Reset password and invalidated sessions for {$target->name} ({$target->email})",
            $actor,
            $request
        );

        return redirect()
            ->route('owner.settings.staff')
            ->with('success', "Password reset successfully for {$target->name}. Their active sessions have been signed out.");
    }

    public function updateEmail(Request $request, string $id)
    {
        $target = User::findOrFail($id);
        $result = $this->securitySettingsController->processEmailUpdate($request, $target, 'Staff');

        return redirect()
            ->route('owner.settings.staff')
            ->with($result['status'], $result['message']);
    }

    public function destroy(Request $request, string $id)
    {
        /** @var User $actor */
        $actor = $request->user();
        $target = User::findOrFail($id);

        if ((int) $target->id === (int) $actor->id) {
            return redirect()
                ->route('owner.settings.staff')
                ->with('error', 'You cannot remove your own active account.');
        }

        if ($target->isOwner() && !$this->hasOtherActiveOwner($target)) {
            return redirect()
                ->route('owner.settings.staff')
                ->with('error', 'Cannot remove the last active Owner account.');
        }

        $targetName = $target->name;
        $targetEmail = $target->email;
        $targetRole = $target->role;

        $this->sessionDeviceService->invalidateAllUserSessions($target);
        $target->delete();

        AuditLogger::log(
            'staff_deleted',
            'Staff',
            "Permanently removed {$targetRole} account {$targetName} ({$targetEmail})",
            $actor,
            $request
        );

        return redirect()
            ->route('owner.settings.staff')
            ->with('success', "Account {$targetName} ({$targetEmail}) has been permanently removed.");
    }

    private function hasOtherActiveOwner(User $target): bool
    {
        return User::where('role', User::ROLE_OWNER)
            ->where('is_active', true)
            ->where('id', '!=', $target->id)
            ->exists();
    }
}
