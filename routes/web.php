<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\Owner\AuditLogController;
use App\Http\Controllers\Owner\AuthController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;
use App\Http\Controllers\Owner\ProductBulkImportController as OwnerProductBulkImportController;
use App\Http\Controllers\Owner\CategoryController as OwnerCategoryController;
use App\Http\Controllers\Owner\CategoryIconController as OwnerCategoryIconController;
use App\Http\Controllers\Owner\SecuritySettingsController;
use App\Http\Controllers\Owner\StaffManagementController;
use App\Http\Controllers\Owner\TestimonialController as OwnerTestimonialController;
use App\Http\Controllers\Owner\InquiryController as OwnerInquiryController;
use App\Http\Controllers\Owner\SoftwareDownloadController as OwnerSoftwareDownloadController;
use App\Http\Controllers\Owner\RepairJobController as OwnerRepairJobController;
use App\Http\Controllers\Owner\RepairDeviceTypeController as OwnerRepairDeviceTypeController;
use App\Http\Controllers\Owner\BusinessHourController as OwnerBusinessHourController;
use App\Http\Controllers\Owner\WebAuthnController;

// Public Front-end Routes
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/api/search-suggestions', [ProductController::class, 'suggestions'])->name('products.suggestions');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/downloads', [ProductController::class, 'downloads'])->name('downloads');
Route::get('/vfd-repair', [RepairController::class, 'index'])->name('vfd-repair');
Route::get('/api/repairs/device-types', [RepairController::class, 'deviceTypes'])->name('api.repairs.device-types');
Route::post('/api/repairs', [RepairController::class, 'store'])->name('api.repairs.store')->middleware('throttle:10,1');
Route::get('/api/repairs/completed', [RepairController::class, 'completed'])->name('api.repairs.completed');
Route::get('/api/repairs/track/{jobId}', [RepairController::class, 'track'])->name('api.repairs.track');
Route::get('/contact', [ProductController::class, 'contact'])->name('contact');
Route::post('/contact', [ProductController::class, 'storeInquiry'])->name('contact.store')->middleware('throttle:5,1');
Route::get('/warranty-and-policies', [ProductController::class, 'policies'])->name('policies');
Route::get('/sitemap.xml', [ProductController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [ProductController::class, 'robots'])->name('robots');

// Review Submission
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store')->middleware('throttle:3,1');

$adminPrefix = trim((string) config('app.admin_path', 'bt-portal-9x4k'), '/') ?: 'bt-portal-9x4k';

// Guest Admin Auth Routes (Served exclusively under secret admin prefix)
Route::prefix($adminPrefix)->middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Cryptographic WebAuthn Fingerprint Sign-In Endpoints
    Route::post('/login/webauthn/options', [WebAuthnController::class, 'authOptions'])->name('login.webauthn.options');
    Route::post('/login/webauthn/verify', [WebAuthnController::class, 'authVerify'])->name('login.webauthn.verify');
});

