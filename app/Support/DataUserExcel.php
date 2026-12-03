<?php

namespace App\Support;

use App\Models\DataLayanan;
use App\Models\DataUser;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DataUserExcel
{
    public const COLUMNS = [
        'id_user' => 'ID User',
        'kode_layanan' => 'Kode Layanan',
        'nama_pelanggan' => 'Nama Pelanggan',
        'blok' => 'Blok',
        'alamat' => 'Alamat',
        'no_kontak' => 'No Kontak',
        'email' => 'Email',
        'no_tagihan' => 'No Tagihan',
        'tgl_tagihan' => 'Tgl Tagihan',
        'tgl_jatuh_tempo' => 'Tgl Jatuh Tempo',
        'deskripsi_layanan' => 'Deskripsi Layanan',
        'nilai' => 'Nilai (DPP)',
        'ppn' => 'PPN',
        'harga_sat' => 'Harga Sat (Total)',
        'terbilang' => 'Terbilang',
        'harga_khusus' => 'Harga Khusus',
        'status_user' => 'Status User',
    ];

    private const NUMERIC_FIELDS = ['nilai', 'ppn', 'harga_sat', 'harga_khusus'];

    private const REQUIRED_FIELDS = [
        'id_user',
        'kode_layanan',
        'nama_pelanggan',
        'blok',
        'alamat',
        'no_kontak',
        'no_tagihan',
        'tgl_tagihan',
        'tgl_jatuh_tempo',
        'deskripsi_layanan',
        'nilai',
        'ppn',
        'harga_sat',
        'status_user',
    ];

    public function export(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data User');

        $fields = array_keys(self::COLUMNS);
        $lastColumn = Coordinate::stringFromColumnIndex(count($fields));

        foreach (array_values(self::COLUMNS) as $index => $label) {
            $sheet->setCellValue([$index + 1, 1], $label);
        }

        $row = 2;

        DataUser::query()
            ->orderBy('nama_pelanggan')
            ->chunk(500, function ($users) use (&$row, $sheet, $fields) {
                foreach ($users as $user) {
                    foreach ($fields as $index => $field) {
                        $value = $this->exportValue($user, $field);

                        if (in_array($field, self::NUMERIC_FIELDS, true)) {
                            $sheet->setCellValue([$index + 1, $row], $value);
                        } else {
                            $sheet->setCellValueExplicit(
                                [$index + 1, $row],
                                $value === null ? '' : (string) $value,
                                DataType::TYPE_STRING
                            );
                        }
                    }

                    $row++;
                }
            });

        $lastRow = max(1, $row - 1);

        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $widths = [
            'id_user' => 22,
            'kode_layanan' => 16,
            'nama_pelanggan' => 28,
            'blok' => 10,
            'alamat' => 16,
            'no_kontak' => 16,
            'email' => 26,
            'no_tagihan' => 22,
            'tgl_tagihan' => 14,
            'tgl_jatuh_tempo' => 16,
            'deskripsi_layanan' => 28,
            'nilai' => 14,
            'ppn' => 14,
            'harga_sat' => 16,
            'terbilang' => 34,
            'harga_khusus' => 16,
            'status_user' => 14,
        ];

        foreach ($fields as $index => $field) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index + 1))
                ->setWidth($widths[$field] ?? 18);
        }

        foreach (self::NUMERIC_FIELDS as $field) {
            $letter = $this->columnLetter($field);
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('#,##0');
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        foreach (['tgl_tagihan', 'tgl_jatuh_tempo'] as $field) {
            $letter = $this->columnLetter($field);
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        foreach (['blok', 'kode_layanan', 'status_user'] as $field) {
            $letter = $this->columnLetter($field);
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        foreach (['deskripsi_layanan', 'terbilang', 'nama_pelanggan', 'email'] as $field) {
            $letter = $this->columnLetter($field);
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getAlignment()
                ->setWrapText(true);
        }

        $sheet->getRowDimension(1)->setRowHeight(24);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:{$lastColumn}{$lastRow}");

        return $spreadsheet;
    }

    /**
     * @return array{created: int, updated: int, skipped: int, errors: array<int, string>}
     */
    public function import(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $headerMap = $this->headerMap($sheet, $highestColumnIndex);
        $missing = array_diff(self::REQUIRED_FIELDS, array_keys($headerMap));

        if ($missing !== []) {
            $labels = array_map(fn (string $field) => self::COLUMNS[$field], $missing);
            $spreadsheet->disconnectWorksheets();

            return [
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'errors' => ['Header tidak lengkap: '.implode(', ', $labels).'.'],
            ];
        }

        $layananCodes = DataLayanan::query()->pluck('kode_layanan')->all();

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];
        $seenIds = [];

        for ($row = 2; $row <= $highestRow; $row++) {
            $data = [];

            foreach ($headerMap as $field => $column) {
                $data[$field] = $sheet->getCell([$column, $row])->getValue();
            }

            $data += [
                'email' => null,
                'terbilang' => null,
                'harga_khusus' => null,
            ];

            if ($this->isEmptyRow($data)) {
                continue;
            }

            $data = $this->normalizeRow($data);

            $idUser = (string) ($data['id_user'] ?? '');

            if ($idUser === '') {
                $skipped++;
                $errors[] = "Baris {$row}: ID User wajib diisi.";

                continue;
            }

            if (isset($seenIds[$idUser])) {
                $skipped++;
                $errors[] = "Baris {$row}: ID User {$idUser} duplikat di dalam file.";

                continue;
            }

            $seenIds[$idUser] = true;

            $existing = DataUser::query()->where('id_user', $idUser)->first();
            $noTagihanOwner = DataUser::query()
                ->where('no_tagihan', $data['no_tagihan'] ?? '')
                ->first();

            if ($noTagihanOwner && $noTagihanOwner->id_user !== $idUser) {
                $skipped++;
                $errors[] = "Baris {$row}: No tagihan {$data['no_tagihan']} sudah dipakai pelanggan lain.";

                continue;
            }

            $validator = Validator::make($data, [
                'id_user' => ['required', 'string', 'max:50'],
                'kode_layanan' => ['required', 'string', Rule::in($layananCodes)],
                'nama_pelanggan' => ['required', 'string', 'max:150'],
                'blok' => ['required', 'string', 'max:50'],
                'alamat' => ['required', 'in:Cijambe,Retail,Celeste'],
                'no_kontak' => ['required', 'string', 'max:25'],
                'email' => ['nullable', 'email', 'max:150'],
                'no_tagihan' => ['required', 'string', 'max:50'],
                'tgl_tagihan' => ['required', 'date'],
                'tgl_jatuh_tempo' => ['required', 'date', 'after_or_equal:tgl_tagihan'],
                'deskripsi_layanan' => ['required', 'string', 'max:255'],
                'nilai' => ['required', 'numeric', 'min:0'],
                'ppn' => ['required', 'numeric', 'min:0'],
                'harga_sat' => ['required', 'numeric', 'min:0'],
                'terbilang' => ['nullable', 'string', 'max:255'],
                'harga_khusus' => ['nullable', 'numeric', 'min:0'],
                'status_user' => ['required', 'in:aktif,nonaktif'],
            ], $this->validationMessages());

            if ($validator->fails()) {
                $skipped++;
                $errors[] = "Baris {$row}: ".implode(' ', $validator->errors()->all());

                continue;
            }

            $payload = $this->normalizeForSave($validator->validated(), $idUser);

            try {
                DB::transaction(function () use ($existing, $payload) {
                    if ($existing) {
                        $existing->update($payload);
                    } else {
                        DataUser::create($payload);
                    }
                });

                $existing ? $updated++ : $created++;
            } catch (\Throwable $exception) {
                $skipped++;
                $errors[] = "Baris {$row}: Gagal menyimpan data ({$exception->getMessage()}).";
            }
        }

        $spreadsheet->disconnectWorksheets();

        return [
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    private function exportValue(DataUser $user, string $field): mixed
    {
        return match ($field) {
            'tgl_tagihan' => $user->tgl_tagihan?->format('Y-m-d'),
            'tgl_jatuh_tempo' => $user->tgl_jatuh_tempo?->format('Y-m-d'),
            'nilai' => $user->nilai !== null ? (float) $user->nilai : null,
            'ppn' => $user->ppn !== null ? (float) $user->ppn : null,
            'harga_sat' => $user->harga_sat !== null ? (float) $user->harga_sat : null,
            'harga_khusus' => $user->harga_khusus !== null ? (float) $user->harga_khusus : null,
            default => $user->{$field},
        };
    }

    private function columnLetter(string $field): string
    {
        $index = array_search($field, array_keys(self::COLUMNS), true);

        return Coordinate::stringFromColumnIndex($index + 1);
    }

    /**
     * @return array<string, int>
     */
    private function headerMap(Worksheet $sheet, int $highestColumnIndex): array
    {
        $map = [];

        for ($column = 1; $column <= $highestColumnIndex; $column++) {
            $header = trim((string) $sheet->getCell([$column, 1])->getValue());

            if ($header === '') {
                continue;
            }

            $field = $this->mapHeader($header);

            if ($field !== null && ! isset($map[$field])) {
                $map[$field] = $column;
            }
        }

        return $map;
    }

    private function mapHeader(string $header): ?string
    {
        static $map = null;

        if ($map === null) {
            $map = [];

            foreach (self::COLUMNS as $field => $label) {
                $map[$this->normalizeHeader($label)] = $field;
                $map[$this->normalizeHeader($field)] = $field;
            }

            $aliases = [
                'ID_PLG' => 'id_user',
                'ID Pelanggan' => 'id_user',
                'Nama' => 'nama_pelanggan',
                'Kode' => 'kode_layanan',
                'Paket Layanan' => 'kode_layanan',
                'Kontak' => 'no_kontak',
                'No HP' => 'no_kontak',
                'WhatsApp' => 'no_kontak',
                'Nomor Tagihan' => 'no_tagihan',
                'Tanggal Tagihan' => 'tgl_tagihan',
                'Tanggal Jatuh Tempo' => 'tgl_jatuh_tempo',
                'Nilai' => 'nilai',
                'DPP' => 'nilai',
                'Harga Satuan' => 'harga_sat',
                'Harga Total' => 'harga_sat',
                'Harga SET' => 'harga_sat',
                'Status' => 'status_user',
            ];

            foreach ($aliases as $label => $field) {
                $map[$this->normalizeHeader($label)] = $field;
            }
        }

        return $map[$this->normalizeHeader($header)] ?? null;
    }

    private function normalizeHeader(string $header): string
    {
        return (string) preg_replace('/[^a-z0-9]/', '', strtolower($header));
    }

    private function normalizeRow(array $data): array
    {
        foreach (['id_user', 'kode_layanan', 'nama_pelanggan', 'blok', 'alamat', 'no_kontak', 'email', 'no_tagihan', 'deskripsi_layanan', 'terbilang', 'status_user'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = trim((string) $data[$field]);
            }
        }

        if (isset($data['alamat'])) {
            $data['alamat'] = ucfirst(strtolower($data['alamat']));
        }

        if (isset($data['status_user'])) {
            $data['status_user'] = strtolower($data['status_user']);
        }

        foreach (self::NUMERIC_FIELDS as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $this->parseNumber($data[$field]);
            }
        }

        foreach (['tgl_tagihan', 'tgl_jatuh_tempo'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $this->parseDate($data[$field]);
            }
        }

        if (($data['email'] ?? null) === '') {
            $data['email'] = null;
        }

        if (($data['terbilang'] ?? null) === '') {
            $data['terbilang'] = null;
        }

        if (($data['harga_khusus'] ?? null) === '') {
            $data['harga_khusus'] = null;
        }

        return $data;
    }

    private function parseNumber(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_int($value) || is_float($value)) {
            return $value;
        }

        $value = trim((string) $value);
        $value = (string) preg_replace('/[^0-9,.\-]/', '', $value);

        if ($value === '') {
            return null;
        }

        $hasComma = str_contains($value, ',');
        $hasDot = str_contains($value, '.');

        if ($hasComma && $hasDot) {
            if (strrpos($value, ',') > strrpos($value, '.')) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($hasComma) {
            if (preg_match('/,\d{1,2}$/', $value)) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif (substr_count($value, '.') > 1) {
            $value = str_replace('.', '', $value);
        }

        return is_numeric($value) ? (float) $value : $value;
    }

    private function parseDate(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                return $value;
            }
        }

        $value = trim((string) $value);

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'd M Y', 'j F Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);

            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return $value;
        }
    }

    private function validationMessages(): array
    {
        return [
            'id_user.required' => 'ID User wajib diisi.',
            'id_user.max' => 'ID User maksimal 50 karakter.',
            'kode_layanan.required' => 'Paket layanan wajib dipilih.',
            'kode_layanan.in' => 'Kode layanan tidak valid.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 150 karakter.',
            'blok.required' => 'Blok wajib diisi.',
            'blok.max' => 'Blok maksimal 50 karakter.',
            'alamat.required' => 'Alamat wajib dipilih.',
            'alamat.in' => 'Alamat harus salah satu dari Cijambe, Retail, atau Celeste.',
            'no_kontak.required' => 'No kontak wajib diisi.',
            'no_kontak.max' => 'No kontak maksimal 25 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'no_tagihan.required' => 'No tagihan wajib diisi.',
            'no_tagihan.max' => 'No tagihan maksimal 50 karakter.',
            'tgl_tagihan.required' => 'Tanggal tagihan wajib diisi.',
            'tgl_tagihan.date' => 'Tanggal tagihan tidak valid.',
            'tgl_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
            'tgl_jatuh_tempo.date' => 'Tanggal jatuh tempo tidak valid.',
            'tgl_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal tagihan.',
            'deskripsi_layanan.required' => 'Deskripsi layanan wajib diisi.',
            'deskripsi_layanan.max' => 'Deskripsi layanan maksimal 255 karakter.',
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai tidak boleh negatif.',
            'ppn.required' => 'PPN wajib diisi.',
            'ppn.numeric' => 'PPN harus berupa angka.',
            'ppn.min' => 'PPN tidak boleh negatif.',
            'harga_sat.required' => 'Harga satuan wajib diisi.',
            'harga_sat.numeric' => 'Harga satuan harus berupa angka.',
            'harga_sat.min' => 'Harga satuan tidak boleh negatif.',
            'terbilang.max' => 'Terbilang maksimal 255 karakter.',
            'harga_khusus.numeric' => 'Harga khusus harus berupa angka.',
            'harga_khusus.min' => 'Harga khusus tidak boleh negatif.',
            'status_user.required' => 'Status user wajib dipilih.',
            'status_user.in' => 'Status user tidak valid.',
        ];
    }

    private function isEmptyRow(array $data): bool
    {
        foreach ($data as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function normalizeForSave(array $data, string $idUser): array
    {
        $data['id_user'] = $idUser;
        $data['proyeksi_area'] = $data['alamat'];
        $data['blok_alamat'] = trim($data['blok']).' / '.trim($data['alamat']);

        if (($data['harga_khusus'] ?? null) === '' || ($data['harga_khusus'] ?? null) === null) {
            $data['harga_khusus'] = null;
        }

        if (($data['email'] ?? null) === '') {
            $data['email'] = null;
        }

        if (($data['terbilang'] ?? null) === '' || ($data['terbilang'] ?? null) === null) {
            $data['terbilang'] = Terbilang::rupiah($data['harga_sat']);
        }

        return $data;
    }
}
