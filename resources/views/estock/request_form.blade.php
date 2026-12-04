<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มขอเบิกวัสดุ {{ $req->code }} • Kumwell eStock</title>

    <!-- Google Fonts: Anuphan & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            50: '#EEF4FC',
                            100: '#DAE7FA',
                            200: '#B8D1F5',
                            300: '#85B0EC',
                            400: '#4C87DF',
                            500: '#1D5CC4',
                            600: '#0B3D8D',
                            700: '#082E6B',
                            800: '#062252',
                            900: '#051A3E',
                        }
                    },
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
            letter-spacing: 0.01em;
            font-synthesis-weight: none;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        main .bg-white[class*="rounded-xl"][class*="border"],
        main .bg-white[class*="rounded-2xl"][class*="border"] {
            box-shadow: 0 4px 16px -4px rgba(11, 61, 141, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.045);
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; }
            main .bg-white { box-shadow: none !important; }
        }
    </style>
</head>
@php
    $fmtBaht = fn ($v) => '฿' . number_format((float) $v, 2);
    $fmtThaiDT = function ($val) {
        if (!$val) return '—';
        $str = $val instanceof \Carbon\Carbon ? $val->format('Y-m-d H:i:s') : trim((string) $val);
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?/', $str, $m)) {
            $months = [1 => 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
            $y = (int) $m[1] + 543;
            $mo = $months[(int) $m[2]] ?? $m[2];
            $d = (int) $m[3];
            if (!empty($m[4]) && !empty($m[5])) {
                return "{$d} {$mo} {$y} {$m[4]}:{$m[5]} น.";
            }
            return "{$d} {$mo} {$y}";
        }
        return $str;
    };

    $step = (int) ($req->approval_step ?? 1);
    $nameParts = preg_split('/\s+/u', trim((string) $req->requester_name));
    $initials = count($nameParts) >= 2
        ? mb_substr($nameParts[0], 0, 1, 'UTF-8') . mb_substr($nameParts[1], 0, 1, 'UTF-8')
        : mb_substr((string) $req->requester_name, 0, 2, 'UTF-8');

    $sigSteps = [
        [
            'num' => 1,
            'title' => 'ผู้ขอเบิกเซ็นรับทราบ',
            'role' => 'ผู้ขอเบิก',
            'desc' => 'ส่งคำขอเบิกและลงลายเซ็นรับทราบ',
            'name' => $req->requester_name,
            'sig' => $req->requester_signature,
            'at' => $req->requested_at,
            'note' => $req->note,
        ],
        [
            'num' => 2,
            'title' => 'หัวหน้าฝ่ายพิจารณาอนุมัติ',
            'role' => 'หัวหน้าผู้ขอเบิก',
            'desc' => 'อนุมัติความจำเป็นพร้อมหมายเหตุ',
            'name' => $req->head_signer_name,
            'sig' => $req->head_signature,
            'at' => $req->head_signed_at,
            'note' => $req->head_note,
        ],
        [
            'num' => 3,
            'title' => 'Admin ฝ่าย CC จัดเตรียมของ',
            'role' => 'Admin ฝ่าย CC',
            'desc' => 'ตรวจเช็กสต็อกและจัดเตรียมวัสดุ',
            'name' => $req->admin_cc_signer_name,
            'sig' => $req->admin_cc_signature,
            'at' => $req->admin_cc_signed_at,
            'note' => $req->admin_cc_note,
        ],
        [
            'num' => 4,
            'title' => 'ผู้จัดการฝ่าย CC อนุมัติขั้นสุดท้าย',
            'role' => 'ผู้จัดการฝ่าย CC',
            'desc' => 'ระบบตัดสต็อกอัตโนมัติและพร้อมรับของ',
            'name' => $req->manager_cc_signer_name,
            'sig' => $req->manager_cc_signature,
            'at' => $req->manager_cc_signed_at,
            'note' => $req->manager_cc_note,
        ],
    ];