// Authenticated Admin Routes (Strict active-account check on every request)
Route::prefix($adminPrefix)->middleware(['auth', 'user.active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Direct Admin API aliases for fast inline stock adjustments
    Route::patch('/api/admin/products/{id}/stock', [OwnerProductController::class, 'updateStock'])->name('api.admin.products.stock');
    Route::patch('/api/admin/variants/{id}/stock', [OwnerProductController::class, 'updateVariantStock'])->name('api.admin.variants.stock');

    Route::name('owner.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Products Management
        Route::patch('api/products/{id}/stock', [OwnerProductController::class, 'updateStock'])->name('products.stock.update');
        Route::patch('api/variants/{id}/stock', [OwnerProductController::class, 'updateVariantStock'])->name('variants.stock.update');
        Route::delete('products/gallery-image/{id}', [OwnerProductController::class, 'deleteGalleryImage'])->name('products.gallery-image.destroy');
        Route::get('products/export', [OwnerProductController::class, 'export'])->name('products.export');
        Route::post('products/{id}/duplicate', [OwnerProductController::class, 'duplicate'])->name('products.duplicate');
        Route::get('products/bulk-import', [OwnerProductBulkImportController::class, 'index'])->name('products.bulk-import');
        Route::get('products/bulk-import/template', [OwnerProductBulkImportController::class, 'downloadTemplate'])->name('products.bulk-import.template');
        Route::post('products/bulk-import/preview', [OwnerProductBulkImportController::class, 'preview'])->name('products.bulk-import.preview');
        Route::post('products/bulk-import/execute', [OwnerProductBulkImportController::class, 'execute'])->name('products.bulk-import.execute');
        Route::resource('products', OwnerProductController::class)->except(['show']);
        Route::get('products/{product}', fn () => redirect()->route('owner.products.index'))->whereNumber('product');

        // Categories Management
        Route::resource('categories', OwnerCategoryController::class)->except(['show', 'create']);
        Route::get('categories/{category}', fn () => redirect()->route('owner.categories.index'))->whereNumber('category');
        Route::post('category-icons', [OwnerCategoryIconController::class, 'store'])->name('category-icons.store');
        Route::delete('category-icons/{id}', [OwnerCategoryIconController::class, 'destroy'])->name('category-icons.destroy');

        // Software Downloads Management
        Route::post('downloads/{id}/toggle-active', [OwnerSoftwareDownloadController::class, 'toggleActive'])->name('downloads.toggle-active');
        Route::resource('downloads', OwnerSoftwareDownloadController::class)->except(['show']);
        Route::get('downloads/{download}', fn () => redirect()->route('owner.downloads.index'))->whereNumber('download');

        // Testimonials Management
        Route::get('testimonials', [OwnerTestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('testimonials/{id}/toggle-approve', [OwnerTestimonialController::class, 'toggleApprove'])->name('testimonials.toggle-approve');
        Route::delete('testimonials/{id}', [OwnerTestimonialController::class, 'destroy'])->name('testimonials.destroy');

        // Inquiries Management
        Route::get('inquiries', [OwnerInquiryController::class, 'index'])->name('inquiries.index');
        Route::post('inquiries/{id}/toggle-read', [OwnerInquiryController::class, 'toggleRead'])->name('inquiries.toggle-read');
        Route::delete('inquiries/{id}', [OwnerInquiryController::class, 'destroy'])->name('inquiries.destroy');

        // VFD and Inverter Repairs Management
        Route::get('repairs', [OwnerRepairJobController::class, 'index'])->name('repairs.index');
        Route::post('repairs', [OwnerRepairJobController::class, 'store'])->name('repairs.store');
        Route::get('repairs/{id}/receipt', [OwnerRepairJobController::class, 'receipt'])->name('repairs.receipt');
        Route::put('repairs/{id}', [OwnerRepairJobController::class, 'update'])->name('repairs.update');
        Route::delete('repairs/{id}', [OwnerRepairJobController::class, 'destroy'])->name('repairs.destroy');

        // Repair Device Types Management
        Route::get('repair-device-types', [OwnerRepairDeviceTypeController::class, 'index'])->name('repair-device-types.index');
        Route::post('repair-device-types', [OwnerRepairDeviceTypeController::class, 'store'])->name('repair-device-types.store');
        Route::put('repair-device-types/{id}', [OwnerRepairDeviceTypeController::class, 'update'])->name('repair-device-types.update');
        Route::delete('repair-device-types/{id}', [OwnerRepairDeviceTypeController::class, 'destroy'])->name('repair-device-types.destroy');

        // Business Hours and Company Contact Settings Management
        Route::get('business-hours', [OwnerBusinessHourController::class, 'index'])->name('business-hours.index');
        Route::put('business-hours/contact', [OwnerBusinessHourController::class, 'updateContact'])->name('business-hours.contact');
        Route::put('business-hours/note', [OwnerBusinessHourController::class, 'updateNote'])->name('business-hours.note');
        Route::post('business-hours', [OwnerBusinessHourController::class, 'store'])->name('business-hours.store');
        Route::put('business-hours/{id}', [OwnerBusinessHourController::class, 'update'])->name('business-hours.update');
        Route::delete('business-hours/{id}', [OwnerBusinessHourController::class, 'destroy'])->name('business-hours.destroy');

        // Personal Security Settings (Owner & Staff: Password, Own Fingerprints, Own Active Sessions)
        Route::get('/settings', [SecuritySettingsController::class, 'index'])->name('settings');
        Route::put('/settings/password', [SecuritySettingsController::class, 'updatePassword'])->name('settings.password');
        Route::post('/settings/webauthn/register-options', [WebAuthnController::class, 'registerOptions'])->name('settings.webauthn.register-options');
        Route::post('/settings/webauthn/register', [WebAuthnController::class, 'registerVerify'])->name('settings.webauthn.register');
        Route::delete('/settings/webauthn/{id}', [WebAuthnController::class, 'destroy'])->name('settings.webauthn.destroy');
        Route::delete('/settings/sessions/{sessionId}', [SecuritySettingsController::class, 'revokeSession'])->name('settings.sessions.revoke');
        Route::post('/settings/sessions/revoke-others', [SecuritySettingsController::class, 'revokeOtherSessions'])->name('settings.sessions.revoke-others');

        // Owner-Only RBAC Routes (Staff Management & Read-Only Audit Logs)
        Route::middleware('owner.only')->group(function () {
            Route::put('/settings/email', [SecuritySettingsController::class, 'updateEmail'])->name('settings.email');
            Route::get('/settings/staff', [StaffManagementController::class, 'index'])->name('settings.staff');
            Route::post('/settings/staff', [StaffManagementController::class, 'store'])->name('settings.staff.store');
            Route::patch('/settings/staff/{id}/email', [StaffManagementController::class, 'updateEmail'])->name('settings.staff.email');
            Route::patch('/settings/staff/{id}/toggle-status', [StaffManagementController::class, 'toggleStatus'])->name('settings.staff.toggle-status');
            Route::patch('/settings/staff/{id}/role', [StaffManagementController::class, 'updateRole'])->name('settings.staff.role');
            Route::post('/settings/staff/{id}/reset-password', [StaffManagementController::class, 'resetPassword'])->name('settings.staff.reset-password');
            Route::delete('/settings/staff/{id}', [StaffManagementController::class, 'destroy'])->name('settings.staff.destroy');

            Route::get('/settings/audit-logs', [AuditLogController::class, 'index'])->name('settings.audit-logs');
            Route::get('/settings/backup', [SecuritySettingsController::class, 'downloadBackup'])->name('settings.backup');
        });
    });
});
