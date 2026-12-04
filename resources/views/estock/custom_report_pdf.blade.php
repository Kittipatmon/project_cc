<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Exact auto-generated Thai filename so Chrome Save-as-PDF uses this exact filename -->
    <title>{{ $baseFilename }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Anuphan', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.006em;
            font-synthesis-weight: none;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        table.report-table {
            width: calc(100% - 2px);
            border-collapse: collapse;
            border: 1px solid #94A3B8;
        }
        table.report-table th,
        table.report-table td {
            border: 1px solid #CBD5E1;
        }
        table.report-table thead tr th {
            border-color: #072457;
        }

        @page {
            size: A4 portrait;
            margin: 11mm 12mm 13mm 12mm;
        }

        @media print {
            body { background: #FFFFFF !important; margin: 0 !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .report-sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 1mm 0 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                min-height: 270mm !important;
            }
            h2 { break-after: avoid; page-break-after: avoid; }
            thead { display: table-header-group; }
            tr, .avoid-break { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
@php $denseCols = count($headers) > 6; @endphp
<body class="bg-slate-200/80 text-slate-900 min-h-screen py-6">

    <!-- Screen Toolbar (A4 Width) -->
    <div class="no-print max-w-[210mm] mx-auto px-4 sm:px-0 mb-5">
        <div class="bg-[#072457] text-white rounded-xl px-4 py-3 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <a href="{{ url('/estock?view=reports') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 font-medium transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>กลับหน้า Report &amp; Export</span>
                </a>
                <span class="text-slate-200">เอกสารขนาด A4 • ชื่อไฟล์: <strong class="text-amber-300">{{ $baseFilename }}.pdf</strong></span>
            </div>
            <button type="button" onclick="window.print()"
                    class="h-8 px-4 rounded-lg bg-[#FFB800] hover:bg-amber-400 text-[#072457] font-bold inline-flex items-center gap-1.5 shadow-sm transition-colors">
                <i class="fa-solid fa-file-pdf text-xs"></i>
                <span>บันทึกเป็น PDF / พิมพ์ (A4)</span>
            </button>
        </div>
    </div>

    <!-- A4 Portrait Corporate Sheet (210mm) -->
    <article class="report-sheet bg-white max-w-[210mm] min-h-[297mm] mx-auto px-8 sm:px-10 py-9 shadow-xl border border-slate-300 text-[11px] leading-relaxed flex flex-col justify-between">
        <div>

        <!-- Corporate Letterhead -->
        <header class="border-b-2 border-[#072457] pb-3.5 mb-4 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center shrink-0 font-bold text-base border border-[#072457]">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <div>
                    <div class="text-[14px] font-bold text-[#072457] tracking-wide uppercase leading-tight">
                        Kumwell Corporation Public Company Limited
                    </div>
                    <div class="text-[12.5px] font-semibold text-slate-800">
                        บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) • ฝ่ายสื่อสารองค์กร (CC)
                    </div>
                    <div class="text-[11.5px] font-bold text-slate-900 mt-1">{{ $reportTitle }}</div>
                </div>
            </div>

            <table class="border-collapse border border-slate-300 text-[10px] shrink-0 mr-[1px]">
                <tbody>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">เลขที่เอกสาร</td>
                        <td class="border border-slate-300 px-2.5 py-1 font-mono font-semibold text-slate-900">{{ $docNo }}</td>
                    </tr>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ชื่อไฟล์รายงาน</td>
                        <td class="border border-slate-300 px-2.5 py-1 font-semibold text-[#0B3D8D]">{{ $baseFilename }}.pdf</td>
                    </tr>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">วันที่ออกรายงาน</td>
                        <td class="border border-slate-300 px-2.5 py-1 tabular-nums">{{ $issuedAtThai }}</td>
                    </tr>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ผู้จัดทำ</td>
                        <td class="border border-slate-300 px-2.5 py-1">{{ $preparedBy }}</td>
                    </tr>
                </tbody>
            </table>
        </header>

        <div class="bg-slate-50 border border-slate-300 px-3.5 py-2 mb-4 text-[10.5px] text-slate-700 mr-[1px]">
            {{ $reportSubtitle }}
        </div>

        <!-- Custom Field Table (Auto-scaled to fit A4 Portrait) -->
        <table class="report-table {{ $denseCols ? 'text-[9.5px]' : 'text-[10.5px]' }} mb-6">
            <thead>
                <tr class="bg-[#072457] text-white font-semibold">
                    <th class="{{ $denseCols ? 'py-1.5 px-1.5 w-7' : 'py-2 px-2 w-9' }} text-center">#</th>
                    @foreach($headers as $h)
                        <th class="{{ $denseCols ? 'py-1.5 px-1.5' : 'py-2 px-2.5' }} text-left">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $rIdx => $row)
                    <tr>
                        <td class="{{ $denseCols ? 'py-1.5 px-1.5' : 'py-1.5 px-2' }} text-center tabular-nums text-slate-500 align-top">{{ $rIdx + 1 }}</td>
                        @foreach($row as $cell)
                            @php $isNum = is_int($cell) || is_float($cell); @endphp
                            <td class="{{ $denseCols ? 'py-1.5 px-1.5' : 'py-1.5 px-2.5' }} align-top break-words {{ $isNum ? 'text-right tabular-nums font-medium whitespace-nowrap' : 'text-left' }}">
                                {{ is_float($cell) ? number_format($cell, 2) : (is_int($cell) ? number_format($cell) : $cell) }}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers) + 1 }}" class="py-6 text-center text-slate-400">
                            ไม่พบข้อมูลตามช่วงวันที่และเงื่อนไขที่เลือก
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        <!-- Sign-off Footer -->
        <section class="avoid-break pt-2">
            <div class="grid grid-cols-3 gap-5 text-[10px] text-center mr-[1px]">
                <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                    <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                    <div class="font-semibold text-slate-900">( {{ $preparedBy }} )</div>
                    <div class="text-slate-600">ผู้จัดทำรายงาน (Prepared By)</div>
                </div>
                <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                    <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                    <div class="font-semibold text-slate-900">( {{ $ccManagerName }} )</div>
                    <div class="text-slate-600">ผู้ตรวจสอบและอนุมัติ (Approved By)</div>
                </div>
                <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                    <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                    <div class="font-semibold text-slate-900">( ................................................ )</div>
                    <div class="text-slate-600">ผู้รับรายงาน (Acknowledged By)</div>
                </div>
            </div>
        </section>
    </article>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
</body>
</html>
