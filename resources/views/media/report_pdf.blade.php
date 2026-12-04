<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานสรุปคำขอจัดทำสื่อ (CC Media Request Report)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Anuphan', 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        table.report-table {
            width: calc(100% - 2px);
            border-collapse: collapse;
            border: 1px solid #94A3B8;
        }
        table.report-table th, table.report-table td {
            border: 1px solid #CBD5E1;
            padding: 6px 8px;
            vertical-align: top;
        }
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; }
            .a4-sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 1mm 0 0 !important;
                width: 100% !important;
                min-height: 270mm !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 py-6 px-4">

    <div class="no-print max-w-[210mm] mx-auto mb-4 flex items-center justify-between">
        <a href="{{ url('/estock?view=media_reports') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            ← กลับหน้าสร้างรายงาน
        </a>
        <button type="button" onclick="window.print()" class="px-5 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-bold shadow">
            พิมพ์ / บันทึกเป็น PDF (A4 แนวตั้ง)
        </button>
    </div>

    <div class="a4-sheet max-w-[210mm] min-h-[270mm] mx-auto bg-white shadow-xl border border-slate-200 p-8 flex flex-col justify-between">
        <div>
            <!-- Header -->
            <div class="flex items-start justify-between border-b-2 border-[#0B3D8D] pb-4 mb-5">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#0B3D8D]">KUMWELL CORPORATION PUBLIC COMPANY LIMITED</div>
                    <h1 class="text-lg font-extrabold text-slate-900 mt-0.5">รายงานสรุปคำขอจัดทำสื่อประชาสัมพันธ์ (CC Media Request)</h1>
                    <div class="text-[11px] text-slate-500 mt-0.5">ฝ่ายสื่อสารองค์กร (Corporate Communication) • ช่วงเวลา: {{ $dateRangeText }}</div>
                </div>
                <div class="text-right text-[11px] text-slate-600">
                    <div class="font-bold text-[#0B3D8D]">วันที่ออกรายงาน</div>
                    <div>{{ $generatedAt }}</div>
                </div>
            </div>

            <!-- KPI Strip -->
            <div class="grid grid-cols-5 gap-2.5 mb-5 text-center text-xs">
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                    <div class="text-[10px] text-slate-500">คำขอทั้งหมด</div>
                    <div class="text-base font-extrabold text-[#0B3D8D]">{{ $totalCount }}</div>
                </div>
                <div class="p-2.5 rounded-lg bg-emerald-50/70 border border-emerald-200">
                    <div class="text-[10px] text-emerald-700">เสร็จสิ้น</div>
                    <div class="text-base font-extrabold text-emerald-800">{{ $finishedCount }}</div>
                </div>
                <div class="p-2.5 rounded-lg bg-indigo-50/70 border border-indigo-200">
                    <div class="text-[10px] text-[#0B3D8D]">ตรงเวลา (SLA)</div>
                    <div class="text-base font-extrabold text-[#0B3D8D]">{{ $onTimeRate }}%</div>
                </div>
                <div class="p-2.5 rounded-lg bg-amber-50/70 border border-amber-200">
                    <div class="text-[10px] text-amber-800">ขอข้อมูลซ้ำเฉลี่ย</div>
                    <div class="text-base font-extrabold text-amber-900">{{ $avgInfoReqs }} ครั้ง</div>
                </div>
                <div class="p-2.5 rounded-lg bg-rose-50/70 border border-rose-200">
                    <div class="text-[10px] text-rose-700">งานย้อนหลัง (Flag)</div>
                    <div class="text-base font-extrabold text-rose-800">{{ $retroCount }}</div>
                </div>
            </div>

            <!-- Data Table -->
            <table class="report-table text-[10px]">
                <thead>
                    <tr class="bg-[#0B3D8D] text-white">
                        <th class="text-center w-8">#</th>
                        @foreach($headers as $h)
                            <th class="text-left font-bold">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $idx => $row)
                        <tr class="{{ $idx % 2 === 1 ? 'bg-slate-50/70' : 'bg-white' }}">
                            <td class="text-center font-semibold">{{ $idx + 1 }}</td>
                            @foreach($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) + 1 }}" class="text-center py-6 text-slate-400">ไม่พบข้อมูลตามเงื่อนไขที่เลือก</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bottom Signature Block -->
        <div class="pt-8 mt-8 border-t border-slate-200 grid grid-cols-3 gap-6 text-center text-[10.5px]">
            <div>
                <div class="h-10 border-b border-dotted border-slate-400 mx-4"></div>
                <div class="font-bold text-slate-800 mt-1.5">ผู้จัดทำรายงาน</div>
                <div class="text-slate-500">เจ้าหน้าที่ฝ่ายสื่อสารองค์กร</div>
            </div>
            <div>
                <div class="h-10 border-b border-dotted border-slate-400 mx-4"></div>
                <div class="font-bold text-slate-800 mt-1.5">ผู้ตรวจสอบ</div>
                <div class="text-slate-500">ผู้จัดการฝ่ายสื่อสารองค์กร (CC)</div>
            </div>
            <div>
                <div class="h-10 border-b border-dotted border-slate-400 mx-4"></div>
                <div class="font-bold text-slate-800 mt-1.5">ผู้อนุมัติ / รับทราบ</div>
                <div class="text-slate-500">ผู้บริหารระดับสูง</div>
            </div>
        </div>
    </div>
</body>
</html>
