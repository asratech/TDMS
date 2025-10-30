<?php

namespace App\Exports;

use App\Models\VehicleMaintenance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MaintenanceReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = VehicleMaintenance::with(['vehicle', 'user', 'completedBy', 'branch']);

        // Apply filters
        if (!empty($this->filters['branch_id'])) {
            $query->whereHas('vehicle', function($q) {
                $q->where('branch_id', $this->filters['branch_id']);
            });
        }

        if (!empty($this->filters['vehicle_id'])) {
            $query->where('vehicle_id', $this->filters['vehicle_id']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['type'])) {
            $query->where('type', $this->filters['type']);
        }

        if (!empty($this->filters['priority'])) {
            $query->where('priority', $this->filters['priority']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('scheduled_date', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->whereDate('scheduled_date', '<=', $this->filters['date_to']);
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('maintenance_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('vendor_name', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function($vehicleQuery) use ($search) {
                      $vehicleQuery->where('license_plate', 'like', "%{$search}%");
                  });
            });
        }

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->whereHas('vehicle', function($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
        }

        return $query->orderBy('scheduled_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No. Maintenance',
            'Plat Nomor',
            'Judul Maintenance',
            'Tipe',
            'Prioritas',
            'Status',
            'Tanggal Jadwal',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Estimasi Biaya',
            'Biaya Aktual',
            'Vendor',
            'Kontak Vendor',
            'Deskripsi Masalah',
            'Catatan Perbaikan',
            'Dibuat Oleh',
            'Diselesaikan Oleh',
            'Cabang',
            'Dibuat Pada',
            'Diperbarui Pada'
        ];
    }

    public function map($maintenance): array
    {
        return [
            $maintenance->maintenance_number,
            $maintenance->vehicle->license_plate ?? '-',
            $maintenance->title,
            ucfirst($maintenance->type),
            ucfirst($maintenance->priority),
            ucfirst($maintenance->status),
            $maintenance->scheduled_date ? $maintenance->scheduled_date->format('d/m/Y') : '-',
            $maintenance->start_date ? $maintenance->start_date->format('d/m/Y H:i') : '-',
            $maintenance->completion_date ? $maintenance->completion_date->format('d/m/Y H:i') : '-',
            $maintenance->cost_estimate ? 'Rp ' . number_format($maintenance->cost_estimate, 0, ',', '.') : '-',
            $maintenance->actual_cost ? 'Rp ' . number_format($maintenance->actual_cost, 0, ',', '.') : '-',
            $maintenance->vendor_name ?? '-',
            $maintenance->vendor_contact ?? '-',
            $maintenance->problem_description ?? '-',
            $maintenance->repair_notes ?? '-',
            $maintenance->user->name ?? '-',
            $maintenance->completedBy->name ?? '-',
            $maintenance->vehicle->branch->name ?? '-',
            $maintenance->created_at->format('d/m/Y H:i'),
            $maintenance->updated_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Header row styling
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ],
            // Data rows styling
            'A2:T1000' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC']
                    ]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ]
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // No. Maintenance
            'B' => 15, // Plat Nomor
            'C' => 25, // Judul
            'D' => 12, // Tipe
            'E' => 12, // Prioritas
            'F' => 12, // Status
            'G' => 15, // Tanggal Jadwal
            'H' => 18, // Tanggal Mulai
            'I' => 18, // Tanggal Selesai
            'J' => 18, // Estimasi Biaya
            'K' => 18, // Biaya Aktual
            'L' => 20, // Vendor
            'M' => 18, // Kontak Vendor
            'N' => 30, // Deskripsi Masalah
            'O' => 30, // Catatan Perbaikan
            'P' => 20, // Dibuat Oleh
            'Q' => 20, // Diselesaikan Oleh
            'R' => 20, // Cabang
            'S' => 18, // Dibuat Pada
            'T' => 18, // Diperbarui Pada
        ];
    }

    public function title(): string
    {
        return 'Laporan Maintenance';
    }
}
