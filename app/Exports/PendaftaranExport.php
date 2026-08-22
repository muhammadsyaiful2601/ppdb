<?php

namespace App\Exports;

use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PendaftaranExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    private int $no = 0;

    public function __construct(
        private ?string $jenjang     = null,
        private ?string $status      = null,
        private ?string $tahunAjaran = null,
    ) {}

    // ── Query data yang akan diexport ──
    public function query()
    {
        return Pendaftaran::query()
            ->with(['user', 'pembayaran', 'hasilSeleksi', 'dokumens'])
            ->when($this->jenjang,     fn($q) => $q->where('jenjang', $this->jenjang))
            ->when($this->status,      fn($q) => $q->where('status',  $this->status))
            ->when($this->tahunAjaran, fn($q) => $q->where('tahun_ajaran', $this->tahunAjaran))
            ->orderBy('jenjang')
            ->orderBy('created_at');
    }

    // ── Baris header kolom ──
    public function headings(): array
    {
        return [
            'No',
            'No. Pendaftaran',
            'Jenjang',
            'Nama Siswa',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Tempat Lahir',
            'Agama',
            'Alamat Siswa',
            'Nama Ayah',
            'Nama Ibu',
            'No. HP Ortu',
            'Pekerjaan Ayah',
            'Pekerjaan Ibu',
            'Asal Sekolah',
            'Tahun Ajaran',
            'Status',
            'Nilai Seleksi',
            'Keterangan Seleksi',
            'Tanggal Daftar',
        ];
    }

    // ── Mapping data per baris ──
    public function map($row): array
    {
        $this->no++;

        return [
            $this->no,
            $row->nomor_pendaftaran,
            $row->jenjang,
            $row->nama_siswa,
            $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            $row->tanggal_lahir?->format('d/m/Y') ?? '-',
            $row->tempat_lahir ?? '-',
            $row->agama ?? '-',
            $row->alamat ?? '-',
            $row->nama_ayah ?? '-',
            $row->nama_ibu  ?? '-',
            $row->no_hp_ortu ?? '-',
            $row->pekerjaan_ayah ?? '-',
            $row->pekerjaan_ibu  ?? '-',
            $row->asal_sekolah   ?? '-',
            $row->tahun_ajaran,
            match($row->status) {
                'draft'       => 'Draft',
                'submitted'   => 'Terkirim',
                'lulus'       => 'Lulus',
                'tidak_lulus' => 'Tidak Lulus',
                default       => ucfirst($row->status),
            },
            $row->hasilSeleksi?->nilai_total ?? '-',
            $row->hasilSeleksi?->keterangan  ?? '-',
            $row->created_at->format('d/m/Y H:i'),
        ];
    }

    // ── Styling header ──
    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris 1 (header): background hijau, teks putih, tebal, tengah
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size'  => 11,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1a6b3a'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
            ],
            // Freeze baris pertama agar header tetap terlihat saat scroll
            'A1:T1' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'FFFFFF'],
                    ],
                ],
            ],
        ];
    }

    // ── Nama sheet Excel ──
    public function title(): string
    {
        return 'Data Pendaftar PPDB';
    }
}
