<?php

namespace App\Exports;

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
use App\Models\Vehicle;
use App\Models\LoanRequest;

class VehicleLoanHistoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $vehicle;
    protected $filters;

    public function __construct(Vehicle $vehicle, array $filters = [])
    {
        $this->vehicle = $vehicle;
        $this->filters = $filters;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = $this->vehicle->loanRequests()->with(['user', 'branch', 'approver']);

        // Apply filters
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('loan_date', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->whereDate('loan_date', '<=', $this->filters['date_to']);
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhere('borrower_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No. Transaksi',
            'Nama Peminjam',
            'ID Karyawan',
            'No. Telepon',
            'Tujuan',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Tanggal Kembali Aktual',
            'Status',
            'KM Awal',
            'KM Akhir',
            'Jarak Tempuh',
            'Cabang',
            'Disetujui Oleh',
            'Tanggal Disetujui',
            'Keterlambatan (Hari)',
            'Dibuat Tanggal'
        ];
    }

    public function map($loanRequest): array
    {
        $isOverdue = $loanRequest->return_date->isPast() && in_array($loanRequest->status, ['approved', 'borrowed']);
        $daysOverdue = $isOverdue ? $loanRequest->return_date->diffInDays(now()) : 0;

        return [
            $loanRequest->transaction_number,
            $loanRequest->borrower_name,
            $loanRequest->employee_id,
            $loanRequest->phone,
            $loanRequest->purpose,
            $loanRequest->loan_date->format('d/m/Y'),
            $loanRequest->return_date->format('d/m/Y'),
            $loanRequest->actual_return_date ? $loanRequest->actual_return_date->format('d/m/Y H:i') : '-',
            $this->getStatusText($loanRequest->status),
            number_format($loanRequest->initial_km),
            $loanRequest->final_km ? number_format($loanRequest->final_km) : '-',
            $loanRequest->distance_traveled ? number_format($loanRequest->distance_traveled) . ' km' : '-',
            $loanRequest->branch->name,
            $loanRequest->approver ? $loanRequest->approver->name : '-',
            $loanRequest->approved_at ? $loanRequest->approved_at->format('d/m/Y H:i') : '-',
            $isOverdue ? $daysOverdue . ' hari' : ($loanRequest->status === 'returned' ? '0 hari' : '-'),
            $loanRequest->created_at->format('d/m/Y H:i')
        ];
    }

    private function getStatusText($status)
    {
        $statusMap = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'borrowed' => 'Dipinjam',
            'returned' => 'Dikembalikan',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan'
        ];

        return $statusMap[$status] ?? ucfirst($status);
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
            'A' => 15, // No. Transaksi
            'B' => 20, // Nama Peminjam
            'C' => 12, // ID Karyawan
            'D' => 15, // No. Telepon
            'E' => 25, // Tujuan
            'F' => 12, // Tanggal Pinjam
            'G' => 12, // Tanggal Kembali
            'H' => 18, // Tanggal Kembali Aktual
            'I' => 12, // Status
            'J' => 10, // KM Awal
            'K' => 10, // KM Akhir
            'L' => 12, // Jarak Tempuh
            'M' => 15, // Cabang
            'N' => 20, // Disetujui Oleh
            'O' => 18, // Tanggal Disetujui
            'P' => 15, // Keterlambatan
            'Q' => 18  // Dibuat Tanggal
        ];
    }

    public function title(): string
    {
        return 'Riwayat Peminjaman - ' . $this->vehicle->license_plate;
    }
}
