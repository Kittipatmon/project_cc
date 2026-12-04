<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานงบประมาณและมูลค่าคงคลังวัสดุ • {{ $docNo }}</title>

    <!-- Google Fonts: Anuphan & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Anuphan', 'Plus Jakarta Sans', 'sans-serif'],
                        mono: ['Plus Jakarta Sans', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Anuphan', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.006em;
            font-synthesis-weight: none;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .double-underline {
            border-bottom: 3px double #0F172A;
        }
        /* Prevent Chromium Print sub-pixel clipping of rightmost table border */
        table.report-table {
            width: calc(100% - 2px);
            border-collapse: collapse;
            border: 1px solid #94A3B8;
        }
        table.report-table th,
        table.report-table td {
            border: 1px solid #CBD5E1;
        }
        table.report-table thead tr.navy-head th {
            border-color: #072457;
        }

        @page {
            size: A4 portrait;
            margin: 12mm 12mm 14mm 12mm;
        }

        @media print {
            body {
                background: #FFFFFF !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .report-sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 1mm 0 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                min-height: 268mm !important;
            }
            h2 {
                break-after: avoid;
                page-break-after: avoid;
            }
            thead {
                display: table-header-group;
            }
            tr, .avoid-break {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
@php
    $fmtBaht = fn ($v) => number_format((float) $v, 2);
    $fmtThaiDateTime = function ($val) {
        if (!$val) return '—';
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?/', trim((string) $val), $m)) {
            $months = [1 => 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
            $y = (int) $m[1] + 543;
            $mo = $months[(int) $m[2]] ?? $m[2];
            $d = (int) $m[3];
            if (!empty($m[4]) && !empty($m[5])) {
                return "{$d} {$mo} {$y} {$m[4]}:{$m[5]} น.";
            }
            return "{$d} {$mo} {$y}";
        }
        return $val;
    };
@endphp
<body class="bg-slate-200/80 text-slate-900 min-h-screen py-6 sm:py-8">

    <!-- ======================================================== -->
    <!-- SCREEN-ONLY CONTROL TOOLBAR (Hidden when printing/PDF)   -->
    <!-- ======================================================== -->
    <div class="no-print max-w-[210mm] mx-auto px-4 sm:px-0 mb-5">
        <div class="bg-[#072457] text-white rounded-xl px-4 py-3 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ url('/estock?view=budget') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-medium transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>กลับหน้าระบบ eStock</span>
                </a>
                <div class="text-xs text-slate-200 hidden md:block">
                    ตัวอย่างเอกสารมาตรฐาน A4 พร้อมพิมพ์หรือบันทึกเป็น PDF
                </div>
            </div>

            <!-- Filter & Print Controls -->
            <form method="GET" action="{{ route('estock.budget.report') }}" class="flex flex-wrap items-center gap-2 text-xs">
                <select name="dept" onchange="this.form.submit()"
                        class="h-8 px-2.5 rounded-lg bg-[#0B3D8D] border border-white/20 text-white text-xs focus:outline-none">
                    <option value="all" {{ $deptFilter === 'all' ? 'selected' : '' }}>ทุกฝ่าย / แผนก</option>
                    @foreach($budget['byDepartment'] as $d)
                        <option value="{{ $d['dept'] }}" {{ $deptFilter === $d['dept'] ? 'selected' : '' }}>{{ $d['dept'] }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()"
                        class="h-8 px-2.5 rounded-lg bg-[#0B3D8D] border border-white/20 text-white text-xs focus:outline-none">
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>ทุกสถานะคำขอ</option>
                    <option value="approved" {{ $statusFilter === 'approved' ? 'selected' : '' }}>เฉพาะอนุมัติแล้ว (Actual)</option>
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>เฉพาะรออนุมัติ (Pending)</option>
                </select>

                <button type="button" onclick="window.print()"
                        class="h-8 px-4 rounded-lg bg-[#FFB800] hover:bg-amber-400 text-[#072457] font-bold inline-flex items-center gap-1.5 shadow-sm transition-colors">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>พิมพ์ / บันทึก PDF</span>
                </button>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- A4 ENTERPRISE CORPORATE REPORT SHEET                     -->
    <!-- ======================================================== -->
    <!-- A4 ENTERPRISE CORPORATE REPORT SHEET (210mm x 297mm min-height) -->
    <article class="report-sheet bg-white max-w-[210mm] min-h-[297mm] mx-auto px-8 sm:px-10 py-9 shadow-xl border border-slate-300 text-[11.5px] leading-relaxed flex flex-col justify-between">
        <div>

        <!-- 1. CORPORATE LETTERHEAD & ISO DOCUMENT CONTROL BLOCK -->
        <header class="border-b-2 border-[#072457] pb-4 mb-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-lg bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center shrink-0 font-bold text-lg border border-[#072457]">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-[#072457] tracking-wide uppercase leading-tight">
                        Kumwell Corporation Public Company Limited
                    </div>
                    <div class="text-[13px] font-semibold text-slate-800 mt-0.5">
                        บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)
                    </div>
                    <div class="text-[11px] text-slate-500 mt-0.5">
                        ฝ่ายสื่อสารองค์กร (Corporate Communication Department) • ระบบบริหารคลังวัสดุประชาสัมพันธ์ (Kumwell eStock)
                    </div>
                </div>
            </div>

            <!-- ISO Document Metadata Box -->
            <table class="border-collapse border border-slate-300 text-[10.5px] shrink-0">
                <tbody>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">เลขที่เอกสาร (Doc No.)</td>
                        <td class="border border-slate-300 px-2.5 py-1 font-mono font-semibold text-slate-900">{{ $docNo }}</td>
                    </tr>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">วันที่ออกรายงาน (Issued)</td>
                        <td class="border border-slate-300 px-2.5 py-1 tabular-nums text-slate-800">{{ $issuedAtThai }}</td>
                    </tr>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ผู้จัดทำ (Prepared By)</td>
                        <td class="border border-slate-300 px-2.5 py-1 text-slate-800">
                            {{ $preparedByName }}
                        </td>
                    </tr>
                    <tr>
                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">หน่วยเงินตรา (Currency)</td>
                        <td class="border border-slate-300 px-2.5 py-1 font-semibold text-slate-800">THB (บาท)</td>
                    </tr>
                </tbody>
            </table>
        </header>

        <!-- 2. FORMAL REPORT TITLE BANNER -->
        <div class="bg-slate-50 border border-slate-300 px-4 py-3 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#0B3D8D]">
                    Material Inventory Valuation &amp; Budget Utilization Report
                </div>
                <h1 class="text-[15px] font-bold text-slate-900 mt-0.5">
                    รายงานสรุปมูลค่าคงคลังและงบประมาณค่าใช้จ่ายการเบิกวัสดุฝ่ายสื่อสารองค์กร
                </h1>
            </div>
            <div class="text-[10.5px] text-slate-600 sm:text-right shrink-0">
                <div>ขอบเขตฝ่าย: <strong>{{ $deptFilter === 'all' ? 'ทุกฝ่าย / แผนก' : $deptFilter }}</strong></div>
                <div>สถานะรายการ: <strong>{{ $statusFilter === 'all' ? 'ทั้งหมด (Actual + Pending)' : ($statusFilter === 'approved' ? 'เฉพาะอนุมัติตัดสต็อกแล้ว (Actual)' : 'เฉพาะรออนุมัติ (Pending)') }}</strong></div>
            </div>
        </div>

        <!-- 3. SECTION 1: EXECUTIVE FINANCIAL SUMMARY -->
        <section class="mb-6 avoid-break">
            <h2 class="text-[12px] font-bold text-[#072457] uppercase tracking-wide mb-2 flex items-center gap-2">
                <span class="w-1.5 h-3.5 bg-[#0B3D8D] inline-block"></span>
                <span>1. สรุปภาพรวมทางการเงินและมูลค่าคลังวัสดุ (Executive Financial Summary)</span>
            </h2>

            <table class="report-table text-[11px]">
                <thead>
                    <tr class="navy-head bg-[#072457] text-white">
                        <th class="border border-[#072457] py-2 px-3 text-left w-1/4">มูลค่าสต็อกคงคลังพร้อมใช้<br><span class="font-normal text-[9.5px] text-slate-200">Active Inventory Valuation</span></th>
                        <th class="border border-[#072457] py-2 px-3 text-left w-1/4">ค่าใช้จ่ายจริง (อนุมัติแล้ว)<br><span class="font-normal text-[9.5px] text-slate-200">Actual Approved Expenditure</span></th>
                        <th class="border border-[#072457] py-2 px-3 text-left w-1/4">งบผูกพันรออนุมัติ (ขั้น 1–3)<br><span class="font-normal text-[9.5px] text-slate-200">Pending Commitment</span></th>
                        <th class="border border-[#072457] py-2 px-3 text-left w-1/4">รวมมูลค่าขอเบิกทั้งสิ้น<br><span class="font-normal text-[9.5px] text-slate-200">Total Requisition Value</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-white">
                        <td class="border border-slate-300 py-2.5 px-3 text-right font-bold text-[14px] text-[#072457] tabular-nums">
                            {{ $fmtBaht($budget['inventoryTotalValue']) }}
                        </td>
                        <td class="border border-slate-300 py-2.5 px-3 text-right font-bold text-[14px] text-emerald-700 tabular-nums">
                            {{ $fmtBaht($budget['approvedSpentTotal']) }}
                        </td>
                        <td class="border border-slate-300 py-2.5 px-3 text-right font-bold text-[14px] text-amber-700 tabular-nums">
                            {{ $fmtBaht($budget['pendingEstimatedTotal']) }}
                        </td>
                        <td class="border border-slate-300 py-2.5 px-3 text-right font-bold text-[14px] text-slate-900 tabular-nums bg-slate-50">
                            <span class="double-underline pb-0.5">{{ $fmtBaht($budget['grandRequestTotal']) }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- 4. SECTION 2: COST BY DEPARTMENT / COST CENTER -->
        <section class="mb-6 avoid-break">
            <h2 class="text-[12px] font-bold text-[#072457] uppercase tracking-wide mb-2 flex items-center gap-2">
                <span class="w-1.5 h-3.5 bg-[#0B3D8D] inline-block"></span>
                <span>2. สรุปงบประมาณการเบิกจ่ายแยกตามหน่วยงาน / ศูนย์ต้นทุน (Expenditure by Department)</span>
            </h2>

            <table class="report-table text-[11px]">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 font-semibold">
                        <th class="border border-slate-300 py-2 px-2.5 text-center w-10">ลำดับ</th>
                        <th class="border border-slate-300 py-2 px-3 text-left">ฝ่าย / แผนก (Department / Cost Center)</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-center w-20">จำนวนใบเบิก</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-right w-24">จำนวนชิ้นรวม</th>
                        <th class="border border-slate-300 py-2 px-3 text-right w-28">ใช้จ่ายจริง (THB)</th>
                        <th class="border border-slate-300 py-2 px-3 text-right w-28">รออนุมัติ (THB)</th>
                        <th class="border border-slate-300 py-2 px-3 text-right w-28">รวมทั้งสิ้น (THB)</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-right w-16">สัดส่วน</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($budget['byDepartment'] as $idx => $d)
                        <tr>
                            <td class="border border-slate-300 py-1.5 px-2.5 text-center tabular-nums text-slate-600">{{ $idx + 1 }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 font-medium text-slate-900">{{ $d['dept'] }}</td>
                            <td class="border border-slate-300 py-1.5 px-2.5 text-center tabular-nums">{{ number_format($d['requestCount']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-2.5 text-right tabular-nums">{{ number_format($d['totalQty']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-right tabular-nums font-medium text-slate-900">{{ $fmtBaht($d['approvedCost']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-right tabular-nums text-slate-600">{{ $fmtBaht($d['pendingCost']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-right tabular-nums font-semibold text-slate-900 bg-slate-50/60">{{ $fmtBaht($d['totalCost']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-2.5 text-right tabular-nums text-slate-700">{{ number_format($d['sharePct'], 1) }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="border border-slate-300 py-4 text-center text-slate-400">ไม่มีรายการเบิกจ่ายในระบบ</td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($budget['byDepartment']) > 0)
                <tfoot>
                    <tr class="bg-slate-100 font-bold text-slate-900">
                        <td colspan="2" class="border border-slate-300 py-2 px-3 text-right">รวมสุทธิ (Grand Total)</td>
                        <td class="border border-slate-300 py-2 px-2.5 text-center tabular-nums">{{ collect($budget['byDepartment'])->sum('requestCount') }}</td>
                        <td class="border border-slate-300 py-2 px-2.5 text-right tabular-nums">{{ number_format(collect($budget['byDepartment'])->sum('totalQty')) }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-right tabular-nums"><span class="double-underline pb-0.5">{{ $fmtBaht($budget['approvedSpentTotal']) }}</span></td>
                        <td class="border border-slate-300 py-2 px-3 text-right tabular-nums"><span class="double-underline pb-0.5">{{ $fmtBaht($budget['pendingEstimatedTotal']) }}</span></td>
                        <td class="border border-slate-300 py-2 px-3 text-right tabular-nums"><span class="double-underline pb-0.5">{{ $fmtBaht($budget['grandRequestTotal']) }}</span></td>
                        <td class="border border-slate-300 py-2 px-2.5 text-right tabular-nums">100.0%</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </section>

        <!-- 5. SECTION 3: VALUATION BY 4 MATERIAL CATEGORIES -->
        <section class="mb-6 avoid-break">
            <h2 class="text-[12px] font-bold text-[#072457] uppercase tracking-wide mb-2 flex items-center gap-2">
                <span class="w-1.5 h-3.5 bg-[#0B3D8D] inline-block"></span>
                <span>3. สรุปมูลค่าคงคลังและการเบิกใช้แยกตามหมวดหมู่วัสดุ (Valuation by Material Category)</span>
            </h2>

            <table class="report-table text-[11px]">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 font-semibold">
                        <th class="border border-slate-300 py-2 px-2.5 text-center w-10">ลำดับ</th>
                        <th class="border border-slate-300 py-2 px-3 text-left">หมวดหมู่วัสดุ (Material Category)</th>
                        <th class="border border-slate-300 py-2 px-3 text-center w-24">จำนวนรายการ (SKU)</th>
                        <th class="border border-slate-300 py-2 px-3 text-right w-28">ยอดคงเหลือรวม (ชิ้น)</th>
                        <th class="border border-slate-300 py-2 px-3 text-right w-36">มูลค่าสต็อกคงคลัง (THB)</th>
                        <th class="border border-slate-300 py-2 px-3 text-right w-36">มูลค่าเบิกจ่ายจริง (THB)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($budget['byCategory'] as $idx => $cat)
                        <tr>
                            <td class="border border-slate-300 py-1.5 px-2.5 text-center tabular-nums text-slate-600">{{ $idx + 1 }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 font-medium text-slate-900">{{ $cat['category'] }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-center tabular-nums">{{ number_format($cat['itemCount']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-right tabular-nums">{{ number_format($cat['stockQty']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-right tabular-nums font-medium text-slate-900">{{ $fmtBaht($cat['inventoryValue']) }}</td>
                            <td class="border border-slate-300 py-1.5 px-3 text-right tabular-nums font-medium text-slate-900">{{ $fmtBaht($cat['approvedSpentCost']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-100 font-bold text-slate-900">
                        <td colspan="2" class="border border-slate-300 py-2 px-3 text-right">รวมทั้งสิ้น (Total)</td>
                        <td class="border border-slate-300 py-2 px-3 text-center tabular-nums">{{ collect($budget['byCategory'])->sum('itemCount') }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-right tabular-nums">{{ number_format(collect($budget['byCategory'])->sum('stockQty')) }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-right tabular-nums"><span class="double-underline pb-0.5">{{ $fmtBaht($budget['inventoryTotalValue']) }}</span></td>
                        <td class="border border-slate-300 py-2 px-3 text-right tabular-nums"><span class="double-underline pb-0.5">{{ $fmtBaht($budget['approvedSpentTotal']) }}</span></td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <!-- 6. SECTION 4: REQUISITION & APPROVAL AUDIT LEDGER -->
        <section class="mb-8">
            <h2 class="text-[12px] font-bold text-[#072457] uppercase tracking-wide mb-2 flex items-center gap-2">
                <span class="w-1.5 h-3.5 bg-[#0B3D8D] inline-block"></span>
                <span>4. บัญชีคุมรายการเบิกจ่ายตามกิจกรรมและประวัติการอนุมัติ (Requisition &amp; Approval Audit Ledger)</span>
            </h2>

            <table class="report-table text-[10.5px]">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 font-semibold">
                        <th class="border border-slate-300 py-2 px-2.5 text-left w-28 whitespace-nowrap">เลขที่ใบเบิก /<br>วันที่ขอเบิก</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-left w-36">ฝ่าย / ผู้ขอเบิก</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-left">กิจกรรม / รายการวัสดุที่เบิก</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-left w-40">ผู้อนุมัติ /<br>วันและเวลาอนุมัติ</th>
                        <th class="border border-slate-300 py-2 px-2 text-center w-24">สถานะ</th>
                        <th class="border border-slate-300 py-2 px-2.5 text-right w-24">จำนวนเงิน<br>(THB)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $act)
                        <tr>
                            <td class="border border-slate-300 py-2 px-2.5 align-top tabular-nums whitespace-nowrap">
                                <div class="font-mono font-bold text-[#072457]">{{ $act['code'] }}</div>
                                <div class="text-[9.5px] text-slate-500 mt-0.5">{{ $fmtThaiDateTime($act['requestedAt']) }}</div>
                            </td>
                            <td class="border border-slate-300 py-2 px-2.5 align-top">
                                <div class="font-semibold text-slate-900 leading-snug">{{ $act['dept'] }}</div>
                                <div class="text-[10px] text-slate-600 mt-0.5">{{ $act['requesterName'] }}</div>
                            </td>
                            <td class="border border-slate-300 py-2 px-2.5 align-top">
                                <div class="font-semibold text-slate-900 leading-snug">{{ $act['reason'] }}</div>
                                <div class="text-[10px] text-slate-600 mt-0.5 leading-snug">{{ $act['itemsSummary'] }}</div>
                            </td>
                            <td class="border border-slate-300 py-2 px-2.5 align-top">
                                @if(!empty($act['approverName']))
                                    <div class="font-semibold text-slate-900">{{ $act['approverName'] }}</div>
                                    <div class="text-[9.5px] text-slate-500">{{ $act['approverRole'] }}</div>
                                    <div class="text-[9.5px] text-slate-700 tabular-nums mt-0.5">{{ $fmtThaiDateTime($act['approvedAt']) }}</div>
                                @else
                                    <span class="text-slate-400">รออนุมัติ (ขั้น 2)</span>
                                @endif
                            </td>
                            <td class="border border-slate-300 py-2 px-2 align-top text-center">
                                <span class="inline-block px-1.5 py-0.5 rounded border text-[9.5px] font-semibold {{ $act['approvalStep'] >= 4 ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-amber-300 bg-amber-50 text-amber-800' }}">
                                    {{ $act['status'] }}
                                </span>
                            </td>
                            <td class="border border-slate-300 py-2 px-2.5 align-top text-right font-bold tabular-nums text-slate-900">
                                {{ $fmtBaht($act['totalCost']) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border border-slate-300 py-5 text-center text-slate-400">ไม่พบรายการเบิกจ่ายตามเงื่อนไขที่เลือก</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($activities->count() > 0)
                <tfoot>
                    <tr class="bg-slate-100 font-bold text-slate-900">
                        <td colspan="5" class="border border-slate-300 py-2 px-2.5 text-right">
                            รวมมูลค่าตามรายการข้างต้น ({{ $activities->count() }} ใบเบิก)
                        </td>
                        <td class="border border-slate-300 py-2 px-2.5 text-right tabular-nums">
                            <span class="double-underline pb-0.5">{{ $fmtBaht($activitiesTotalCost) }}</span>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </section>
        </div>

        <!-- 7. OFFICIAL 3-COLUMN CORPORATE SIGN-OFF BLOCK -->
        <section class="avoid-break pt-2">
            <div class="grid grid-cols-3 gap-5 text-[10.5px] text-center">
                <div class="border border-slate-300 rounded p-3.5 pt-8 space-y-1.5">
                    <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-5"></div>
                    <div class="font-semibold text-slate-900">( {{ $preparedByName }} )</div>
                    <div class="text-slate-600">ผู้จัดทำรายงาน (Prepared By)</div>
                    <div class="text-[9.5px] text-slate-500">วันที่ {{ $issuedDateShortThai }}</div>
                </div>

                <div class="border border-slate-300 rounded p-3.5 pt-8 space-y-1.5">
                    <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-5"></div>
                    <div class="font-semibold text-slate-900">( {{ $ccManagerName }} )</div>
                    <div class="text-slate-600">ผู้ตรวจสอบและอนุมัติ (Approved By)</div>
                    <div class="text-[9.5px] text-slate-500">ผู้จัดการฝ่ายสื่อสารองค์กร • วันที่ ____/____/______</div>
                </div>

                <div class="border border-slate-300 rounded p-3.5 pt-8 space-y-1.5">
                    <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-5"></div>
                    <div class="font-semibold text-slate-900">( ................................................ )</div>
                    <div class="text-slate-600">ผู้รับรายงาน (Acknowledged By)</div>
                    <div class="text-[9.5px] text-slate-500">ฝ่ายบัญชีและการเงิน / ผู้บริหาร • วันที่ ____/____/______</div>
                </div>
            </div>

            <!-- Document Footer Note -->
            <div class="mt-5 pt-2.5 border-t border-slate-200 flex items-center justify-between text-[9.5px] text-slate-400">
                <span>เอกสารฉบับนี้จัดทำจากระบบดิจิทัล Kumwell eStock (อ้างอิง CC26-IN-Memo-02) • ตรวจสอบย้อนหลังได้ 100%</span>
                <span class="font-mono">{{ $docNo }}</span>
            </div>
        </section>

    </article>

    @if($autoPrint)
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
    @endif
</body>
</html>
