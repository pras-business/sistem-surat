<?php

namespace App\Imports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class PendudukImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        // Skip baris kalau NIK kosong
        if (empty($row['nik'])) {
            return null;
        }

        $nik = (string) $row['nik'];
        $nikHash = hash('sha256', $nik);

        // Skip kalau NIK sudah ada
        if (Penduduk::where('nik_hash', $nikHash)->exists()) {
            return null;
        }

        return new Penduduk([
            'nik'           => $nik,
            'nik_hash'      => $nikHash,
            'nama'          => $row['nama'] ?? '',
            'tempat_lahir'  => $row['tempat_lahir'] ?? '',
            'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'] ?? 'L',
            'alamat'        => $row['alamat'] ?? '',
            'rt_rw'         => $row['rt_rw'] ?? null,
            'agama'         => $row['agama'] ?? '',
            'pekerjaan'     => $row['pekerjaan'] ?? null,
            'status_kawin'  => $row['status_kawin'] ?? '',
        ]);
    }
}
