<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Schedule;
use Carbon\Carbon;

class SchedulerService
{
    public function generateBaseSchedule()
    {
        if (Schedule::exists()) return;
        $this->buildSchedule(Carbon::create(2026, 7, 1), Carbon::create(2028, 12, 31));
    }

    public function extendSchedule()
    {
        $lastSchedule = Schedule::orderBy('date', 'desc')->first();
        if (!$lastSchedule) {
            $this->generateBaseSchedule();
            return;
        }
        $startDate = Carbon::parse($lastSchedule->date)->addDay();
        $endDate = $startDate->copy()->addYear()->endOfYear(); 
        $this->buildSchedule($startDate, $endDate);
    }

    // Fungsi khusus saat Anda menambah pegawai baru dari halaman admin
    public function rebuildFromDate($startDateStr)
    {
        $startDate = Carbon::parse($startDateStr);
        Schedule::where('date', '>=', $startDate->format('Y-m-d'))->delete();
        
        $endDate = Carbon::create(2028, 12, 31);
        $this->buildSchedule($startDate, $endDate);
    }

    private function buildSchedule($startDate, $endDate)
    {
        // KUNCI PERBAIKAN: Ambil semua pegawai agar tidak gagal generate saat tombol Reset ditekan
        $employees = Employee::all();
        if ($employees->count() === 0) return;

        $getId = function($name) use ($employees) {
            if (!$name) return null;
            $name = str_ireplace('roji', 'fahrozi', $name); 
            $emp = $employees->filter(fn($e) => stripos($e->name, $name) !== false)->first();
            return $emp ? $emp->id : null;
        };

        // ====================================================================
        // DATA HARDCODE BULAN JULI & AGUSTUS (MUTLAK)
        // ====================================================================
        $julyPdf = [
            1 => ['KP'=>['Iwan','Gustav'], 'KM'=>['Arifki','Fahrozi'], 'PP'=>['Yudi'], 'PM'=>['Heriana'], 'KenM'=>['Ronal'], 'L'=>['Erland','Habibi','Edi Gunawan','Nurul','Amaludin']],
            2 => ['KP'=>['Iwan','Gustav'], 'KM'=>['Arifki','Fahrozi'], 'PP'=>['Yudi'], 'PM'=>['Heriana'], 'KenM'=>['Ronal'], 'L'=>['Erland','Habibi','Edi Gunawan','Nurul','Amaludin']],
            3 => ['KP'=>['Erland','Amaludin'], 'KM'=>['Habibi','Gustav'], 'PP'=>['Edi Gunawan'], 'PM'=>['Yudi','Iwan'], 'KenM'=>['Nurul'], 'L'=>['Arifki','Fahrozi','Heriana','Ronal']],
            4 => ['KP'=>['Erland','Amaludin'], 'KM'=>['Habibi','Gustav'], 'PP'=>['Edi Gunawan'], 'PM'=>['Yudi','Iwan'], 'KenM'=>['Nurul'], 'L'=>['Arifki','Fahrozi','Heriana','Ronal']],
            5 => ['KP'=>['Arifki','Ronal'], 'KM'=>['Erland','Amaludin'], 'PP'=>['Heriana'], 'PM'=>['Edi Gunawan'], 'KenM'=>['Fahrozi'], 'L'=>['Habibi','Nurul','Yudi','iwan','Gustav']],
            6 => ['KP'=>['Arifki','Ronal'], 'KM'=>['Erland','Amaludin'], 'PP'=>['Heriana'], 'PM'=>['Edi Gunawan'], 'KenM'=>['Fahrozi'], 'L'=>['Habibi','Nurul','Yudi','iwan','Gustav']],
            7 => ['KP'=>['Habibi','Yudi'], 'KM'=>['Arifki','Ronal'], 'PP'=>['iwan'], 'PM'=>['Heriana'], 'KenM'=>['Gustav'], 'L'=>['Fahrozi','Erland','Amaludin','Edi Gunawan','Nurul']],
            8 => ['KP'=>['Habibi','Yudi'], 'KM'=>['Arifki','Ronal'], 'PP'=>['iwan'], 'PM'=>['Heriana'], 'KenM'=>['Gustav'], 'L'=>['Fahrozi','Erland','Amaludin','Edi Gunawan','Nurul']],
            9 => ['KP'=>['Edi Gunawan','Nurul'], 'KM'=>['Habibi','Yudi'], 'PP'=>['Erland','Amaludin'], 'PM'=>['iwan'], 'KenM'=>['Fahrozi'], 'L'=>['Gustav','Arifki','Heriana','Ronal']],
            10 => ['KP'=>['Edi Gunawan','Nurul'], 'KM'=>['Habibi','Yudi'], 'PP'=>['Erland','Amaludin'], 'PM'=>['iwan'], 'KenM'=>['Fahrozi'], 'L'=>['Gustav','Arifki','Heriana','Ronal']],
            11 => ['KP'=>['Heriana','Ronal'], 'KM'=>['Edi Gunawan','Nurul'], 'PP'=>['Arifki','Gustav'], 'PM'=>['Amaludin'], 'KenM'=>['Erland'], 'L'=>['Habibi','Fahrozi','Yudi','iwan']],
            12 => ['KP'=>['Heriana','Ronal'], 'KM'=>['Edi Gunawan','Nurul'], 'PP'=>['Arifki','Gustav'], 'PM'=>['Amaludin'], 'KenM'=>['Erland'], 'L'=>['Habibi','Fahrozi','Yudi','iwan']],
            13 => ['KP'=>['Fahrozi','Yudi'], 'KM'=>['Heriana','Ronal'], 'PP'=>['iwan'], 'PM'=>['Arifki'], 'KenM'=>['Habibi'], 'L'=>['Amaludin','Erland','Gustav','Edi Gunawan','Nurul']],
            14 => ['KP'=>['Fahrozi','Yudi'], 'KM'=>['Heriana','Ronal'], 'PP'=>['iwan'], 'PM'=>['Arifki'], 'KenM'=>['Habibi'], 'L'=>['Amaludin','Erland','Gustav','Edi Gunawan','Nurul']],
            15 => ['KP'=>['Edi Gunawan','Amaludin'], 'KM'=>['Fahrozi','Yudi'], 'PP'=>['Erland','Nurul'], 'PM'=>['iwan'], 'KenM'=>['Gustav'], 'L'=>['Habibi','Arifki','Heriana','Ronal']],
            16 => ['KP'=>['Edi Gunawan','Amaludin'], 'KM'=>['Fahrozi','Yudi'], 'PP'=>['Erland','Nurul'], 'PM'=>['iwan'], 'KenM'=>['Gustav'], 'L'=>['Habibi','Arifki','Heriana','Ronal']],
            17 => ['KP'=>['Heriana','Ronal'], 'KM'=>['Edi Gunawan','Amaludin'], 'PP'=>['Arifki'], 'PM'=>['Erland','Nurul'], 'KenM'=>['Habibi'], 'L'=>['Fahrozi','Yudi','Gustav','iwan']],
            18 => ['KP'=>['Heriana','Ronal'], 'KM'=>['Edi Gunawan','Amaludin'], 'PP'=>['Arifki'], 'PM'=>['Erland','Nurul'], 'KenM'=>['Habibi'], 'L'=>['Fahrozi','Yudi','Gustav','iwan']],
            19 => ['KP'=>['Fahrozi','Yudi'], 'KM'=>['Heriana','Ronal'], 'PP'=>['iwan'], 'PM'=>['Arifki'], 'KenM'=>['Gustav'], 'L'=>['Habibi','Amaludin','Erland','Edi Gunawan','Nurul']],
            20 => ['KP'=>['Fahrozi','Yudi'], 'KM'=>['Heriana','Ronal'], 'PP'=>['iwan'], 'PM'=>['Arifki'], 'KenM'=>['Gustav'], 'L'=>['Habibi','Amaludin','Erland','Edi Gunawan','Nurul']],
            21 => ['KP'=>['Edi Gunawan','Amaludin'], 'KM'=>['Fahrozi','Yudi'], 'PP'=>['Habibi','Nurul'], 'PM'=>['iwan'], 'KenM'=>['Erland'], 'L'=>['Arifki','Heriana','Gustav','Ronal']],
            22 => ['KP'=>['Edi Gunawan','Amaludin'], 'KM'=>['Fahrozi','Yudi'], 'PP'=>['Habibi','Nurul'], 'PM'=>['iwan'], 'KenM'=>['Erland'], 'L'=>['Arifki','Heriana','Gustav','Ronal']],
            23 => ['KP'=>['Gustav','Ronal'], 'KM'=>['Edi Gunawan','Amaludin'], 'PP'=>['Arifki'], 'PM'=>['Habibi','Nurul'], 'KenM'=>['Heriana'], 'L'=>['Fahrozi','Erland','Yudi','iwan']],
            24 => ['KP'=>['Gustav','Ronal'], 'KM'=>['Edi Gunawan','Amaludin'], 'PP'=>['Arifki'], 'PM'=>['Habibi','Nurul'], 'KenM'=>['Heriana'], 'L'=>['Fahrozi','Erland','Yudi','iwan']],
            25 => ['KP'=>['Fahrozi','Yudi'], 'KM'=>['Gustav','Ronal'], 'PP'=>['iwan'], 'PM'=>['Arifki'], 'KenM'=>['Erland'], 'L'=>['Habibi','Amaludin','Heriana','Edi Gunawan','Nurul']],
            26 => ['KP'=>['Fahrozi','Yudi'], 'KM'=>['Gustav','Ronal'], 'PP'=>['iwan'], 'PM'=>['Arifki'], 'KenM'=>['Erland'], 'L'=>['Habibi','Amaludin','Heriana','Edi Gunawan','Nurul']],
            27 => ['KP'=>['Edi Gunawan','Amaludin'], 'KM'=>['Fahrozi','Yudi'], 'PP'=>['Habibi','Nurul'], 'PM'=>['Iwan'], 'KenM'=>['Heriana'], 'L'=>['Arifki','Erland','Gustav','Ronal']],
            28 => ['KP'=>['Edi Gunawan','Amaludin'], 'KM'=>['Fahrozi','Yudi'], 'PP'=>['Habibi','Nurul'], 'PM'=>['Iwan'], 'KenM'=>['Heriana'], 'L'=>['Arifki','Erland','Gustav','Ronal']],
            29 => ['KP'=>['Gustav','Ronal'], 'KM'=>['Edi Gunawan','Amaludin'], 'PP'=>['Arifki','Ronal'], 'PM'=>['Habibi','Nurul'], 'KenM'=>['Erland'], 'L'=>['Heriana','Yudi','iwan','Fahrozi']],
            30 => ['KP'=>['Gustav','Ronal'], 'KM'=>['Edi Gunawan','Amaludin'], 'PP'=>['Arifki','Ronal'], 'PM'=>['Habibi','Nurul'], 'KenM'=>['Erland'], 'L'=>['Heriana','Yudi','iwan','Fahrozi']],
            31 => ['KP'=>['Iwan','Fahrozi'], 'KM'=>['Ronal','Gustav'], 'PP'=>['Heriana'], 'PM'=>['Arifki'], 'KenM'=>['Yudi'], 'L'=>['Fahrozi','Erland','Yudi','iwan','Habibi']],
        ];

        $augustExcel = [
            1 => ['KP'=>['iwan s','Fahrozi'], 'KM'=>['Ronal','Gustav'], 'PP'=>['Heriana'], 'PM'=>['Arifki'], 'KenM'=>['Yudi'], 'L'=>['Erland','Edi Gunawan','Amaludin','Habibi','Nurul']],
            2 => ['KP'=>['Erland','Habibi'], 'KM'=>['iwan s','Fahrozi'], 'PP'=>['Edi Gunawan','Amaludin'], 'PM'=>['Heriana'], 'KenM'=>['Nurul'], 'L'=>['Ronal','Gustav','Arifki','Yudi']],
            3 => ['KP'=>['Erland','Habibi'], 'KM'=>['iwan s','Fahrozi'], 'PP'=>['Edi Gunawan','Amaludin'], 'PM'=>['Heriana'], 'KenM'=>['Nurul'], 'L'=>['Ronal','Gustav','Arifki','Yudi']],
            4 => ['KP'=>['Arifki','Gustav'], 'KM'=>['Erland','Habibi'], 'PP'=>['Ronal'], 'PM'=>['Edi Gunawan','Amaludin'], 'KenM'=>['Yudi'], 'L'=>['iwan s','Fahrozi','Nurul','Heriana']],
            5 => ['KP'=>['Arifki','Gustav'], 'KM'=>['Erland','Habibi'], 'PP'=>['Ronal'], 'PM'=>['Edi Gunawan','Amaludin'], 'KenM'=>['Yudi'], 'L'=>['iwan s','Fahrozi','Nurul','Heriana']],
            6 => ['KP'=>['iwan s','Fahrozi'], 'KM'=>['Arifki','Gustav'], 'PP'=>['Heriana'], 'PM'=>['Ronal'], 'KenM'=>['Nurul'], 'L'=>['Erland','Habibi','Edi Gunawan','Amaludin','Yudi']],
            7 => ['KP'=>['iwan s','Fahrozi'], 'KM'=>['Arifki','Gustav'], 'PP'=>['Heriana'], 'PM'=>['Ronal'], 'KenM'=>['Nurul'], 'L'=>['Erland','Habibi','Edi Gunawan','Amaludin','Yudi']],
            8 => ['KP'=>['Habibi','Erland'], 'KM'=>['iwan s','Fahrozi'], 'PP'=>['Edi Gunawan','Amaludin'], 'PM'=>['Heriana'], 'KenM'=>['Yudi'], 'L'=>['Arifki','Nurul','Ronal','Gustav']],
            9 => ['KP'=>['Habibi','Erland'], 'KM'=>['iwan s','Fahrozi'], 'PP'=>['Edi Gunawan','Amaludin'], 'PM'=>['Heriana'], 'KenM'=>['Yudi'], 'L'=>['Arifki','Nurul','Ronal','Gustav']],
            10 => ['KP'=>['Arifki','Gustav'], 'KM'=>['Habibi','Erland'], 'PP'=>['Ronal'], 'PM'=>['Edi Gunawan','Amaludin'], 'KenM'=>['nurul'], 'L'=>['Fahrozi','Yudi','iwan s','heriana']],
            11 => ['KP'=>['Arifki','Gustav'], 'KM'=>['Habibi','Erland'], 'PP'=>['Ronal'], 'PM'=>['Edi Gunawan','Amaludin'], 'KenM'=>['nurul'], 'L'=>['Fahrozi','Yudi','iwan s','heriana']],
            12 => ['KP'=>['Heriana','Yudi'], 'KM'=>['Arifki','Gustav'], 'PP'=>['Fahrozi'], 'PM'=>['Ronal'], 'KenM'=>['iwan s'], 'L'=>['Amaludin','Habibi','Erland','Edi Gunawan','nurul']],
            13 => ['KP'=>['Heriana','Yudi'], 'KM'=>['Arifki','Gustav'], 'PP'=>['Fahrozi'], 'PM'=>['Ronal'], 'KenM'=>['iwan s'], 'L'=>['Amaludin','Habibi','Erland','Edi Gunawan','nurul']],
            14 => ['KP'=>['Amaludin','Nurul'], 'KM'=>['Heriana','Yudi'], 'PP'=>['Erland','Habibi'], 'PM'=>['Fahrozi'], 'KenM'=>['Edi Gunawan'], 'L'=>['Ronal','Arifki','iwan s','Gustav']],
            15 => ['KP'=>['Amaludin','Nurul'], 'KM'=>['Heriana','Yudi'], 'PP'=>['Erland','Habibi'], 'PM'=>['Fahrozi'], 'KenM'=>['Edi Gunawan'], 'L'=>['Ronal','Arifki','iwan s','Gustav']],
            16 => ['KP'=>['Ronal','Arifki'], 'KM'=>['Amaludin','Nurul'], 'PP'=>['Gustav'], 'PM'=>['Erland','Habibi'], 'KenM'=>['iwan s'], 'L'=>['Fahrozi','Yudi','Edi Gunawan','Heriana']],
            17 => ['KP'=>['Ronal','Arifki'], 'KM'=>['Amaludin','Nurul'], 'PP'=>['Gustav'], 'PM'=>['Erland','Habibi'], 'KenM'=>['iwan s'], 'L'=>['Fahrozi','Yudi','Edi Gunawan','Heriana']],
            18 => ['KP'=>['Fahrozi','Heriana'], 'KM'=>['Ronal','Arifki'], 'PP'=>['Yudi'], 'PM'=>['Gustav'], 'KenM'=>['Edi Gunawan'], 'L'=>['iwan s','Amaludin','Habibi','Erland','nurul']],
            19 => ['KP'=>['Fahrozi','Heriana'], 'KM'=>['Ronal','Arifki'], 'PP'=>['Yudi'], 'PM'=>['Gustav'], 'KenM'=>['Edi Gunawan'], 'L'=>['iwan s','Amaludin','Habibi','Erland','nurul']],
            20 => ['KP'=>['Amaludin','Nurul'], 'KM'=>['Fahrozi','Heriana'], 'PP'=>['Erland','Habibi'], 'PM'=>['Yudi'], 'KenM'=>['iwan s'], 'L'=>['Ronal','Gustav','Arifki','Edi Gunawan']],
            21 => ['KP'=>['Amaludin','Nurul'], 'KM'=>['Fahrozi','Heriana'], 'PP'=>['Erland','Habibi'], 'PM'=>['Yudi'], 'KenM'=>['iwan s'], 'L'=>['Ronal','Gustav','Arifki','Edi Gunawan']],
            22 => ['KP'=>['Ronal','Arifki'], 'KM'=>['Amaludin','Nurul'], 'PP'=>['Gustav'], 'PM'=>['Erland','Habibi'], 'KenM'=>['Edi Gunawan'], 'L'=>['iwan s','heriana','Fahrozi','Yudi']],
            23 => ['KP'=>['Ronal','Arifki'], 'KM'=>['Amaludin','Nurul'], 'PP'=>['Gustav'], 'PM'=>['Erland','Habibi'], 'KenM'=>['Edi Gunawan'], 'L'=>['iwan s','heriana','Fahrozi','Yudi']],
            24 => ['KP'=>['Fahrozi','Heriana'], 'KM'=>['Ronal','Arifki'], 'PP'=>['Yudi'], 'PM'=>['Gustav'], 'KenM'=>['iwan s'], 'L'=>['Nurul','Edi Gunawan','Amaludin','Habibi','Erland']],
            25 => ['KP'=>['Fahrozi','Heriana'], 'KM'=>['Ronal','Arifki'], 'PP'=>['Yudi'], 'PM'=>['Gustav'], 'KenM'=>['iwan s'], 'L'=>['Nurul','Edi Gunawan','Amaludin','Habibi','Erland']],
            26 => ['KP'=>['Amaludin','Nurul'], 'KM'=>['Fahrozi','Heriana'], 'PP'=>['Edi Gunawan','Erland'], 'PM'=>['Yudi'], 'KenM'=>['Habibi'], 'L'=>['iwan s','Gustav','Ronal','Arifki']],
            27 => ['KP'=>['Amaludin','Nurul'], 'KM'=>['Fahrozi','Heriana'], 'PP'=>['Edi Gunawan','Erland'], 'PM'=>['Yudi'], 'KenM'=>['Habibi'], 'L'=>['iwan s','Gustav','Ronal','Arifki']],
            28 => ['KP'=>['Gustav','iwan s'], 'KM'=>['Edi Gunawan','Nurul'], 'PP'=>['Ronal','Arifki'], 'PM'=>['Erland'], 'KenM'=>['Amaludin'], 'L'=>['Yudi','Habibi','Fahrozi','heriana']],
            29 => ['KP'=>['Gustav','iwan s'], 'KM'=>['Edi Gunawan','Nurul'], 'PP'=>['Ronal','Arifki'], 'PM'=>['Erland'], 'KenM'=>['Amaludin'], 'L'=>['Yudi','Habibi','Fahrozi','heriana']],
            30 => ['KP'=>['Fahrozi','Heriana'], 'KM'=>['Gustav','iwan s'], 'PP'=>['Yudi'], 'PM'=>['Ronal','Arifki'], 'KenM'=>['Habibi'], 'L'=>['Erland','Edi Gunawan','nurul','Amaludin']],
            31 => ['KP'=>['Fahrozi','Heriana'], 'KM'=>['Gustav','iwan s'], 'PP'=>['Yudi'], 'PM'=>['Ronal','Arifki'], 'KenM'=>['Habibi'], 'L'=>['Erland','Edi Gunawan','nurul','Amaludin']],
        ];

        // Status awal 12 orang lama per 31 Agustus
        $state = [
            'Fahrozi'     => ['loc'=>'Kantor',  'phase'=>0, 'days'=>14],
            'Heriana'     => ['loc'=>'Kantor',  'phase'=>0, 'days'=>14],
            'Gustav'      => ['loc'=>'Kantor',  'phase'=>1, 'days'=>4],
            'iwan s'      => ['loc'=>'Kantor',  'phase'=>1, 'days'=>4],
            'Yudi'        => ['loc'=>'Pendawa', 'phase'=>0, 'days'=>8],
            'Ronal'       => ['loc'=>'Pendawa', 'phase'=>1, 'days'=>4],
            'Arifki'      => ['loc'=>'Pendawa', 'phase'=>1, 'days'=>4],
            'Habibi'      => ['loc'=>'Kenten',  'phase'=>0, 'days'=>6],  
            'Edi Gunawan' => ['loc'=>'Kantor',  'phase'=>2, 'days'=>4],
            'Nurul'       => ['loc'=>'Kantor',  'phase'=>2, 'days'=>12],
            'Erland'      => ['loc'=>'Pendawa', 'phase'=>2, 'days'=>16],
            'Amaludin'    => ['loc'=>'Kenten',  'phase'=>1, 'days'=>4],
        ];

        $sim_blocks = [];

        for ($b = 1; $b <= 800; $b++) {
            
            // Pengecekan pegawai baru masuk (Opsi A)
            $blockDate = Carbon::parse('2026-09-01')->addDays(($b - 1) * 2);
            foreach ($employees as $emp) {
                if (!isset($state[$emp->name]) && $emp->start_date) {
                    $empStart = Carbon::parse($emp->start_date);
                    if ($blockDate->gte($empStart)) {
                        $state[$emp->name] = ['loc' => 'Pendawa', 'phase' => 0, 'days' => 0];
                    }
                }
            }

            // 1. Majukan Fase Wajib
            foreach ($state as $emp => &$s) {
                if ($s['loc'] == 'Kenten') {
                    $s['phase'] = ($s['phase'] + 1) % 2; 
                } else {
                    $s['phase'] = ($s['phase'] + 1) % 3; 
                }
            }
            unset($s);

            // 2. Kumpulkan orang yang selesai Libur
            $entering = [];
            foreach ($state as $emp => $s) {
                if ($s['phase'] == 0) $entering[] = $emp;
            }

            // 3. Urutkan berdasarkan umur
            usort($entering, function($a, $b) use ($state) {
                if ($state[$a]['days'] != $state[$b]['days']) {
                    return $state[$b]['days'] <=> $state[$a]['days']; 
                }
                return strcmp($a, $b); 
            });

            // 4. Hitung rute normal
            $next_loc = ['Kantor' => 'Pendawa', 'Pendawa' => 'Kenten', 'Kenten' => 'Kantor'];
            foreach ($entering as $emp) {
                if ($state[$emp]['days'] >= 12) {
                    $state[$emp]['target'] = $next_loc[$state[$emp]['loc']];
                } else {
                    $state[$emp]['target'] = $state[$emp]['loc'];
                }
            }

            // Pelacak Senioritas (Menyelamatkan Yudi)
            $max_pendawa_days = 0;
            foreach ($state as $emp => $s) {
                if ($s['loc'] == 'Pendawa') {
                    $max_pendawa_days = max($max_pendawa_days, $s['days']);
                }
            }

            // 5. DISTRIBUSI SLOT MUTLAK
            $alloc = ['Kantor' => [], 'Kenten' => [], 'Pendawa' => []];
            $assigned = [];

            // A. Tahan Kenten yg umurnya belum 12 hari
            foreach ($entering as $emp) {
                if ($state[$emp]['loc'] == 'Kenten' && $state[$emp]['target'] == 'Kenten') {
                    $alloc['Kenten'][] = $emp;
                    $assigned[] = $emp;
                }
            }

            // B. Promosi Pendawa -> Kenten (Hukum Penyelamat Yudi)
            if (count($alloc['Kenten']) < 1) {
                foreach ($entering as $emp) {
                    if (!in_array($emp, $assigned) && $state[$emp]['target'] == 'Kenten') {
                        if ($max_pendawa_days >= 14 && $state[$emp]['days'] < $max_pendawa_days) {
                            continue; 
                        }
                        $alloc['Kenten'][] = $emp;
                        $assigned[] = $emp;
                        break;
                    }
                }
            }

            // B2. Penyelamat Kekosongan Kenten
            if (count($alloc['Kenten']) < 1) {
                $entering_rev = array_reverse($entering);
                foreach ($entering_rev as $emp) {
                    if (!in_array($emp, $assigned) && $state[$emp]['loc'] == 'Kenten') {
                        $alloc['Kenten'][] = $emp;
                        $assigned[] = $emp;
                        break; 
                    }
                }
            }

            // C. Promosi ke Kantor
            foreach ($entering as $emp) {
                if (!in_array($emp, $assigned) && $state[$emp]['target'] == 'Kantor' && count($alloc['Kantor']) < 2) {
                    $alloc['Kantor'][] = $emp;
                    $assigned[] = $emp;
                }
            }

            // D. Penyelamat Kekosongan Kantor
            if (count($alloc['Kantor']) < 2) {
                $entering_rev = array_reverse($entering);
                foreach ($entering_rev as $emp) {
                    if (!in_array($emp, $assigned) && $state[$emp]['loc'] == 'Kantor' && count($alloc['Kantor']) < 2) {
                        $alloc['Kantor'][] = $emp;
                        $assigned[] = $emp;
                    }
                }
            }

            // E. Sisanya mutlak masuk ke Pendawa
            foreach ($entering as $emp) {
                if (!in_array($emp, $assigned)) {
                    $alloc['Pendawa'][] = $emp;
                    $assigned[] = $emp;
                }
            }

            // 6. Terapkan Lokasi Baru & Reset Umur 
            foreach ($entering as $emp) {
                $new_loc = '';
                if (in_array($emp, $alloc['Kantor'])) $new_loc = 'Kantor';
                if (in_array($emp, $alloc['Pendawa'])) $new_loc = 'Pendawa';
                if (in_array($emp, $alloc['Kenten'])) $new_loc = 'Kenten';

                if ($state[$emp]['loc'] != $new_loc) {
                    $state[$emp]['loc'] = $new_loc;
                    $state[$emp]['days'] = 0; 
                }
            }

            // 7. Tambah Umur 2 Hari
            foreach ($state as $emp => &$s) {
                $s['days'] += 2;
            }
            unset($s);

            // 8. Cetak Blok
            $roster = ['KP'=>[], 'KM'=>[], 'PP'=>[], 'PM'=>[], 'KenM'=>[], 'L'=>[]];
            foreach ($state as $emp => $s) {
                if ($s['loc'] == 'Kantor') {
                    if ($s['phase'] == 0) $roster['KP'][] = $emp;
                    elseif ($s['phase'] == 1) $roster['KM'][] = $emp;
                    else $roster['L'][] = $emp;
                } elseif ($s['loc'] == 'Pendawa') {
                    if ($s['phase'] == 0) $roster['PP'][] = $emp;
                    elseif ($s['phase'] == 1) $roster['PM'][] = $emp;
                    else $roster['L'][] = $emp;
                } elseif ($s['loc'] == 'Kenten') {
                    if ($s['phase'] == 0) $roster['KenM'][] = $emp; 
                    else $roster['L'][] = $emp;
                }
            }
            $sim_blocks[$b] = $roster;
        }

        // ====================================================================
        // PROSES INSERT DATABASE FINAL
        // ====================================================================
        $currentDate = $startDate->copy();
        $schedules = [];

        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            $monthStr = $currentDate->format('Y-m');
            $day = $currentDate->day;
            
            $t = ['KP'=>[], 'KM'=>[], 'PP'=>[], 'PM'=>[], 'KenM'=>[], 'L'=>[]];

            if ($monthStr === '2026-07') {
                $t = $julyPdf[$day] ?? ['KP'=>[], 'KM'=>[], 'PP'=>[], 'PM'=>[], 'KenM'=>[], 'L'=>[]];
            } elseif ($monthStr === '2026-08') {
                $t = $augustExcel[$day];
            } else {
                $dayDiff = Carbon::parse('2026-09-01')->diffInDays(Carbon::parse($dateStr));
                $blockIdx = (int) floor($dayDiff / 2) + 1; 

                $pool = $sim_blocks[$blockIdx] ?? ['KP'=>[], 'KM'=>[], 'PP'=>[], 'PM'=>[], 'KenM'=>[], 'L'=>[]];
                $t['KP'] = $pool['KP'];
                $t['KM'] = $pool['KM'];
                $t['PP'] = $pool['PP'];
                $t['PM'] = $pool['PM'];
                $t['KenM'] = $pool['KenM'];
                $t['L'] = array_merge($t['L'] ?? [], $pool['L']);
            }

            // FILTER DATABASE
            $usedIds = [];
            $filterClean = function($namesArray) use (&$usedIds, $getId) {
                $cleanArray = [];
                foreach ($namesArray as $name) {
                    $id = $getId($name);
                    if ($id && !in_array($id, $usedIds)) {
                        $cleanArray[] = $id;
                        $usedIds[] = $id; 
                    }
                }
                return $cleanArray;
            };

            $schedules[] = [
                'date' => $dateStr,
                'kantorPagi'   => json_encode(array_values($filterClean($t['KP'] ?? []))),
                'kantorMalam'  => json_encode(array_values($filterClean($t['KM'] ?? []))),
                'pendawaPagi'  => json_encode(array_values($filterClean($t['PP'] ?? []))),
                'pendawaMalam' => json_encode(array_values($filterClean($t['PM'] ?? []))),
                'kentenMalam'  => json_encode(array_values($filterClean($t['KenM'] ?? []))),
                'libur'        => json_encode(array_values($filterClean($t['L'] ?? []))),
                'created_at' => now(),
                'updated_at' => now()
            ];

            $currentDate->addDay();
        }

        foreach (array_chunk($schedules, 50) as $chunk) {
            Schedule::insert($chunk);
        }
    }
}