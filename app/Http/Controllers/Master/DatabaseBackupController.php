<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Services\DatabaseBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DatabaseBackupController extends Controller
{
    protected $backupService;

    public function __construct(DatabaseBackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    /**
     * Display backup management page
     */
    public function index()
    {
        // Check if user has permission
        if (!auth()->user()->hasMenuPermission('master_configurations')) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $backups = $this->backupService->getBackupsList();
        $databaseInfo = $this->backupService->getDatabaseInfo();
        $mysqldumpAvailable = $this->backupService->checkMysqlDumpAvailable();

        return view('master.database-backup.index', compact('backups', 'databaseInfo', 'mysqldumpAvailable'));
    }

    /**
     * Create new backup
     */
    public function create(Request $request)
    {
        try {
            $request->validate([
                'description' => 'nullable|string|max:255'
            ]);

            $result = $this->backupService->createBackup($request->description);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'backup' => $result['metadata'] ?? null
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Backup creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore from backup
     */
    public function restore(Request $request)
    {
        try {
            $request->validate([
                'filename' => 'required|string'
            ]);

            // Additional security check
            if (!auth()->user()->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang dapat melakukan restore database'
                ], 403);
            }

            $result = $this->backupService->restoreBackup($request->filename);

            if ($result['success']) {
                // Log the restore action
                Log::warning('Database restored by user: ' . auth()->user()->name . ' from backup: ' . $request->filename);

                return response()->json([
                    'success' => true,
                    'message' => $result['message']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Backup restore failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat restore: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete backup
     */
    public function delete(Request $request)
    {
        try {
            $request->validate([
                'filename' => 'required|string'
            ]);

            $result = $this->backupService->deleteBackup($request->filename);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Backup deletion failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download backup
     */
    public function download(Request $request)
    {
        try {
            $request->validate([
                'filename' => 'required|string'
            ]);

            $response = $this->backupService->downloadBackup($request->filename);

            if ($response) {
                return $response;
            } else {
                return redirect()->back()->with('error', 'File backup tidak ditemukan.');
            }

        } catch (\Exception $e) {
            Log::error('Backup download failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Terjadi kesalahan saat download backup.');
        }
    }

    /**
     * Upload and restore backup
     */
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'backup_file' => 'required|file|mimes:sql|max:102400' // Max 100MB
            ]);

            // Additional security check
            if (!auth()->user()->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang dapat melakukan upload dan restore database'
                ], 403);
            }

            $file = $request->file('backup_file');
            $filename = 'uploaded_' . time() . '_' . $file->getClientOriginalName();
            
            // Store uploaded file
            $path = $file->storeAs('backups/database', $filename, 'local');

            if (!$path) {
                throw new \Exception('Gagal menyimpan file backup');
            }

            // Restore from uploaded file
            $result = $this->backupService->restoreBackup($filename);

            if ($result['success']) {
                // Log the restore action
                Log::warning('Database restored from uploaded file by user: ' . auth()->user()->name . ' file: ' . $filename);

                return response()->json([
                    'success' => true,
                    'message' => 'File berhasil diupload dan database berhasil direstore'
                ]);
            } else {
                // Delete uploaded file if restore failed
                $this->backupService->deleteBackup($filename);

                return response()->json([
                    'success' => false,
                    'message' => 'Upload berhasil tetapi restore gagal: ' . $result['message']
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Backup upload failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat upload backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get backups list (AJAX)
     */
    public function list()
    {
        try {
            $backups = $this->backupService->getBackupsList();
            $databaseInfo = $this->backupService->getDatabaseInfo();

            return response()->json([
                'success' => true,
                'backups' => $backups,
                'database_info' => $databaseInfo
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get backups list: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar backup'
            ], 500);
        }
    }
}