@endphp
<body class="bg-[#F8F9FC] text-slate-800 antialiased font-sans min-h-screen flex flex-col">

    <!-- TOP NAVIGATION BAR (Exact Kumwell eStock Navy & Gold Theme) -->
    <header class="no-print bg-gradient-to-r from-[#0B3D8D] via-[#093275] to-[#072457] text-white border-b border-[#051B42] shadow-md sticky top-0 z-40">
        <div class="w-full px-5 sm:px-8 lg:px-12 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/estock') }}" class="flex items-center gap-3 group shrink-0">
                <div class="w-9 h-9 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-cube text-sm"></i>
                </div>
                <div class="leading-tight">
                    <div class="font-bold text-[16px] tracking-tight text-white">Kumwell eStock</div>
                    <div class="text-[10px] font-medium text-amber-300/90 tracking-wide">CC Digital Systems</div>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ url('/estock?view=admin_requests') }}"
                   class="px-3.5 py-2 rounded-full bg-[#061D47]/80 hover:bg-[#061D47] border border-white/15 text-xs font-medium text-slate-100 inline-flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>กลับรายการคำขอ</span>
                </a>
                <button type="button" onclick="window.print()"
                        class="px-4 py-2 rounded-full bg-[#FFB800] hover:bg-amber-400 text-[#072457] text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition-colors">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>พิมพ์ / บันทึก PDF</span>
                </button>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT (Exact 2-Column Layout Matching ?view=form) -->
    <main class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-8 flex-1 w-full space-y-6">

        <!-- Page Header Card (Matches ?view=form) -->
        <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center text-base shadow-sm shrink-0">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            แบบฟอร์มขอเบิกวัสดุ
                        </h1>
                        <span class="px-2.5 py-0.5 rounded-md bg-indigo-50 text-[#0B3D8D] border border-indigo-200 font-mono text-xs font-bold">
                            {{ $req->code }}
                        </span>
                        @if($req->is_retroactive)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-semibold">
                                <i class="fa-solid fa-clock-rotate-left text-[10px]"></i>
                                <span>เบิกย้อนหลัง (Retroactive)</span>
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        บันทึกคำขอเมื่อ <strong class="text-slate-700 tabular-nums">{{ $fmtThaiDT($req->requested_at) }}</strong>
                        • แสดงข้อมูลแบบฟอร์มที่บันทึกในระบบ (โหมดดูข้อมูล)
                    </p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 text-xs font-semibold px-3.5 py-2 rounded-lg border self-start sm:self-auto shrink-0 {{ $step >= 4 ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-amber-700 bg-amber-50 border-amber-200' }}">
                <span class="w-2 h-2 rounded-full {{ $step >= 4 ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                <span>{{ $req->status }} ({{ $step }}/4 ขั้น)</span>
            </div>
        </div>

        <!-- 2-Column Form Workspace Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- LEFT 8 COLS: 3 Clean Form Cards (Populated Read-Only) -->
            <div class="lg:col-span-8 space-y-5">

                <!-- CARD 1: ข้อมูลผู้ขอเบิกและกำหนดรับของ -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">1</span>
                            <h2 class="text-sm font-semibold text-slate-900">ข้อมูลผู้ขอเบิกและกำหนดรับของ</h2>
                        </div>
                        <span class="text-[11px] text-slate-400">ข้อมูลที่บันทึกไว้</span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        <!-- Requester Profile Strip -->
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50/80 border border-slate-100">
                            <div class="w-9 h-9 rounded-full bg-[#0B3D8D] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                {{ $initials }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs sm:text-sm font-semibold text-slate-900">{{ $req->requester_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $req->department }}</div>
                            </div>
                        </div>

                        <!-- Retroactive Mode Box (if applicable) -->
                        @if($req->is_retroactive)
                            <div class="rounded-xl border border-rose-300 bg-rose-50/70 p-4 space-y-2">
                                <div class="flex items-center gap-2 text-xs font-bold text-rose-800">
                                    <i class="fa-solid fa-clock-rotate-left text-rose-600"></i>
                                    <span>โหมดเบิกเร่งด่วน / เบิกย้อนหลัง (Retroactive Mode)</span>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-rose-800 mb-1">เหตุผลความจำเป็นที่ต้องเบิกย้อนหลัง</label>
                                    <div class="w-full p-2.5 rounded-lg border border-rose-200 bg-white text-xs text-slate-800">
                                        {{ $req->retroactive_reason ?: '—' }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">ฝ่าย/แผนก</label>
                                <div class="relative">
                                    <input type="text" value="{{ $req->department }}" readonly
                                           class="w-full h-10 pl-3 pr-9 rounded-lg border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-800 font-medium focus:outline-none">
                                    <i class="fa-solid fa-lock text-slate-400 text-[11px] absolute right-3 top-1/2 -translate-y-1/2"></i>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">
                                    {{ $req->is_retroactive ? 'วันที่ใช้งานจริง (ย้อนหลัง)' : 'วันที่ต้องการรับของ' }}
                                </label>
                                <div class="relative">
                                    <input type="text" value="{{ $fmtThaiDT($req->actual_used_date ?? $req->needed_date) }}" readonly
                                           class="w-full h-10 pl-3 pr-9 rounded-lg border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-800 font-medium tabular-nums focus:outline-none">
                                    <i class="fa-regular fa-calendar text-slate-400 text-xs absolute right-3 top-1/2 -translate-y-1/2"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1.5">เหตุผล / กิจกรรม</label>
                            <input type="text" value="{{ $req->reason }}" readonly
                                   class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-800 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1.5">หมายเหตุเพิ่มเติม</label>
                            <textarea rows="2" readonly
                                      class="w-full p-3 rounded-lg border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-700 focus:outline-none">{{ $req->note ?: '—' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: รายการวัสดุและอุปกรณ์ที่ขอเบิก -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">2</span>
                            <h2 class="text-sm font-semibold text-slate-900">รายการวัสดุที่ขอเบิก</h2>
                        </div>
                        <span class="text-xs font-semibold text-[#0B3D8D] tabular-nums">{{ count($items) }} รายการ • รวม {{ $fmtBaht($totalCost) }}</span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-3">
                        @foreach($items as $idx => $item)
                            <div class="p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($item['image']))
                                        <img src="{{ $item['image'] }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 bg-white shrink-0" alt="">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-indigo-50 text-[#0B3D8D] border border-indigo-100 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-box text-sm"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-xs sm:text-sm font-semibold text-slate-900">{{ $item['name'] }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 flex flex-wrap items-center gap-1.5">
                                            <span class="font-mono text-slate-400">{{ $item['code'] }}</span>
                                            <span>•</span>
                                            <span>{{ $item['category'] }}</span>
                                            <span>•</span>
                                            <span class="tabular-nums">ต้นทุน {{ $fmtBaht($item['unitCost']) }}/{{ $item['unit'] }}</span>
                                        </div>
                                        @if($item['returnDate'])
                                            <div class="mt-1.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10.5px] font-medium border {{ $item['returnStatus'] === 'คืนแล้ว' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-purple-50 text-purple-700 border-purple-200' }}">
                                                <i class="fa-solid fa-rotate-left text-[9px]"></i>
                                                <span>กำหนดคืน: {{ $fmtThaiDT($item['returnDate']) }} ({{ $item['returnStatus'] ?? 'รอคืนอุปกรณ์' }})</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="sm:text-right shrink-0 pl-15 sm:pl-0 tabular-nums">
                                    <div class="text-sm font-bold text-slate-900">{{ number_format($item['qty']) }} {{ $item['unit'] }}</div>
                                    <div class="text-xs font-semibold text-[#0B3D8D] mt-0.5">{{ $fmtBaht($item['lineCost']) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- CARD 3: ลายเซ็นอิเล็กทรอนิกส์ 4 ขั้นตอน -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">3</span>
                            <h2 class="text-sm font-semibold text-slate-900">ลายเซ็นอิเล็กทรอนิกส์ (e-Signature 4 ขั้นตอน)</h2>
                        </div>
                        <span class="text-[11px] font-semibold text-indigo-600 tabular-nums">ลงนามแล้ว {{ $step }}/4 ขั้น</span>
                    </div>

                    <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                        @foreach($sigSteps as $s)
                            @php $isDone = $step >= $s['num']; @endphp
                            <div class="p-3.5 rounded-xl border {{ $isDone ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50/60' }}">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="font-semibold text-slate-900">ขั้นที่ {{ $s['num'] }}: {{ $s['role'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $isDone ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-500' }}">
                                        {{ $isDone ? 'ลงนามแล้ว' : 'รอดำเนินการ' }}
                                    </span>
                                </div>
                                <div class="h-16 rounded-lg bg-white border border-slate-200/80 flex items-center justify-center overflow-hidden mb-2">
                                    @if(!empty($s['sig']))
                                        <img src="{{ $s['sig'] }}" class="max-h-14 object-contain" alt="signature">
                                    @else
                                        <span class="text-[11px] text-slate-300">{{ $isDone ? '(อนุมัติในระบบแล้ว)' : 'ยังไม่ได้ลงนาม' }}</span>
                                    @endif
                                </div>
                                <div class="space-y-0.5 text-[11px]">
                                    <div class="text-slate-700">ผู้ลงนาม: <strong>{{ $s['name'] ?: '—' }}</strong></div>
                                    <div class="text-slate-500 tabular-nums">เวลา: {{ $fmtThaiDT($s['at']) }}</div>
                                    @if(!empty($s['note']))
                                        <div class="text-slate-600 pt-0.5">หมายเหตุ: {{ $s['note'] }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT 4 COLS (Sticky): สรุปใบคำขอเบิก + ขั้นตอนการอนุมัติ 4 ระดับ -->
            <aside class="lg:col-span-4 lg:sticky lg:top-20 space-y-5">

                <!-- Live Summary Card -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-slate-900">สรุปใบคำขอเบิก</h3>
                        <span class="font-mono text-[11px] font-bold text-[#0B3D8D]">{{ $req->code }}</span>
                    </div>
                    <div class="p-5 space-y-4 text-xs">
                        <div class="space-y-2 pb-3 border-b border-slate-100">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">ฝ่าย/แผนก</span>
                                <span class="font-medium text-slate-900 text-right truncate">{{ $req->department }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">{{ $req->is_retroactive ? 'วันที่ใช้งานจริง' : 'วันที่ต้องการรับของ' }}</span>
                                <span class="font-medium text-slate-900 tabular-nums">{{ $fmtThaiDT($req->actual_used_date ?? $req->needed_date) }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">ผู้ขอเบิก</span>
                                <span class="font-medium text-slate-900">{{ $req->requester_name }}</span>
                            </div>
                        </div>

                        <div class="space-y-2 pb-3 border-b border-slate-100">
                            <div class="text-[11px] font-medium text-slate-500">รายการที่ขอเบิก ({{ count($items) }})</div>
                            @foreach($items as $item)
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-700 truncate">{{ $item['name'] }}</span>
                                    <span class="font-semibold text-slate-900 tabular-nums shrink-0">{{ number_format($item['qty']) }} {{ $item['unit'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between text-xs pt-0.5">
                            <span class="font-semibold text-slate-700">มูลค่าเบิกรวมทั้งสิ้น</span>
                            <span class="text-base font-bold text-[#0B3D8D] tabular-nums">{{ $fmtBaht($totalCost) }}</span>
                        </div>
                    </div>
                </div>

                <!-- 4-Step Approval Timeline Card -->
                <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-xs">
                    <h3 class="text-sm font-semibold text-slate-900 mb-4">ขั้นตอนการอนุมัติ 4 ระดับ</h3>
                    <ol class="relative border-l border-slate-200 ml-2.5 space-y-4 text-xs">
                        @foreach($sigSteps as $s)
                            @php
                                $done = $step >= $s['num'];
                                $current = $step + 1 === $s['num'];
                            @endphp
                            <li class="pl-5 relative">
                                <span class="w-4 h-4 rounded-full text-[9px] font-bold flex items-center justify-center absolute -left-2 top-0.5 ring-4 ring-white {{ $done ? 'bg-emerald-500 text-white' : ($current ? 'bg-[#0B3D8D] text-white' : 'bg-slate-200 text-slate-600') }}">
                                    @if($done)
                                        <i class="fa-solid fa-check text-[8px]"></i>
                                    @else
                                        {{ $s['num'] }}
                                    @endif
                                </span>
                                <div class="font-semibold {{ $done ? 'text-emerald-700' : ($current ? 'text-[#0B3D8D]' : 'text-slate-700') }}">
                                    {{ $s['title'] }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    @if($done && !empty($s['name']))
                                        {{ $s['name'] }} • {{ $fmtThaiDT($s['at']) }}
                                    @else
                                        {{ $s['desc'] }}
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

            </aside>
        </div>
    </main>

    <div class="no-print">
        @include('partials.footer', ['topMargin' => 'mt-12'])
    </div>

</body>
</html>
