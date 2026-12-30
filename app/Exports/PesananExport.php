<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PesananExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private Collection $data)
    {
    }

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['Kode', 'Tanggal', 'Customer', 'Tipe', 'Metode', 'Area', 'Alamat', 'Jenis Bahan', 'Berat (kg)', 'Taksiran Nilai (Rp)', 'Status'];
    }

    public function map($p): array
    {
        return [
            $p->kode,
            $p->created_at->format('d/m/Y H:i'),
            $p->nama_customer,
            $p->tipe_customer,
            $p->metode,
            $p->area,
            $p->alamat,
            $p->jenis_bahan,
            $p->berat,
            $p->estimasi_nilai,
            ucfirst($p->status),
        ];
    }
}
