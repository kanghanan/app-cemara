<?php

namespace App\Exports;

use App\Models\Notulen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NotulenBulananExport implements FromCollection, WithHeadings
{
    protected $bulan;

    public function __construct($bulan)
    {
        $this->bulan = $bulan;
    }

    public function collection()
    {
        return Notulen::with('user')
            ->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$this->bulan])
            ->get()
            ->map(function ($n) {
                return [
                    $n->tanggal,
                    $n->tema_rapat,
                    $n->jenis_rapat,
                    $n->pemimpin_rapat,
                    $n->user->seksi ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tema Rapat', 'Jenis Rapat', 'Pemimpin', 'Seksi'];
    }
}