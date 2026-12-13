<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(protected $registrations, protected array $filters = []) {}

    public function collection()
    {
        return $this->registrations;
    }

    public function headings(): array
    {
        return [
            'No. Registrasi',
            'Tanggal',
            'Pasien',
            'No. RM',
            'Dokter',
            'Poliklinik',
            'Jenis Pasien',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->no_registrasi,
            $row->tanggal_kunjungan->format('d/m/Y'),
            $row->patient->nama_lengkap ?? '-',
            $row->patient->no_rm ?? '-',
            $row->doctor->user->name ?? '-',
            $row->poliklinik->nama ?? '-',
            strtoupper($row->jenis_pasien),
            ucfirst($row->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '3b82f6']]],
        ];
    }
}