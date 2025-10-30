<?php

namespace App\Exports;

use App\Models\LoanRequest;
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

class ReturnReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = LoanRequest::with(['vehicle', 'user', 'branch', 'approver'])
                           ->where('status', 'returned');

        // Apply filters
        if (!empty($this->filters['branch_id'])) {
            $query->where('branch_id', $this->filters['branch_id']);
        }

        if (!empty($this->filters['vehicle_id'])) {
            $query->where('vehicle_id', $this->filters['vehicle_id']);
        }

        if (!empty($this->filters['user_id'])) {
            $query->where('user_id', $this->filters['user_id']);
        }

        if (!empty($this->filters['vehicle_condition'])) {
            $query->where('vehicle_condition', $this->filters['vehicle_condition']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('actual_return_date', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->whereDate('actual_return_date', '<=', $this->filters['date_to']);
        }

        if (!empty($this->filters['loan_date_from'])) {
            $query->whereDate('loan_date', '>=', $this->filters['loan_date_from']);
        }

        if (!empty($this->filters['loan_date_to'])) {
            $query->whereDate('loan_date', '<=', $this->filters['loan_date_to']);
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
                  ->orWhere('return_notes', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function($vehicleQuery) use ($search) {
                      $vehicleQuery->where('license_plate', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Role-based filtering
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isHolding()) {
            $query->where('branch_id', $user->branch_id);
        }

        return $query->orderBy('actual_return_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No. Peminjaman',
            'Plat Nomor',
            'Nama Peminjam',
            'Cabang',
            'Tujuan Peminjaman',
            'Tanggal Pinjam',
            'Tanggal Kembali Rencana',
            'Tanggal Kembali Aktual',
            'Status Keterlambatan',
            'Durasi Peminjaman (Hari)',
            'Kondisi Kembali',
            'Jarak Tempuh (KM)',
            'Catatan Pengembalian',
            'Disetujui Oleh',
            'Tanggal Disetujui',
            'Dibuat Pada',
            'Diperbarui Pada'
        ];
    }

    public function map($return): array
    {
        $loanDuration = $return->actual_return_date && $return->loan_date
            ? $return->actual_return_date->diffInDays($return->loan_date)
            : 0;

        $isLate = $return->actual_return_date && $return->return_date
            ? $return->actual_return_date->gt($return->return_date)
            : false;

        return [
            $return->loan_number,
            $return->vehicle->license_plate ?? '-',
            $return->user->name ?? '-',
            $return->branch->name ?? '-',
            $return->purpose ?? '-',
            $return->loan_date ? $return->loan_date->format('d/m/Y') : '-',
            $return->return_date ? $return->return_date->format('d/m/Y') : '-',
            $return->actual_return_date ? $return->actual_return_date->format('d/m/Y H:i') : '-',
            $isLate ? 'Terlambat' : 'Tepat Waktu',
            $loanDuration,
            $this->getConditionText($return->vehicle_condition),
            $return->distance_traveled ?? 0,
            $return->return_notes ?? '-',
            $return->approver->name ?? '-',
            $return->approved_at ? $return->approved_at->format('d/m/Y H:i') : '-',
            $return->created_at->format('d/m/Y H:i'),
            $return->updated_at->format('d/m/Y H:i')
        ];
    }

    private function getConditionText($condition)
    {
        return match($condition) {
            'good' => 'Baik',
            'damaged' => 'Rusak',
            'needs_repair' => 'Perlu Perbaikan',
            default => '-'
        };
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
                    'startColor' => ['rgb' => '28A745']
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
            'A2:Q1000' => [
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
            'A' => 20, // No. Peminjaman
            'B' => 15, // Plat Nomor
            'C' => 20, // Nama Peminjam
            'D' => 20, // Cabang
            'E' => 25, // Tujuan Peminjaman
            'F' => 15, // Tanggal Pinjam
            'G' => 18, // Tanggal Kembali Rencana
            'H' => 18, // Tanggal Kembali Aktual
            'I' => 18, // Status Keterlambatan
            'J' => 20, // Durasi Peminjaman
            'K' => 18, // Kondisi Kembali
            'L' => 15, // Jarak Tempuh
            'M' => 30, // Catatan Pengembalian
            'N' => 20, // Disetujui Oleh
            'O' => 18, // Tanggal Disetujui
            'P' => 18, // Dibuat Pada
            'Q' => 18, // Diperbarui Pada
        ];
    }

    public function title(): string
    {
        return 'Laporan Pengembalian';
    }
}
