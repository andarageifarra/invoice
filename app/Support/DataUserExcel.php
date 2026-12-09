<?php

namespace App\Support;

use App\Models\DataInvoice;
use App\Models\DataLayanan;
use App\Models\DataUser;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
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
        'nama_pelanggan' => 'Nama',
        'blok' => 'Blok',
        'id_user' => 'IDPLG',
        'proyeksi_area' => 'Area',
        'blok_atau_alamat' => 'Blok / Alamat',
        'no_tagihan' => 'No_Tagihan',
        'tgl_tagihan' => 'Tgl Tagihan',
        'periode_tagihan' => 'Periode Tagihan',
        'tgl_jatuh_tempo' => 'TGL JT',
        'deskripsi_periode' => 'Deskripsi',
        'deskripsi_layanan' => 'Layanan',
        'nilai' => 'Nilai',
        'ppn' => 'PPN',
        'harga_sat' => 'Harga Set',
        'terbilang' => 'Terbilang',
    ];

    private const NUMERIC_FIELDS = ['nilai', 'ppn', 'harga_sat', 'harga_khusus'];

    private const REQUIRED_FIELDS = [
        'id_user',
        'nama_pelanggan',
        'no_tagihan',
        'tgl_tagihan',
        'tgl_jatuh_tempo',
        'deskripsi_layanan',
    ];

    public function export(?string $periode = null, ?string $area = null): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Invoice');

        $fields = array_keys(self::COLUMNS);
        $lastColumn = Coordinate::stringFromColumnIndex(count($fields));

        foreach (array_values(self::COLUMNS) as $index => $label) {
            $sheet->setCellValue([$index + 1, 1], $label);
        }

        $row = 2;

        $hasInvoices = DataInvoice::query()->exists();

        if ($hasInvoices) {
            DataInvoice::with('user')
                ->when($periode !== null && $periode !== '', fn ($query) => $query->where('periode', $periode))
                ->when(in_array($area, ['Celeste', 'Cijambe', 'Retail'], true), function ($query) use ($area) {
                    $query->whereHas('user', fn ($userQuery) => $userQuery->where('proyeksi_area', $area));
                })
                ->orderBy('no_tagihan')
                ->chunk(500, function ($invoices) use (&$row, $sheet, $fields) {
                    foreach ($invoices as $invoice) {
                        foreach ($fields as $index => $field) {
                            $value = $this->exportInvoiceValue($invoice, $field);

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
        } else {
            DataUser::query()
                ->when(in_array($area, ['Celeste', 'Cijambe', 'Retail'], true), fn ($query) => $query->where('proyeksi_area', $area))
                ->orderBy('no_tagihan')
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
        }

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
            'nama_pelanggan' => 28,
            'blok' => 10,
            'id_user' => 22,
            'proyeksi_area' => 14,
            'blok_atau_alamat' => 30,
            'no_tagihan' => 22,
            'tgl_tagihan' => 20,
            'periode_tagihan' => 18,
            'tgl_jatuh_tempo' => 20,
            'deskripsi_periode' => 22,
            'deskripsi_layanan' => 26,
            'nilai' => 14,
            'ppn' => 14,
            'harga_sat' => 16,
            'terbilang' => 36,
        ];

        foreach ($fields as $index => $field) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index + 1))
                ->setWidth($widths[$field] ?? 18);
        }

        foreach (['nilai', 'ppn', 'harga_sat'] as $field) {
            $letter = $this->columnLetter($field);
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('#,##0');
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        foreach (['tgl_tagihan', 'periode_tagihan', 'tgl_jatuh_tempo', 'blok', 'proyeksi_area'] as $field) {
            $letter = $this->columnLetter($field);
            $sheet->getStyle("{$letter}2:{$letter}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        foreach (['nama_pelanggan', 'blok_atau_alamat', 'deskripsi_layanan', 'terbilang'] as $field) {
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
     * @return array{created: int, updated: int, skipped: int, settled: int, errors: array<int, string>}
     */
    public function import(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        ['headerRow' => $headerRow, 'map' => $headerMap] = $this->findHeaderMap($sheet, $highestRow, $highestColumnIndex);
        $missing = array_diff(self::REQUIRED_FIELDS, array_keys($headerMap));

        if ($missing !== []) {
            $labels = array_map(fn (string $field) => self::COLUMNS[$field], $missing);
            $spreadsheet->disconnectWorksheets();

            return [
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'settled' => 0,
                'errors' => ['Header tidak lengkap: '.implode(', ', $labels).'.'],
            ];
        }

        $layananList = DataLayanan::query()->get(['kode_layanan', 'nama_layanan', 'kategori_produk']);
        $layananByName = [];

        foreach ($layananList as $item) {
            $layananByName[strtolower(trim($item->nama_layanan))] = $item->kode_layanan;
            $layananByName[strtolower(trim($item->kode_layanan))] = $item->kode_layanan;
        }

        $layananCodes = $layananList->pluck('kode_layanan')->all();

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $settled = 0;
        $errors = [];
        $seenIds = [];
        $applicationDate = ApplicationDate::today();
        $applicationPeriod = $applicationDate->format('Y-m');

        for ($row = $headerRow + 1; $row <= $highestRow; $row++) {
            $data = [];

            foreach ($headerMap as $field => $column) {
                $data[$field] = $this->readCellValue($sheet->getCell([$column, $row]));
            }

            $data += [
                'kode_layanan' => null,
                'proyeksi_area' => null,
                'blok' => null,
                'alamat' => null,
                'blok_atau_alamat' => null,
                'no_kontak' => null,
                'email' => null,
                'terbilang' => null,
                'harga_khusus' => null,
                'status_user' => null,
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

            if (($data['kode_layanan'] ?? '') === '') {
                $layananKey = strtolower(trim((string) ($data['deskripsi_layanan'] ?? '')));
                $data['kode_layanan'] = $layananByName[$layananKey] ?? $existing?->kode_layanan;
            }

            if (! array_key_exists('no_kontak', $headerMap) || ($data['no_kontak'] ?? '') === '') {
                $data['no_kontak'] = $existing?->no_kontak ?? '-';
            }

            if (! array_key_exists('email', $headerMap) && $existing) {
                $data['email'] = $existing->email;
            }

            if (! array_key_exists('harga_khusus', $headerMap) && $existing) {
                $data['harga_khusus'] = $existing->harga_khusus;
            }

            if (! array_key_exists('status_user', $headerMap) || ($data['status_user'] ?? '') === '') {
                $data['status_user'] = $existing?->status_user ?? 'aktif';
            }

            $noTagihanOwner = DataUser::query()
                ->where('no_tagihan', $data['no_tagihan'] ?? '')
                ->first();

            if ($noTagihanOwner && $noTagihanOwner->id_user !== $idUser) {
                $skipped++;
                $errors[] = "Baris {$row}: No tagihan {$data['no_tagihan']} sudah dipakai pelanggan lain.";

                continue;
            }

            $proyeksiArea = $data['proyeksi_area'] ?? null;

            $validator = Validator::make($data, [
                'id_user' => ['required', 'string', 'max:50'],
                'kode_layanan' => ['nullable', 'string', 'max:50', Rule::in($layananCodes)],
                'nama_pelanggan' => ['required', 'string', 'max:150'],
                'proyeksi_area' => ['required', 'in:Cijambe,Retail,Celeste'],
                'blok' => [Rule::requiredIf(fn () => DataUser::areaRequiresBlok($proyeksiArea)), 'nullable', 'string', 'max:50'],
                'alamat' => [Rule::requiredIf(fn () => $proyeksiArea === 'Retail'), 'nullable', 'string', 'max:255'],
                'no_kontak' => ['required', 'string', 'max:25'],
                'email' => ['nullable', 'email', 'max:150'],
                'no_tagihan' => ['required', 'string', 'max:50'],
                'tgl_tagihan' => ['required', 'date'],
                'tgl_jatuh_tempo' => ['required', 'date', 'after_or_equal:tgl_tagihan'],
                'deskripsi_layanan' => ['required', 'string', 'max:255'],
                'nilai' => ['nullable', 'numeric', 'min:0'],
                'ppn' => ['nullable', 'numeric', 'min:0'],
                'harga_sat' => ['nullable', 'numeric', 'min:0'],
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
                $wasSettled = DB::transaction(function () use ($existing, $payload, $applicationDate, $applicationPeriod): bool {
                    if ($existing) {
                        $existing->update($payload);
                        $savedUser = $existing->fresh();
                    } else {
                        $savedUser = DataUser::create($payload);
                    }

                    $savedUser->syncItems([[
                        'kategori_layanan' => $savedUser->kategori_layanan,
                        'kecepatan' => $savedUser->kecepatan,
                        'deskripsi_layanan' => $savedUser->nama_layanan_tampil !== '-' ? $savedUser->nama_layanan_tampil : 'Layanan Internet',
                        'kuantiti' => 1,
                        'harga_satuan' => (float) ($savedUser->harga_sat ?? 0),
                    ]]);

                    DataInvoice::syncFromUser($savedUser->fresh('items'));

                    $invoice = DataInvoice::query()
                        ->where('no_tagihan', $savedUser->no_tagihan)
                        ->firstOrFail();

                    if ($invoice->periode < $applicationPeriod && $invoice->status_pembayaran !== 'lunas') {
                        $invoice->update([
                            'status_pembayaran' => 'lunas',
                            'tgl_bayar' => $applicationDate->toDateString(),
                        ]);

                        return true;
                    }

                    return false;
                });

                if ($wasSettled) {
                    $settled++;
                }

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
            'settled' => $settled,
            'errors' => $errors,
        ];
    }

    private function exportInvoiceValue(DataInvoice $invoice, string $field): mixed
    {
        $user = $invoice->user;

        return match ($field) {
            'nama_pelanggan' => $user?->nama_pelanggan ?? '',
            'blok' => $user?->blok ?: '-',
            'id_user' => $invoice->id_user,
            'proyeksi_area' => $user?->proyeksi_area ?? '',
            'blok_atau_alamat' => $user?->proyeksi_area === 'Retail'
                ? ($user->alamat_lengkap ?: '-')
                : ($user?->blok ?: '-'),
            'no_tagihan' => $invoice->no_tagihan,
            'tgl_tagihan' => $invoice->tgl_tagihan_formatted,
            'periode_tagihan' => $invoice->periode_label,
            'tgl_jatuh_tempo' => $invoice->tgl_jatuh_tempo_formatted,
            'deskripsi_periode' => $invoice->tgl_tagihan ? 'NET '.strtoupper($invoice->tgl_tagihan->format('F Y')) : ($invoice->periode_label !== '' ? 'NET '.strtoupper($invoice->periode_label) : ''),
            'deskripsi_layanan' => $invoice->deskripsi_layanan ?: ($user?->nama_layanan_tampil ?? ''),
            'nilai' => $invoice->nilai !== null ? (float) $invoice->nilai : null,
            'ppn' => $invoice->ppn !== null ? (float) $invoice->ppn : null,
            'harga_sat' => $invoice->harga_sat !== null ? (float) $invoice->harga_sat : null,
            'terbilang' => $invoice->terbilang,
            default => $invoice->{$field} ?? $user?->{$field},
        };
    }

    private function exportValue(DataUser $user, string $field): mixed
    {
        return match ($field) {
            'blok' => $user->blok ?: '-',
            'blok_atau_alamat' => $user->proyeksi_area === 'Retail'
                ? ($user->alamat_lengkap ?: '-')
                : ($user->blok ?: '-'),
            'tgl_tagihan' => $user->tgl_tagihan_formatted,
            'periode_tagihan' => $user->periode_tagihan,
            'tgl_jatuh_tempo' => $user->tgl_jatuh_tempo_formatted,
            'deskripsi_periode' => $user->tgl_tagihan ? 'NET '.strtoupper($user->tgl_tagihan->format('F Y')) : '',
            'deskripsi_layanan' => $user->deskripsi_layanan ?: ($user->layanan?->nama_layanan ?? ''),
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
     * @return array{headerRow: int, map: array<string, int>}
     */
    private function findHeaderMap(Worksheet $sheet, int $highestRow, int $highestColumnIndex): array
    {
        $maxScanRow = min(5, max(1, $highestRow));
        $firstMap = [];

        for ($row = 1; $row <= $maxScanRow; $row++) {
            $map = $this->headerMap($sheet, $highestColumnIndex, $row);

            if ($row === 1) {
                $firstMap = $map;
            }

            if (array_diff(self::REQUIRED_FIELDS, array_keys($map)) === []) {
                return ['headerRow' => $row, 'map' => $map];
            }
        }

        return ['headerRow' => 1, 'map' => $firstMap];
    }

    /**
     * @return array<string, int>
     */
    private function headerMap(Worksheet $sheet, int $highestColumnIndex, int $headerRow = 1): array
    {
        $map = [];

        for ($column = 1; $column <= $highestColumnIndex; $column++) {
            $header = trim((string) $sheet->getCell([$column, $headerRow])->getValue());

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
                'ID User' => 'id_user',
                'ID_PLG' => 'id_user',
                'ID PLG' => 'id_user',
                'ID Pelanggan' => 'id_user',
                'Nama Pelanggan' => 'nama_pelanggan',
                'Kode' => 'kode_layanan',
                'Kode Layanan' => 'kode_layanan',
                'Paket Layanan' => 'kode_layanan',
                'Proyeksi Area' => 'proyeksi_area',
                'Alamat' => 'alamat',
                'BLOK atau alamat jika retail' => 'blok_atau_alamat',
                'No Kontak' => 'no_kontak',
                'Kontak' => 'no_kontak',
                'No HP' => 'no_kontak',
                'WhatsApp' => 'no_kontak',
                'Email' => 'email',
                'No Tagihan' => 'no_tagihan',
                'Nomor Tagihan' => 'no_tagihan',
                'Tanggal Tagihan' => 'tgl_tagihan',
                'Tgl JT' => 'tgl_jatuh_tempo',
                'Tanggal Jatuh Tempo' => 'tgl_jatuh_tempo',
                'Deskripsi Layanan' => 'deskripsi_layanan',
                'Nilai (DPP)' => 'nilai',
                'DPP' => 'nilai',
                'Harga Sat (Total)' => 'harga_sat',
                'Harga Satuan' => 'harga_sat',
                'Harga Total' => 'harga_sat',
                'Harga SET' => 'harga_sat',
                'Harga Khusus' => 'harga_khusus',
                'Status User' => 'status_user',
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
        foreach (['id_user', 'kode_layanan', 'nama_pelanggan', 'proyeksi_area', 'blok', 'alamat', 'blok_atau_alamat', 'no_kontak', 'email', 'no_tagihan', 'deskripsi_layanan', 'terbilang', 'status_user'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = trim((string) $data[$field]);
            }
        }

        if (($data['blok'] ?? '') === '-') {
            $data['blok'] = '';
        }

        if (($data['proyeksi_area'] ?? '') === '' && isset($data['alamat'])) {
            $parsedArea = DataUser::parseAreaFromText($data['alamat']);

            if ($parsedArea !== null) {
                $data['proyeksi_area'] = $parsedArea;
            }
        }

        if (isset($data['proyeksi_area']) && $data['proyeksi_area'] !== '') {
            $data['proyeksi_area'] = ucfirst(strtolower($data['proyeksi_area']));
        }

        $blokAtauAlamat = $data['blok_atau_alamat'] ?? '';

        if ($blokAtauAlamat !== '' && $blokAtauAlamat !== '-') {
            if (($data['proyeksi_area'] ?? '') === 'Retail' && ($data['alamat'] ?? '') === '') {
                $data['alamat'] = $blokAtauAlamat;
            } elseif (DataUser::areaRequiresBlok($data['proyeksi_area'] ?? null) && ($data['blok'] ?? '') === '') {
                $data['blok'] = $blokAtauAlamat;
            }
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
        } elseif (preg_match('/^\d{1,3}(?:\.\d{3})+$/', $value)) {
            $value = str_replace('.', '', $value);
        } elseif (substr_count($value, '.') > 1) {
            $value = str_replace('.', '', $value);
        }

        return is_numeric($value) ? (float) $value : $value;
    }

    private function readCellValue(Cell $cell): mixed
    {
        $value = $cell->getValue();

        if (is_string($value) && str_starts_with($value, '=')) {
            try {
                $calculated = $cell->getCalculatedValue();

                if ($calculated !== null && ! str_starts_with((string) $calculated, '#')) {
                    return $calculated;
                }
            } catch (\Throwable) {
            }

            $cached = $cell->getOldCalculatedValue();

            return ($cached !== null && ! str_starts_with((string) $cached, '#')) ? $cached : null;
        }

        return $value;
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

        $value = $this->translateIndonesianMonth(trim((string) $value));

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

    private function translateIndonesianMonth(string $value): string
    {
        return str_ireplace(
            [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
            ],
            [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December',
            ],
            $value,
        );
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
            'proyeksi_area.required' => 'Area wajib diisi.',
            'proyeksi_area.in' => 'Area harus salah satu dari Cijambe, Retail, atau Celeste.',
            'blok.required' => 'Blok wajib diisi untuk area perumahan (Cijambe / Celeste).',
            'blok.max' => 'Blok maksimal 50 karakter.',
            'alamat.required' => 'Alamat wajib diisi untuk pelanggan Retail.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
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

        return DataUser::normalizeBillingAttributes($data);
    }
}
