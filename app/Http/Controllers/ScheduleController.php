<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Schedule;
use App\Services\SchedulerService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // Menampilkan halaman utama jadwal bulanan (dashboard.blade.php)
    public function index(Request $request, SchedulerService $scheduler)
    {
        $scheduler->generateBaseSchedule();

        $month = $request->input('month', '2026-07');
        
        // Ambil seluruh jadwal untuk dropdown filter bulan
        $allSchedules = Schedule::orderBy('date', 'asc')->get();

        $schedulesByMonth = $allSchedules->groupBy(function ($item) {
            return Carbon::parse($item->date)->locale('id')->translatedFormat('F Y');
        });

        // KUNCI PERBAIKAN: Ambil jadwal KHUSUS bulan yang dipilih agar tabel tidak kosong
        $schedules = Schedule::where('date', 'like', $month . '-%')->orderBy('date', 'asc')->get();
        
        // Ambil seluruh pegawai tanpa filter agar nama di tabel selalu muncul
        $employees = Employee::all()->keyBy('id');

        return view('dashboard', compact('schedules', 'schedulesByMonth', 'month', 'employees'));
    }

    // Mereset ulang seluruh jadwal ke pola awal
    public function reset(SchedulerService $scheduler)
    {
        Schedule::truncate();
        $scheduler->generateBaseSchedule();

        return redirect()->back()->with('success', 'Jadwal berhasil direset ke pola awal!');
    }

    // Menambah jadwal 1 tahun ke depan (+1 Tahun)
    public function extend(SchedulerService $scheduler)
    {
        $scheduler->extendSchedule();

        return redirect()->back()->with('success', 'Jadwal berhasil diperpanjang 1 tahun ke depan!');
    }

    // Menyimpan perubahan jadwal manual (geser/edit nama di tabel dashboard)
    public function updateManual(Request $request)
    {
        $schedules = $request->input('schedules', []);

        foreach ($schedules as $date => $shifts) {
            Schedule::where('date', $date)->update([
                'kantorPagi'   => json_encode($shifts['KP'] ?? $shifts['kantorPagi'] ?? []),
                'kantorMalam'  => json_encode($shifts['KM'] ?? $shifts['kantorMalam'] ?? []),
                'pendawaPagi'  => json_encode($shifts['PP'] ?? $shifts['pendawaPagi'] ?? []),
                'pendawaMalam' => json_encode($shifts['PM'] ?? $shifts['pendawaMalam'] ?? []),
                'kentenMalam'  => json_encode($shifts['KenM'] ?? $shifts['kentenMalam'] ?? []),
                'libur'        => json_encode($shifts['L'] ?? $shifts['libur'] ?? []),
                'updated_at'   => now()
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'Jadwal manual berhasil disimpan!']);
    }

    // Menampilkan halaman rekapitulasi penugasan pegawai bulanan
    public function rekap(Request $request)
    {
        $month = $request->input('month', '2026-10'); 
        
        $employees = Employee::orderBy('name', 'asc')->get();

        $summary = [];
        foreach ($employees as $emp) {
            $summary[$emp->id] = [
                'name' => $emp->name,
                'kantor' => 0,
                'pendawa' => 0,
                'kenten' => 0,
                'total_kerja' => 0,
                'total_libur' => 0,
            ];
        }

        $schedules = Schedule::where('date', 'like', $month . '-%')->get();

        foreach ($schedules as $sched) {
            $kp   = json_decode($sched->kantorPagi, true) ?: [];
            $km   = json_decode($sched->kantorMalam, true) ?: [];
            $pp   = json_decode($sched->pendawaPagi, true) ?: [];
            $pm   = json_decode($sched->pendawaMalam, true) ?: [];
            $kenm = json_decode($sched->kentenMalam, true) ?: [];
            $lib  = json_decode($sched->libur, true) ?: [];

            // Hitung Kantor (Pagi + Malam)
            foreach (array_merge($kp, $km) as $id) {
                if (isset($summary[$id])) {
                    $summary[$id]['kantor']++;
                    $summary[$id]['total_kerja']++;
                }
            }

            // Hitung Pendawa (Pagi + Malam)
            foreach (array_merge($pp, $pm) as $id) {
                if (isset($summary[$id])) {
                    $summary[$id]['pendawa']++;
                    $summary[$id]['total_kerja']++;
                }
            }

            // Hitung Kenten Malam
            foreach ($kenm as $id) {
                if (isset($summary[$id])) {
                    $summary[$id]['kenten']++;
                    $summary[$id]['total_kerja']++;
                }
            }

            // Hitung Libur
            foreach ($lib as $id) {
                if (isset($summary[$id])) {
                    $summary[$id]['total_libur']++;
                }
            }
        }

        return view('schedules.rekap', compact('summary', 'month'));
    }
}