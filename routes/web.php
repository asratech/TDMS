<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportMaintenanceController;
use App\Http\Controllers\ReportReturnController;
use App\Http\Controllers\ReturnVehicleController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\Admin\LoanApprovalController;
use App\Http\Controllers\Admin\DatabaseResetController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\Master\VehicleController;
use App\Http\Controllers\Master\BranchController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\ConfigurationController;
use App\Http\Controllers\Master\NotificationTemplateController;
use App\Http\Controllers\Master\MenuPermissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/verify-2fa', [AuthController::class, 'showVerify2FA'])->name('auth.verify-2fa');
    Route::post('/verify-2fa', [AuthController::class, 'verify2FA']);
    Route::post('/resend-2fa', [AuthController::class, 'resend2FA'])->name('auth.resend-2fa');

    // Registration routes
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/register/validate-field', [RegisterController::class, 'validateField'])->name('register.validate-field');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Utility endpoint available for authenticated users
    // Declare BEFORE resource('loans') to avoid being captured by loans/{loan}
    Route::get('/loans/vehicle-last-km', [LoanController::class, 'getVehicleLastKm'])->name('loans.vehicle-last-km');

    // Loan Management
    Route::middleware(['menu.permission:loans'])->group(function () {
        Route::resource('loans', LoanController::class);
        Route::get('/loans/vehicles/by-branch', [LoanController::class, 'getVehiclesByBranch'])->name('loans.vehicles.by-branch');
        Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
        Route::get('/loans/{loan}/print', [LoanController::class, 'print'])->name('loans.print');
    });

    // Public (authenticated) utility endpoints for loans
    Route::get('/loans/vehicle-last-km', [LoanController::class, 'getVehicleLastKm'])->name('loans.vehicle-last-km');

    // Return Vehicle Management
    Route::middleware(['menu.permission:returns'])->group(function () {
        Route::resource('returns', ReturnVehicleController::class)->parameters(['returns' => 'return']);
        Route::get('/returns/{return}/create', [ReturnVehicleController::class, 'create'])->name('returns.create');
        Route::post('/returns/{return}/store', [ReturnVehicleController::class, 'store'])->name('returns.store');
    });

    // Notification Management
    Route::resource('notifications', NotificationController::class)->only(['index', 'show', 'destroy']);
    Route::post('/notifications/{notification}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');

    // Approval Management (for GA, Branch Manager, Holding)
    Route::middleware(['role:ga,branch_manager,holding'])->group(function () {
        Route::resource('approvals', ApprovalController::class)->only(['index', 'show']);
        Route::post('/approvals/{loanRequest}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    });

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/vehicle-status', [ReportController::class, 'vehicleStatus'])->name('reports.vehicle-status');
    Route::get('/reports/loan-report', [ReportController::class, 'loanReport'])->name('reports.loan-report');
    Route::get('/reports/export/vehicle-status', [ReportController::class, 'exportVehicleStatus'])->name('reports.export.vehicle-status');
    Route::get('/reports/export/loan-report', [ReportController::class, 'exportLoanReport'])->name('reports.export.loan-report');

    // Maintenance Reports
    Route::get('/reports/maintenance', [ReportMaintenanceController::class, 'index'])->name('reports.maintenance.index');
    Route::get('/reports/maintenance/export', [ReportMaintenanceController::class, 'export'])->name('reports.maintenance.export');

    // Return Reports
    Route::get('/reports/returns', [ReportReturnController::class, 'index'])->name('reports.returns.index');
    Route::get('/reports/returns/export', [ReportReturnController::class, 'export'])->name('reports.returns.export');

    // Maintenances
    Route::middleware(['menu.permission:maintenances'])->group(function () {
        Route::resource('maintenances', MaintenanceController::class);
        Route::post('maintenances/{maintenance}/start', [MaintenanceController::class, 'start'])->name('maintenances.start');
        Route::post('maintenances/{maintenance}/complete', [MaintenanceController::class, 'complete'])->name('maintenances.complete');
        Route::post('maintenances/{maintenance}/cancel', [MaintenanceController::class, 'cancel'])->name('maintenances.cancel');
        Route::get('maintenances/vehicles/by-branch', [MaintenanceController::class, 'getVehiclesByBranch'])->name('maintenances.vehicles-by-branch');
    });

    // Master Data (Admin and Holding only)
    Route::middleware(['role:admin,holding'])->prefix('master')->name('master.')->group(function () {
        Route::resource('vehicles', VehicleController::class);
        Route::post('vehicles/validate-license-plate', [VehicleController::class, 'validateLicensePlate'])->name('vehicles.validate-license-plate');
        Route::get('vehicles/{vehicle}/loan-history', [VehicleController::class, 'getLoanHistory'])->name('vehicles.loan-history');
        Route::get('vehicles/{vehicle}/export-loan-history', [VehicleController::class, 'exportLoanHistory'])->name('vehicles.export-loan-history');
        Route::resource('branches', BranchController::class);
        Route::resource('configurations', ConfigurationController::class);
        Route::post('configurations/bulk-update', [ConfigurationController::class, 'updateBulk'])->name('configurations.bulk-update');
        Route::post('configurations/test-email', [ConfigurationController::class, 'testEmail'])->name('configurations.test-email');
        Route::post('configurations/test-whatsapp', [ConfigurationController::class, 'testWhatsApp'])->name('configurations.test-whatsapp');
        Route::get('configurations/whatsapp-status', [ConfigurationController::class, 'getWhatsAppStatus'])->name('configurations.whatsapp-status');
        Route::post('configurations/test-whatsapp-connection', [ConfigurationController::class, 'testWhatsAppConnection'])->name('configurations.test-whatsapp-connection');
        Route::post('configurations/waha-status', [ConfigurationController::class, 'wahaStatus'])->name('configurations.waha-status');
        Route::post('configurations/onesender-status', [ConfigurationController::class, 'onesenderStatus'])->name('configurations.onesender-status');
        Route::post('configurations/test-smtp', [ConfigurationController::class, 'testSmtp'])->name('configurations.test-smtp');

        // Database Backup Routes
        Route::prefix('database-backup')->name('database-backup.')->group(function () {
            Route::get('/', [App\Http\Controllers\Master\DatabaseBackupController::class, 'index'])->name('index');
            Route::post('/create', [App\Http\Controllers\Master\DatabaseBackupController::class, 'create'])->name('create');
            Route::post('/restore', [App\Http\Controllers\Master\DatabaseBackupController::class, 'restore'])->name('restore');
            Route::delete('/delete', [App\Http\Controllers\Master\DatabaseBackupController::class, 'delete'])->name('delete');
            Route::get('/download', [App\Http\Controllers\Master\DatabaseBackupController::class, 'download'])->name('download');
            Route::post('/upload', [App\Http\Controllers\Master\DatabaseBackupController::class, 'upload'])->name('upload');
            Route::get('/list', [App\Http\Controllers\Master\DatabaseBackupController::class, 'list'])->name('list');
        });
        Route::resource('notification-templates', NotificationTemplateController::class);
    });

    // Admin only routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // User Approval Management
        Route::get('user-approvals', [UserApprovalController::class, 'index'])->name('user-approvals.index');
        Route::get('user-approvals/{user}', [UserApprovalController::class, 'show'])->name('user-approvals.show');
        Route::post('user-approvals/{user}/approve', [UserApprovalController::class, 'approve'])->name('user-approvals.approve');
        Route::post('user-approvals/{user}/reject', [UserApprovalController::class, 'reject'])->name('user-approvals.reject');
        Route::post('user-approvals/bulk-approve', [UserApprovalController::class, 'bulkApprove'])->name('user-approvals.bulk-approve');
        Route::post('user-approvals/bulk-reject', [UserApprovalController::class, 'bulkReject'])->name('user-approvals.bulk-reject');

        // Loan Approval Management
        Route::get('loan-approvals', [LoanApprovalController::class, 'index'])->name('loan-approvals.index');
        Route::get('loan-approvals/{loanRequest}', [LoanApprovalController::class, 'show'])->name('loan-approvals.show');
        Route::post('loan-approvals/{loanRequest}/approve', [LoanApprovalController::class, 'approve'])->name('loan-approvals.approve');
        Route::post('loan-approvals/{loanRequest}/reject', [LoanApprovalController::class, 'reject'])->name('loan-approvals.reject');
        Route::post('loan-approvals/bulk-approve', [LoanApprovalController::class, 'bulkApprove'])->name('loan-approvals.bulk-approve');
        Route::post('loan-approvals/bulk-reject', [LoanApprovalController::class, 'bulkReject'])->name('loan-approvals.bulk-reject');

        // Database Reset Management
        Route::get('database-reset', [DatabaseResetController::class, 'index'])->name('database-reset.index');
        Route::post('database-reset', [DatabaseResetController::class, 'reset'])->name('database-reset.reset');
    });

    Route::middleware(['role:admin'])->prefix('master')->name('master.')->group(function () {
        // User Management (Admin only)
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

        // Menu Permissions (Admin only)
        Route::resource('menu-permissions', MenuPermissionController::class);
        Route::post('menu-permissions/{menuPermission}/permissions', [MenuPermissionController::class, 'updatePermissions'])
            ->name('menu-permissions.update-permissions');
        Route::get('menu-permissions-config', [MenuPermissionController::class, 'simpleConfig'])->name('menu-permissions.simple-config');
        Route::post('menu-permissions-save-config', [MenuPermissionController::class, 'saveConfig'])->name('menu-permissions.save-config');
    });

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});
