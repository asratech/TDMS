<?php

namespace App\Http\Controllers;

use App\Models\LoanRequest;
use App\Models\LoanReturn;
use App\Models\VehiclePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReturnVehicleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get vehicles that need to be returned (approved or borrowed status)
        $query = LoanRequest::with(['vehicle', 'branch', 'user'])
            ->whereIn('status', ['approved', 'borrowed']);

        // Filter based on user role
        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and holding can see all returns
            // No additional filter needed
        } elseif ($user->isBranchManager()) {
            // Branch manager can only see returns from their branch
            $query->where('branch_id', $user->branch_id);
        } elseif ($user->isGA()) {
            // GA can only see returns from their branch
            $query->where('branch_id', $user->branch_id);
        } else {
            // Regular users can only see their own returns
            $query->where('user_id', $user->id);
        }

        // Date filters
        if ($request->filled('start_date')) {
            $query->whereDate('loan_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('loan_date', '<=', $request->end_date);
        }

        // Quick date filters
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('loan_date', today());
                    break;
                case 'yesterday':
                    $query->whereDate('loan_date', today()->subDay());
                    break;
                case 'this_week':
                    $query->whereBetween('loan_date', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
                    break;
                case 'last_week':
                    $query->whereBetween('loan_date', [
                        now()->subWeek()->startOfWeek(),
                        now()->subWeek()->endOfWeek()
                    ]);
                    break;
                case 'this_month':
                    $query->whereMonth('loan_date', now()->month)
                          ->whereYear('loan_date', now()->year);
                    break;
                case 'last_month':
                    $query->whereMonth('loan_date', now()->subMonth()->month)
                          ->whereYear('loan_date', now()->subMonth()->year);
                    break;
            }
        }

        $borrowedVehicles = $query->latest()->paginate(15);

        // Preserve filter parameters in pagination
        $borrowedVehicles->appends($request->query());

        return view('returns.index', compact('borrowedVehicles'));
    }

    public function show(LoanRequest $return)
    {
        // Allow viewing for approved, borrowed, and returned statuses
        if (!in_array($return->status, ['approved', 'borrowed', 'returned'])) {
            return redirect()->route('returns.index')
                ->with('error', 'Kendaraan ini tidak dapat ditampilkan. Status saat ini: ' . ucfirst($return->status));
        }

        // Check user permissions
        $user = auth()->user();

        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and holding can see all returns
            // No additional check needed
        } elseif ($user->isBranchManager() || $user->isGA()) {
            // Branch manager and GA can only see returns from their branch
            if ($return->branch_id !== $user->branch_id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda hanya dapat melihat pengembalian dari cabang Anda.');
            }
        } else {
            // Regular users can only see their own returns
            if ($return->user_id !== $user->id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda tidak memiliki akses untuk melihat pengembalian ini.');
            }
        }

        // Get vehicle photos
        $beforePhotos = $return->vehiclePhotos()->where('stage', 'before_loan')->get();
        
        // Get after photos from loan return if exists
        $afterPhotos = collect();
        if ($return->loanReturn) {
            $afterPhotos = $return->loanReturn->vehiclePhotos()->where('stage', 'after_return')->get();
        }
        
        // Fallback to old method for backward compatibility
        if ($afterPhotos->isEmpty()) {
            $afterPhotos = $return->vehiclePhotos()->where('stage', 'after_return')->get();
        }

        return view('returns.show', compact('return', 'beforePhotos', 'afterPhotos'));
    }

    public function create(LoanRequest $return)
    {
        // Ensure the loan is in approved or borrowed status
        if (!in_array($return->status, ['approved', 'borrowed'])) {
            return redirect()->route('returns.index')
                ->with('error', 'Kendaraan ini tidak dapat dikembalikan. Status saat ini: ' . ucfirst($return->status));
        }

        // Check user permissions
        $user = auth()->user();

        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and holding can process any return
            // No additional check needed
        } elseif ($user->isBranchManager() || $user->isGA()) {
            // Branch manager and GA can only process returns from their branch
            if ($return->branch_id !== $user->branch_id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda hanya dapat memproses pengembalian dari cabang Anda.');
            }
        } else {
            // Regular users can only process their own returns
            if ($return->user_id !== $user->id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda tidak memiliki akses untuk mengembalikan kendaraan ini.');
            }
        }

        // Get before photos for comparison
        $beforePhotos = $return->vehiclePhotos()->where('stage', 'before_loan')->get();

        return view('returns.create', compact('return', 'beforePhotos'));
    }

    public function store(Request $request, LoanRequest $return)
    {
        $request->validate([
            'final_km' => 'required|integer|min:' . ($return->initial_km ?? 0),
            'return_notes' => 'nullable|string|max:1000',
            'fuel_level' => 'required|in:empty,quarter,half,three_quarter,full',
            'vehicle_condition' => 'required|in:excellent,good,fair,poor',
            'damage_notes' => 'nullable|string|max:1000',
            'photos' => 'required|array|min:4',
            'photos.front' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photos.back' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photos.left' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photos.right' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photos.interior' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photos.dashboard' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photos.damage' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ], [
            'final_km.required' => 'Kilometer akhir wajib diisi.',
            'final_km.integer' => 'Kilometer akhir harus berupa angka.',
            'final_km.min' => 'Kilometer akhir tidak boleh kurang dari kilometer awal (' . number_format($return->initial_km ?? 0) . ' KM).',
        ]);

        // Ensure the loan is in approved or borrowed status
        if (!in_array($return->status, ['approved', 'borrowed'])) {
            return redirect()->route('returns.index')
                ->with('error', 'Kendaraan ini tidak dapat dikembalikan. Status saat ini: ' . ucfirst($return->status));
        }

        // Check user permissions
        $user = auth()->user();

        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and holding can process any return
            // No additional check needed
        } elseif ($user->isBranchManager() || $user->isGA()) {
            // Branch manager and GA can only process returns from their branch
            if ($return->branch_id !== $user->branch_id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda hanya dapat memproses pengembalian dari cabang Anda.');
            }
        } else {
            // Regular users can only process their own returns
            if ($return->user_id !== $user->id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda tidak memiliki akses untuk mengembalikan kendaraan ini.');
            }
        }

        try {
            // Calculate distance traveled
            $distanceTraveled = $request->final_km - ($return->initial_km ?? 0);

            // Create loan return record
            $loanReturn = LoanReturn::create([
                'loan_request_id' => $return->id,
                'actual_return_date' => now(),
                'final_km' => $request->final_km,
                'km_difference' => $distanceTraveled,
                'condition_notes' => $request->return_notes,
                'status' => 'approved', // Auto approve for now
                'approved_at' => now(),
                'approved_by' => $user->id,
                'returned_by' => $user->id,
            ]);

            // Save return photos with loan_return_id
            foreach ($request->file('photos') as $type => $photo) {
                if ($photo) {
                    $path = $photo->store('vehicle-photos/' . $return->id, 'public');

                    VehiclePhoto::create([
                        'loan_return_id' => $loanReturn->id,
                        'photo_type' => $type,
                        'photo_path' => $path,
                        'stage' => 'after_return',
                    ]);
                }
            }

            // Capture previous status for logging before update
            $previousStatus = $return->status;

            // Update loan request
            $return->update([
                'status' => 'returned',
                'actual_return_date' => now(),
                'final_km' => $request->final_km,
                'distance_traveled' => $distanceTraveled,
                'return_notes' => $request->return_notes,
                'fuel_level' => $request->fuel_level,
                'vehicle_condition' => $request->vehicle_condition,
                'damage_notes' => $request->damage_notes,
                'returned_by' => $user->id,
            ]);

            // Update vehicle status back to available and set current_km
            $return->vehicle->update([
                'status' => 'available',
                'current_km' => $request->final_km,
            ]);

            // Log the return process
            \Log::info("Vehicle returned successfully", [
                'loan_id' => $return->id,
                'vehicle_id' => $return->vehicle_id,
                'previous_status' => $previousStatus,
                'returned_by' => $user->id
            ]);

            return redirect()->route('returns.show', $return)
                ->with('success', 'Kendaraan berhasil dikembalikan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses pengembalian: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(LoanRequest $return)
    {
        // Only allow editing if status is returned and user has permission
        if ($return->status !== 'returned') {
            return redirect()->route('returns.index')
                ->with('error', 'Pengembalian ini tidak dapat diedit.');
        }

        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'holding', 'branch_manager'])) {
            return redirect()->route('returns.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengedit pengembalian.');
        }

        if ($user->role === 'branch_manager' && $return->branch_id !== $user->branch_id) {
            return redirect()->route('returns.index')
                ->with('error', 'Anda hanya dapat mengedit pengembalian dari cabang Anda.');
        }

        $beforePhotos = $return->vehiclePhotos()->where('stage', 'before_loan')->get();
        
        // Get after photos from loan return if exists
        $afterPhotos = collect();
        if ($return->loanReturn) {
            $afterPhotos = $return->loanReturn->vehiclePhotos()->where('stage', 'after_return')->get();
        }
        
        // Fallback to old method for backward compatibility
        if ($afterPhotos->isEmpty()) {
            $afterPhotos = $return->vehiclePhotos()->where('stage', 'after_return')->get();
        }

        return view('returns.edit', compact('return', 'beforePhotos', 'afterPhotos'));
    }

    public function update(Request $request, LoanRequest $return)
    {
        $request->validate([
            'return_notes' => 'nullable|string|max:1000',
            'fuel_level' => 'required|in:empty,quarter,half,three_quarter,full',
            'vehicle_condition' => 'required|in:excellent,good,fair,poor',
            'damage_notes' => 'nullable|string|max:1000',
        ]);

        // Check permissions
        $user = auth()->user();

        if ($user->isAdmin() || $user->isHolding()) {
            // Admin and holding can edit any return
            // No additional check needed
        } elseif ($user->isBranchManager() || $user->isGA()) {
            // Branch manager and GA can only edit returns from their branch
            if ($return->branch_id !== $user->branch_id) {
                return redirect()->route('returns.index')
                    ->with('error', 'Anda hanya dapat mengedit pengembalian dari cabang Anda.');
            }
        } else {
            // Regular users cannot edit returns
            return redirect()->route('returns.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengedit pengembalian.');
        }

        $return->update([
            'return_notes' => $request->return_notes,
            'fuel_level' => $request->fuel_level,
            'vehicle_condition' => $request->vehicle_condition,
            'damage_notes' => $request->damage_notes,
        ]);

        return redirect()->route('returns.show', $return)
            ->with('success', 'Data pengembalian berhasil diupdate.');
    }

    public function destroy(LoanRequest $return)
    {
        $user = auth()->user();

        // Only admin and holding can delete return records
        if (!($user->isAdmin() || $user->isHolding())) {
            return redirect()->route('returns.index')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data pengembalian.');
        }

        // Delete photos from loan return if exists
        if ($return->loanReturn) {
            $photos = $return->loanReturn->vehiclePhotos()->where('stage', 'after_return')->get();
            foreach ($photos as $photo) {
                if (Storage::disk('public')->exists($photo->photo_path)) {
                    Storage::disk('public')->delete($photo->photo_path);
                }
                $photo->delete();
            }
            
            // Delete loan return record
            $return->loanReturn->delete();
        }
        
        // Also delete old photos for backward compatibility
        $oldPhotos = $return->vehiclePhotos()->where('stage', 'after_return')->get();
        foreach ($oldPhotos as $photo) {
            if (Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }
            $photo->delete();
        }

        // Determine the previous status - if it was approved before return, set back to approved
        $previousStatus = 'borrowed'; // Default to borrowed

        // Reset loan status back to previous status
        $return->update([
            'status' => $previousStatus,
            'actual_return_date' => null,
            'return_notes' => null,
            'fuel_level' => null,
            'vehicle_condition' => null,
            'damage_notes' => null,
            'returned_by' => null,
        ]);

        // Update vehicle status back to borrowed (since it's being "un-returned")
        $return->vehicle->update(['status' => 'borrowed']);

        return redirect()->route('returns.index')
            ->with('success', 'Data pengembalian berhasil dihapus dan status kendaraan dikembalikan ke dipinjam.');
    }
}
