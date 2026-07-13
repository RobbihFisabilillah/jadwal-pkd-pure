<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjadwalan PKD - Kemenhub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .table-container::-webkit-scrollbar { height: 8px; }
        .table-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .draggable-item:active { cursor: grabbing !important; }
        .sortable-ghost { opacity: 0.3; background-color: #cbd5e1; border: 1px dashed #64748b; border-radius: 4px;}
        
        @media print {
            body * { visibility: hidden; }
            .month-container[style*="display: block"] * { visibility: visible; }
            .month-container[style*="display: block"] { 
                position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0;
            }
            .no-print { display: none !important; }
            @page { size: landscape; margin: 10mm; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <header class="sticky top-0 z-40 w-full border-b bg-white border-slate-200 shadow-sm no-print">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center">
                    <img src="{{ asset('storage/logos.png') }}" alt="Logo DJPL" class="h-10 w-auto object-contain">
                </div>
                <div class="h-8 w-px bg-slate-300 mx-1"></div>
                <div>
                    <h1 class="text-sm font-extrabold tracking-tight text-slate-800 leading-none">
                        Kementerian Perhubungan
                    </h1>
                    <p class="hidden sm:block text-[9px] text-slate-500 font-bold tracking-widest mt-0.5 uppercase">
                        Sistem Penjadwalan PKD
                    </p>
                </div>
            </div>

            <!-- PENAMBAHAN NAVIGASI KE REKAP & PEGAWAI DI HEADER -->
            <nav class="flex items-center h-full space-x-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-1.5 text-xs font-semibold h-16 border-b-2 text-blue-700 border-blue-700 pb-1 mt-0.5">
                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i> Kalender Jadwal
                </a>
                <a href="{{ route('jadwal.rekap') }}" class="flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-blue-700 transition-colors">
                    <i data-lucide="bar-chart-2" class="h-3.5 w-3.5"></i> Rekap Bulanan
                </a>
                <a href="{{ route('employees.index') }}" class="flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-blue-700 transition-colors">
                    <i data-lucide="users" class="h-3.5 w-3.5"></i> Kelola Pegawai
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-4 no-print">
            <div>
                <h2 class="text-2xl font-black tracking-tight text-slate-900">Jadwal PKD</h2>
                <p class="text-xs text-slate-500 mt-1 leading-none">Manajemen Penjadwalan Operasional PKD</p>
                
                <!-- PENAMBAHAN TOMBOL AKSI CEPAT FITUR BARU DI BAWAH JUDUL -->
                <div class="flex items-center gap-2 mt-3">
                    <a href="{{ route('jadwal.rekap') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors cursor-pointer">
                        <i data-lucide="bar-chart-2" class="h-3.5 w-3.5"></i> Rekap Bulanan
                    </a>
                    <a href="{{ route('employees.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors cursor-pointer">
                        <i data-lucide="users" class="h-3.5 w-3.5"></i> Kelola Pegawai
                    </a>
                </div>
            </div>
            <div id="statusPenyimpanan" class="hidden px-4 py-2 bg-emerald-100 text-emerald-700 font-bold text-xs rounded-lg border border-emerald-200">
                Perubahan jadwal tersimpan!
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm print:border-none print:shadow-none print:p-0">
            
            <div class="flex flex-col sm:flex-row items-center justify-between mb-6 bg-slate-50 p-3 rounded-lg border border-slate-200 no-print gap-4">
                <h3 class="text-sm font-extrabold text-blue-900 flex items-center gap-2">
                    <i data-lucide="calendar-days" class="h-4 w-4"></i> Penjadwalan Bulanan
                </h3>
                
                <div class="flex flex-wrap items-center gap-2">
                    
                    <button onclick="resetJadwal()" class="flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold rounded-lg transition-colors border border-red-200 cursor-pointer">
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i> Reset
                    </button>
                    <button onclick="perpanjangJadwal()" class="flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg transition-colors border border-indigo-200 cursor-pointer">
                        <i data-lucide="calendar-plus" class="h-3.5 w-3.5"></i> +1 Tahun
                    </button>
                    
                    <div class="w-px h-6 bg-slate-300 mx-1"></div>
                    
                    <button onclick="printSchedule()" class="flex items-center gap-1.5 px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-lg transition-colors border border-slate-300 cursor-pointer">
                        <i data-lucide="printer" class="h-3.5 w-3.5"></i> Cetak
                    </button>
                    <button onclick="exportWord()" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-lg transition-colors border border-blue-200 cursor-pointer">
                        <i data-lucide="file-text" class="h-3.5 w-3.5"></i> Word
                    </button>
                    <button onclick="exportExcel()" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg transition-colors border border-emerald-200 cursor-pointer">
                        <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5"></i> Excel
                    </button>
                    
                    <div class="w-px h-6 bg-slate-300 mx-1"></div>
                    
                    <select id="monthFilter" onchange="filterMonth()" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 cursor-pointer shadow-sm">
                        @foreach($schedulesByMonth as $monthName => $schedules)
                            <option value="month-{{ \Illuminate\Support\Str::slug($monthName) }}">{{ strtoupper($monthName) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @php 
                $roles = [
                    'kantorPagi'=>'Kantor Pagi', 
                    'kantorMalam'=>'Kantor Malam', 
                    'pendawaPagi'=>'Pendawa Pagi', 
                    'pendawaMalam'=>'Pendawa Malam', 
                    'kentenMalam'=>'Kenten Malam', 
                    'libur'=>'Libur'
                ]; 
            @endphp

            @foreach($schedulesByMonth as $monthName => $schedules)
                <div id="month-{{ \Illuminate\Support\Str::slug($monthName) }}" class="month-container" style="display: none;">
                    
                    <div id="print-area-{{ \Illuminate\Support\Str::slug($monthName) }}" class="print-area">
                        
                        <div class="hidden print:block text-center mb-6">
                            <h2 class="text-xl font-bold text-black">Jadwal Penugasan Operasional PKD - {{ strtoupper($monthName) }}</h2>
                        </div>

                        @php
                            $periods = [
                                'Periode 1 (Tanggal 1 - 10)' => [],
                                'Periode 2 (Tanggal 11 - 20)' => [],
                                'Periode 3 (Tanggal 21 - Akhir)' => []
                            ];
                            foreach($schedules as $s) {
                                $day = \Carbon\Carbon::parse($s->date)->day;
                                if($day <= 10) {
                                    $periods['Periode 1 (Tanggal 1 - 10)'][] = $s;
                                } elseif($day <= 20) {
                                    $periods['Periode 2 (Tanggal 11 - 20)'][] = $s;
                                } else {
                                    $periods['Periode 3 (Tanggal 21 - Akhir)'][] = $s;
                                }
                            }
                        @endphp

                        @foreach($periods as $periodName => $periodSchedules)
                            @if(count($periodSchedules) > 0)
                                <div class="mb-10 print:mb-12 print:break-inside-avoid table-period-wrapper">
                                    <h4 class="text-sm font-extrabold text-blue-900 mb-2 print:text-black period-title">{{ $periodName }}</h4>
                                    <div class="overflow-x-auto table-container w-full border border-slate-200 rounded-xl print:border-none print:overflow-visible">
                                        <table class="w-full text-left border-collapse print:border print:border-black min-w-[800px] period-table">
                                            <thead>
                                                <tr class="bg-slate-100 border-b border-slate-300 print:bg-slate-200">
                                                    <th class="sticky left-0 bg-slate-200 px-4 py-3 text-xs font-bold w-[150px] z-10 border-r border-slate-300 text-slate-700 print:static print:border-black print:text-black">Posisi / Tanggal</th>
                                                    @foreach($periodSchedules as $s)
                                                        <th class="px-2 py-3 text-center text-xs font-bold border-r border-slate-200 text-slate-700 print:border-black print:text-black">{{ \Carbon\Carbon::parse($s->date)->format('d') }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-200 print:divide-black">
                                                @foreach($roles as $key => $label)
                                                <tr class="hover:bg-blue-50/40 transition-colors">
                                                    <td class="sticky left-0 bg-white font-bold text-[11px] px-4 py-3 border-r border-slate-300 z-10 text-slate-800 print:static print:border-black print:text-black">{{ $label }}</td>
                                                    @foreach($periodSchedules as $s)
                                                    <td class="dropzone px-1.5 py-2 text-center border-r border-slate-200 text-[10px] align-top print:border-black" style="min-width: 60px; min-height: 40px;" data-date="{{ $s->date }}" data-shift="{{ $key }}">
                                                        @php
                                                            $empList = is_string($s->$key) ? json_decode($s->$key, true) : $s->$key;
                                                        @endphp
                                                        @if(is_array($empList) && count($empList) > 0)
                                                            @foreach($empList as $empId)
                                                                <div class="draggable-item block bg-blue-50 border border-blue-100 text-blue-700 rounded px-1.5 py-1 mb-1 truncate font-semibold mx-auto print:bg-transparent print:border-none print:text-black print:p-0 print:mb-0.5" data-id="{{ $empId }}" style="cursor: grab;">
                                                                    {{ $employees->where('id', $empId)->first()->name ?? 'Unknown' }}
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                    @endforeach
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <script>
        lucide.createIcons();

        function filterMonth() {
            const selected = document.getElementById('monthFilter').value;
            document.querySelectorAll('.month-container').forEach(el => {
                el.style.display = (el.id === selected) ? 'block' : 'none';
            });
        }
        document.addEventListener('DOMContentLoaded', filterMonth);

        // FUNGSI BARU UNTUK TOMBOL RESET JADWAL
        function resetJadwal() {
            if(confirm("AWAS! Apakah Anda yakin ingin mereset jadwal?\n\nSemua perubahan geser nama yang pernah Anda buat akan TERHAPUS dan jadwal akan dikembalikan 100% ke susunan pola aslinya.")) {
                axios.post('{{ route("jadwal.reset") }}', {
                    _token: '{{ csrf_token() }}'
                }).then(response => {
                    alert("Jadwal berhasil di-reset ke pola asli!");
                    window.location.reload();
                }).catch(error => {
                    alert("Terjadi kesalahan saat mereset jadwal.");
                });
            }
        }

        // FUNGSI BARU UNTUK TOMBOL PERPANJANG JADWAL
        function perpanjangJadwal() {
            if(confirm("Apakah Anda ingin membuat dan mencetak jadwal untuk 1 tahun ke depan?\n\nSistem akan secara otomatis menyambung dan meneruskan rotasi dari bulan terakhir di database.")) {
                axios.post('{{ route("jadwal.extend") }}', {
                    _token: '{{ csrf_token() }}'
                }).then(response => {
                    alert("Mantap! Jadwal baru berhasil ditambahkan untuk 1 tahun ke depan.");
                    window.location.reload();
                }).catch(error => {
                    alert("Terjadi kesalahan saat memperpanjang jadwal.");
                });
            }
        }

        // FUNGSI DRAG AND DROP
        document.addEventListener("DOMContentLoaded", function() {
            const dropzones = document.querySelectorAll('.dropzone');
            dropzones.forEach(zone => {
                new Sortable(zone, {
                    group: 'shared', 
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: function (evt) { simpanRevisiOtomatis(); }
                });
            });

            function simpanRevisiOtomatis() {
                let jadwalBaru = {};
                document.querySelectorAll('.dropzone').forEach(zone => {
                    let tanggal = zone.getAttribute('data-date');
                    let shift = zone.getAttribute('data-shift');
                    if (!jadwalBaru[tanggal]) { jadwalBaru[tanggal] = {}; }
                    if (!jadwalBaru[tanggal][shift]) { jadwalBaru[tanggal][shift] = []; }

                    zone.querySelectorAll('.draggable-item').forEach(item => {
                        let empId = item.getAttribute('data-id');
                        if(empId) { jadwalBaru[tanggal][shift].push(empId); }
                    });
                });

                axios.post('{{ route("jadwal.update.manual") }}', {
                    schedules: jadwalBaru,
                    _token: '{{ csrf_token() }}'
                }).then(response => {
                    const status = document.getElementById('statusPenyimpanan');
                    status.classList.remove('hidden');
                    setTimeout(() => status.classList.add('hidden'), 3000);
                }).catch(error => {
                    alert('Gagal menyimpan perubahan jadwal. Coba muat ulang halaman.');
                });
            }
        });

        // EXPORT & CETAK LOGIC
        function printSchedule() { window.print(); }

        function exportWord() {
            const selected = document.getElementById('monthFilter').value;
            const monthText = selected.replace('month-', '').toUpperCase();
            const container = document.getElementById('print-area-' + selected.replace('month-', ''));
            
            let html = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
            <head>
                <meta charset="utf-8">
                <style>
                    @page WordSection1 { size: 841.9pt 595.3pt; mso-page-orientation: landscape; margin: 0.5in; }
                    div.WordSection1 { page: WordSection1; }
                    body { font-family: 'Arial', sans-serif; }
                    h2 { text-align: center; color: #1D4ED8; font-size: 16pt; margin-bottom: 20px;}
                    h4 { color: #1e293b; font-size: 12pt; margin-bottom: 5px; margin-top: 25px;}
                    table { border-collapse: collapse; width: 100%; margin-bottom: 20px; font-size: 9pt; }
                    th, td { border: 1px solid black; padding: 5px; text-align: center; vertical-align: middle; }
                    th { background-color: #1D4ED8; color: #ffffff; font-weight: bold; }
                    .posisi { background-color: #f8fafc; color: #1e293b; font-weight: bold; text-align: left; }
                </style>
            </head>
            <body>
                <div class="WordSection1">
                    <h2>Jadwal Penugasan Operasional PKD - ${monthText.replace('-', ' ')}</h2>
            `;

            const periods = container.querySelectorAll('.table-period-wrapper');
            periods.forEach(period => {
                const title = period.querySelector('.period-title').innerText;
                html += `<h4>${title}</h4>`;

                const table = period.querySelector('.period-table');
                html += `<table border="1" cellpadding="5" cellspacing="0" width="100%">`;

                const thead = table.querySelector('thead tr');
                html += `<thead><tr>`;
                thead.querySelectorAll('th').forEach(th => {
                    html += `<th>${th.innerText.trim()}</th>`;
                });
                html += `</tr></thead>`;

                const tbody = table.querySelector('tbody');
                html += `<tbody>`;
                tbody.querySelectorAll('tr').forEach(tr => {
                    html += `<tr>`;
                    tr.querySelectorAll('td').forEach((td, index) => {
                        if (index === 0) {
                            html += `<td class="posisi">${td.innerText.trim()}</td>`;
                        } else {
                            const items = td.querySelectorAll('.draggable-item');
                            let cellText = "";
                            if (items.length > 0) {
                                cellText = Array.from(items)
                                                .map(s => s.innerText.trim())
                                                .filter(t => t !== '')
                                                .join('<br>');
                            }
                            html += `<td>${cellText}</td>`;
                        }
                    });
                    html += `</tr>`;
                });
                html += `</tbody></table><br/>`;
            });

            html += `</div></body></html>`;

            const blob = new Blob(['\ufeff', html], { type: 'application/msword' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `Jadwal-PKD-${monthText}.doc`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function exportExcel() {
            const selected = document.getElementById('monthFilter').value;
            const monthText = selected.replace('month-', '').toUpperCase();
            const container = document.getElementById('print-area-' + selected.replace('month-', ''));
            
            const tables = container.querySelectorAll('.period-table');
            const wb = XLSX.utils.book_new();
            
            const headerBg = "1D4ED8"; 
            const headerText = "FFFFFF"; 
            const colBg = "F8FAFC"; 

            tables.forEach((table, index) => {
                const rowsData = [];
                const stylesData = [];
                const trs = table.querySelectorAll('tr');

                trs.forEach((tr, rowIndex) => {
                    const rowVals = [];
                    const rowStyles = [];
                    const cells = tr.querySelectorAll('th, td');
                    
                    cells.forEach((cell, cellIndex) => {
                        let cellValue = "";
                        
                        if (rowIndex === 0 || cellIndex === 0) {
                            cellValue = cell.innerText.trim();
                        } else {
                            const items = cell.querySelectorAll('.draggable-item');
                            if (items.length > 0) {
                                cellValue = Array.from(items)
                                    .map(s => s.innerText.trim())
                                    .filter(t => t !== '')
                                    .join('\n');
                            }
                        }

                        rowVals.push(cellValue);

                        let cellStyle = {
                            alignment: { vertical: "center", horizontal: "center", wrapText: true },
                            border: {
                                top: { style: "thin", color: { rgb: "CBD5E1" } },
                                bottom: { style: "thin", color: { rgb: "CBD5E1" } },
                                left: { style: "thin", color: { rgb: "CBD5E1" } },
                                right: { style: "thin", color: { rgb: "CBD5E1" } }
                            },
                            font: { name: "Arial", sz: 10, color: { rgb: "0F172A" } }
                        };

                        if (rowIndex === 0) {
                            cellStyle.fill = { fgColor: { rgb: headerBg } };
                            cellStyle.font = { name: "Arial", sz: 11, bold: true, color: { rgb: headerText } };
                        } else if (cellIndex === 0) {
                            cellStyle.fill = { fgColor: { rgb: colBg } };
                            cellStyle.font = { name: "Arial", sz: 10, bold: true, color: { rgb: "1E293B" } };
                            cellStyle.alignment.horizontal = "left";
                        }

                        rowStyles.push(cellStyle);
                    });
                    rowsData.push(rowVals);
                    stylesData.push(rowStyles);
                });

                const ws = XLSX.utils.aoa_to_sheet(rowsData);

                for (let R = 0; R < rowsData.length; ++R) {
                    for (let C = 0; C < rowsData[R].length; ++C) {
                        let cellRef = XLSX.utils.encode_cell({r: R, c: C});
                        if (!ws[cellRef]) continue;
                        ws[cellRef].s = stylesData[R][C]; 
                    }
                }

                const colWidths = [{ wch: 16 }]; 
                for(let i = 1; i < rowsData[0].length; i++) {
                    colWidths.push({ wch: 14 }); 
                }
                ws['!cols'] = colWidths;

                XLSX.utils.book_append_sheet(wb, ws, `Periode ${index + 1}`);
            });

            XLSX.writeFile(wb, `Jadwal-PKD-${monthText}.xlsx`);
        }
    </script>
</body>
</html>