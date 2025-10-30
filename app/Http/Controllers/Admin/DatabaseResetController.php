<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DatabaseResetController extends Controller
{
    /**
     * Show the database reset form
     */
    public function index()
    {
        // Get statistics before reset
        $statistics = $this->getTransactionStatistics();
        
        return view('admin.database-reset.index', compact('statistics'));
    }

    /**
     * Reset transaction data
     */
    public function reset(Request $request)
    {
        $request->validate([
            'confirmation' => 'required|in:Saya Setuju',
            'admin_password' => 'required'
        ], [
            'confirmation.required' => 'Anda harus mengetik "Saya Setuju" untuk melanjutkan.',
            'confirmation.in' => 'Konfirmasi harus berupa "Saya Setuju" (case sensitive).',
            'admin_password.required' => 'Password admin wajib diisi untuk konfirmasi.'
        ]);

        // Verify admin password
        if (!auth()->attempt(['email' => auth()->user()->email, 'password' => $request->admin_password])) {
            return back()->withErrors([
                'admin_password' => 'Password admin tidak valid.'
            ]);
        }

        try {
            DB::beginTransaction();

            // Get statistics before reset for logging
            $beforeStats = $this->getTransactionStatistics();
            
            // Reset transaction data in correct order (considering foreign key constraints)
            $this->resetTransactionData();

            // Reset vehicle statuses to available
            $this->resetVehicleStatuses();

            // Log the reset action
            Log::warning('Database transaction reset performed', [
                'admin_user' => auth()->user()->email,
                'admin_id' => auth()->id(),
                'timestamp' => now(),
                'before_stats' => $beforeStats,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);

            DB::commit();

            return redirect()->route('admin.database-reset.index')
                           ->with('success', 'Database transaksi berhasil direset. Semua data transaksi telah dihapus.');

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Database reset failed', [
                'error' => $e->getMessage(),
                'admin_user' => auth()->user()->email,
                'admin_id' => auth()->id()
            ]);

            return back()->withErrors([
                'reset_error' => 'Terjadi kesalahan saat mereset database: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Reset transaction data
     */
    private function resetTransactionData()
    {
        // Delete in order to respect foreign key constraints
        
        // 1. Delete vehicle photos (related to loan requests)
        DB::table('vehicle_photos')->where('loan_request_id', '!=', null)->delete();
        
        // 2. Delete notifications
        DB::table('notifications')->delete();
        
        // 3. Delete approvals
        DB::table('approvals')->delete();
        
        // 4. Delete loan returns
        DB::table('loan_returns')->delete();
        
        // 5. Delete vehicle maintenances
        DB::table('vehicle_maintenances')->delete();
        
        // 6. Delete loan requests
        DB::table('loan_requests')->delete();
        
        // 7. Clean up orphaned vehicle photos
        DB::table('vehicle_photos')->whereNotNull('loan_request_id')->delete();
        
        // 8. Delete uploaded files related to transactions
        $this->cleanupTransactionFiles();
    }

    /**
     * Reset vehicle statuses to available
     */
    private function resetVehicleStatuses()
    {
        DB::table('vehicles')
          ->where('is_active', true)
          ->update(['status' => 'available']);
    }

    /**
     * Clean up transaction-related files
     */
    private function cleanupTransactionFiles()
    {
        try {
            // Delete loan request photos
            if (Storage::disk('public')->exists('loan-photos')) {
                Storage::disk('public')->deleteDirectory('loan-photos');
            }
            
            // Delete return photos
            if (Storage::disk('public')->exists('return-photos')) {
                Storage::disk('public')->deleteDirectory('return-photos');
            }
            
            // Delete maintenance photos
            if (Storage::disk('public')->exists('maintenance-photos')) {
                Storage::disk('public')->deleteDirectory('maintenance-photos');
            }
            
        } catch (\Exception $e) {
            Log::warning('Failed to cleanup some transaction files', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction statistics
     */
    private function getTransactionStatistics()
    {
        return [
            'loan_requests' => DB::table('loan_requests')->count(),
            'loan_returns' => DB::table('loan_returns')->count(),
            'approvals' => DB::table('approvals')->count(),
            'notifications' => DB::table('notifications')->count(),
            'vehicle_maintenances' => DB::table('vehicle_maintenances')->count(),
            'vehicle_photos' => DB::table('vehicle_photos')->whereNotNull('loan_request_id')->count(),
            'borrowed_vehicles' => DB::table('vehicles')->where('status', 'borrowed')->count(),
            'maintenance_vehicles' => DB::table('vehicles')->where('status', 'maintenance')->count(),
        ];
    }


}
