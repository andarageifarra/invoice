<?php

namespace App\Http\Controllers;

use App\Models\DataInvoice;
use App\Models\DataUser;
use App\Support\ApplicationDate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'proyeksi_area' => ['nullable', 'in:Cijambe,Retail,Celeste'],
            'periode' => ['nullable', 'date_format:Y-m'],
        ]);

        $applicationDate = ApplicationDate::today();
        $area = $validated['proyeksi_area'] ?? '';
        $periode = $validated['periode'] ?? $applicationDate->format('Y-m');

        $customersByArea = DataUser::query()
            ->where('status_user', 'aktif')
            ->selectRaw('proyeksi_area, COUNT(*) as total')
            ->groupBy('proyeksi_area')
            ->pluck('total', 'proyeksi_area');

        $activeCustomers = $area !== ''
            ? (int) ($customersByArea[$area] ?? 0)
            : (int) $customersByArea->sum();

        $invoiceQuery = DataInvoice::query()
            ->where('periode', $periode)
            ->when($area !== '', function ($query) use ($area) {
                $query->whereHas('user', fn ($userQuery) => $userQuery->where('proyeksi_area', $area));
            });

        $invoiceTotals = (clone $invoiceQuery)
            ->selectRaw('
                COUNT(*) as total,
                COALESCE(SUM(nilai), 0) as total_nilai,
                COALESCE(SUM(harga_sat), 0) as total_dpp,
                COALESCE(SUM(ppn), 0) as total_ppn
            ')
            ->first();

        $paidInvoices = (clone $invoiceQuery)
            ->where('status_pembayaran', 'lunas')
            ->count();

        $unpaidQuery = (clone $invoiceQuery)
            ->where('status_pembayaran', 'belum_lunas');

        $unpaidInvoices = (clone $unpaidQuery)->count();
        $overdueInvoices = (clone $unpaidQuery)
            ->whereDate('tgl_jatuh_tempo', '<', $applicationDate->toDateString())
            ->count();

        $invoices = (clone $invoiceQuery)
            ->with('user.layanan')
            ->orderByDesc('tgl_tagihan')
            ->orderByDesc('id_invoice')
            ->limit(7)
            ->get();

        $availablePeriods = DataInvoice::query()
            ->select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode')
            ->prepend($periode)
            ->unique()
            ->values();

        $schedules = collect(DataUser::BILLING_RULES)
            ->map(function (array $rule, string $scheduleArea) use ($applicationDate) {
                $day = $rule['send_day'];
                $scheduleDate = $applicationDate->copy()->startOfMonth()->day(
                    min($day, $applicationDate->daysInMonth),
                );

                if ($scheduleDate->isBefore($applicationDate)) {
                    $nextMonth = $applicationDate->copy()->addMonthNoOverflow()->startOfMonth();
                    $scheduleDate = $nextMonth->copy()->day(min($day, $nextMonth->daysInMonth));
                }

                return [
                    'area' => $scheduleArea,
                    'date' => $scheduleDate,
                    'label' => $scheduleArea === 'Cijambe' ? 'Akhir bulan / tgl 1' : 'Tgl '.$day,
                    'channel' => str_contains($rule['kanal'], 'WhatsApp') ? 'WhatsApp' : $rule['kanal'],
                ];
            })
            ->values();

        return view('dashboard', [
            'applicationDate' => $applicationDate,
            'area' => $area,
            'periode' => $periode,
            'availablePeriods' => $availablePeriods,
            'customersByArea' => $customersByArea,
            'activeCustomers' => $activeCustomers,
            'invoiceTotals' => $invoiceTotals,
            'paidInvoices' => $paidInvoices,
            'unpaidInvoices' => $unpaidInvoices,
            'overdueInvoices' => $overdueInvoices,
            'invoices' => $invoices,
            'schedules' => $schedules,
        ]);
    }
}
