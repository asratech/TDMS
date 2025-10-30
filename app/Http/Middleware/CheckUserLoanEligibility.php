<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\LoanRequest;

class CheckUserLoanEligibility
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check if user is authenticated
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // Only check for loan creation routes
        if ($request->routeIs('loans.create') || $request->routeIs('loans.store')) {
            try {
                // For store route, block if user has pending loan request
                if ($request->routeIs('loans.store') && LoanRequest::userHasPendingLoan($user->id)) {
                    return back()->withErrors([
                        'user_validation' => 'Anda memiliki permintaan peminjaman yang belum disetujui. Tunggu persetujuan atau batalkan permintaan tersebut sebelum mengajukan peminjaman baru.'
                    ])->withInput();
                }

                // Check if user has unreturned vehicles
                if (LoanRequest::userHasUnreturnedVehicles($user->id)) {
                    if ($request->routeIs('loans.store')) {
                        return back()->withErrors([
                            'user_validation' => 'Anda masih memiliki kendaraan yang belum dikembalikan. Harap kembalikan kendaraan terlebih dahulu sebelum mengajukan peminjaman baru.'
                        ])->withInput();
                    }

                    // For loans.create, let the controller handle the blocked view
                }
            } catch (\Exception $e) {
                // If there's any database error, let the request continue
                \Log::error('Error in CheckUserLoanEligibility middleware: ' . $e->getMessage());
            }
        }

        return $next($request);
    }
}
