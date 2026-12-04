<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มคำขอจัดทำสื่อ {{ $req->request_code }} — Kumwell CC Media</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        html, body { overflow-x: clip; }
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
    $fmtThaiDate = function ($val, $withTime = false) {
        if (!$val) return '—';
        $str = $val instanceof \Carbon\Carbon
            ? $val->timezone('Asia/Bangkok')->format('Y-m-d H:i:s')
            : trim((string) $val);
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?/', $str, $m)) {
            $months = [1 => 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
            $y = (int) $m[1] + 543;
            $mo = $months[(int) $m[2]] ?? $m[2];
            $d = (int) $m[3];
            if ($withTime && !empty($m[4]) && !empty($m[5])) {
                return "{$d} {$mo} {$y} {$m[4]}:{$m[5]} น.";
            }
            return "{$d} {$mo} {$y}";
        }
        return $str;
    };

    $nameParts = preg_split('/\s+/u', trim((string) $req->requester_name));
    $initials = count($nameParts) >= 2
        ? mb_substr($nameParts[0], 0, 1, 'UTF-8') . mb_substr($nameParts[1], 0, 1, 'UTF-8')
        : mb_substr((string) $req->requester_name, 0, 2, 'UTF-8');

    $typeLabel = $slaRules[$req->media_type]['label'] ?? $req->media_type;
    $step = (int) ($req->approval_step ?? 1);
    $channels = is_array($req->channels) ? $req->channels : [];
    $files = is_array($req->reference_files) ? $req->reference_files : [];

    $compLabel = match ($req->completeness_status) {
        'complete'   => 'ข้อมูลครบ',
        'need_info'  => 'รอข้อมูลเพิ่ม (' . (int) $req->info_request_count . ' ครั้ง)',
        'incomplete' => 'ไม่ครบ ไม่อนุมัติ หรือยกเลิก',
        default      => 'รอตรวจสอบ',
    };

    $sigSteps = [
        [
            'num'   => 1,
            'title' => 'ผู้ร้องขอส่งบรีฟ & ลงนาม',
            'role'  => 'ผู้ร้องขอ',
            'desc'  => 'กรอกบรีฟ แนบไฟล์อ้างอิง และเซ็นส่งคำขอ',
            'name'  => $req->requester_name,
            'sig'   => $req->requester_signature,
            'at'    => $req->requested_at,
            'note'  => $req->note,
        ],
        [
            'num'   => 2,
            'title' => 'ผู้จัดการฝ่ายของผู้ร้องขอ',
            'role'  => 'ผู้จัดการฝ่าย',
            'desc'  => 'พิจารณาอนุมัติความจำเป็นพร้อมหมายเหตุ',
            'name'  => $req->head_signer_name ?: $req->head_approver_name,
            'sig'   => $req->head_signature,
            'at'    => $req->head_signed_at,
            'note'  => $req->head_note,
        ],
        [
            'num'   => 3,
            'title' => 'ผู้จัดการฝ่าย CC อนุมัติ',
            'role'  => 'ผู้จัดการฝ่าย CC',
            'desc'  => 'ตรวจสอบความครบถ้วนและมอบหมายผลิตสื่อ',
            'name'  => $req->manager_cc_signer_name,
            'sig'   => $req->manager_cc_signature,
            'at'    => $req->manager_cc_signed_at,
            'note'  => $req->manager_cc_note,
        ],
    ];
@endphp
<body class="bg-[#F8F9FC] text-slate-800 antialiased font-sans min-h-screen flex flex-col">

    <!-- TOP BAR -->
    <header class="no-print bg-gradient-to-r from-[#0B3D8D] via-[#093275] to-[#072457] text-white border-b border-[#051B42] shadow-md sticky top-0 z-40">
        <div class="w-full px-5 sm:px-8 lg:px-12 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/media') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-clapperboard text-sm"></i>
                </div>
                <div class="leading-tight">
                    <div class="font-bold text-sm sm:text-[16px] tracking-tight text-white">Kumwell CC Media</div>
                    <div class="text-[10px] font-medium text-amber-300/90 tracking-wide">แบบฟอร์มคำขอจัดทำสื่อ (Read-Only)</div>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                <button type="button" onclick="window.print()"
                        class="px-3.5 py-2 rounded-lg bg-[#FFB800] hover:bg-amber-400 text-[#072457] text-xs font-bold shadow-xs inline-flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-print text-[11px]"></i>
                    <span class="hidden sm:inline">พิมพ์แบบฟอร์ม</span>
                </button>
                <a href="{{ url('/estock?view=media_requests') }}"
                   class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>กลับหน้ารายการ</span>
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN FORM-STYLE VIEW -->
    <main class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-6 sm:py-8 flex-1 w-full space-y-5">

        <!-- Page Header Card (Exact /media?view=form style) -->
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-base shadow-sm shrink-0">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-base sm:text-lg font-bold text-slate-900">แบบฟอร์มขอจัดทำสื่อ &amp; บรีฟงาน</h1>
                        <span class="px-2.5 py-0.5 rounded-md bg-indigo-100 text-[#072457] border border-indigo-300 font-mono text-xs font-bold">{{ $req->request_code }}</span>
                        @if($req->is_retroactive)
                            <span class="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10.5px] font-bold">คำขอย้อนหลัง</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        ส่งคำขอเมื่อ {{ $fmtThaiDate($req->requested_at, true) }} • SLA {{ $req->sla_days }} วันทำการ
                        @if($req->revision_count > 0)
                            • แก้ไขแล้ว {{ $req->revision_count }} ครั้ง (+{{ $req->extra_days }} วันทำการ)
                        @endif
                    </p>
                </div>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full border text-xs font-bold self-start sm:self-auto
                {{ $req->status === 'เสร็จสิ้น' ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : ($req->status === 'ยกเลิก' ? 'bg-rose-100 text-rose-900 border-rose-300' : ($req->status === 'กำลังดำเนินงาน' || $req->status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-indigo-100 text-[#072457] border-indigo-300' : 'bg-amber-100 text-amber-900 border-amber-300')) }}">
                <span class="w-2 h-2 rounded-full {{ $req->status === 'เสร็จสิ้น' ? 'bg-emerald-600' : ($req->status === 'ยกเลิก' ? 'bg-rose-600' : ($req->status === 'กำลังดำเนินงาน' || $req->status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-[#0B3D8D]' : 'bg-amber-500')) }}"></span>
                <span>{{ $req->status }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- LEFT 8 COLS: Read-Only Form Sections -->
            <div class="lg:col-span-8 space-y-5">

                <!-- SECTION 1: ข้อมูลผู้ขอและประเภทสื่อ -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-50 text-[#0B3D8D] text-xs font-bold flex items-center justify-center">1</span>
                            <h2 class="text-sm font-semibold text-slate-900">ข้อมูลผู้ขอและประเภทสื่อที่ต้องการ</h2>
                        </div>
                        @if($req->duplicated_from_code)
                            <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-[#0B3D8D] border border-indigo-200 text-[11px] font-semibold">
                                คัดลอกจาก {{ $req->duplicated_from_code }}
                            </span>
                        @endif
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-[#0B3D8D] text-[#FFB800] text-xs font-bold flex items-center justify-center shrink-0">{{ $initials }}</div>
                                <div class="min-w-0">
                                    <div class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $req->requester_name }}</div>
                                    <div class="text-[11px] text-slate-500 truncate">{{ $req->department_name }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10.5px] font-semibold shrink-0">ผู้ร้องขอ</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ชื่อเล่นผู้บรีฟ</label>
                                <div class="h-10 px-3 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center text-slate-800 font-medium">{{ $req->requester_nickname ?: '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ฝ่าย / แผนก</label>
                                <div class="h-10 px-3 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center text-slate-800 font-medium">{{ $req->department_name }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ประเภทสื่อ</label>
                                <div class="h-10 px-3 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center text-slate-800 font-semibold">{{ $typeLabel }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">รูปแบบ / ประเภทย่อย</label>
                                <div class="h-10 px-3 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center text-slate-800 font-semibold">{{ $req->media_subtype }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">วันที่ต้องการรับงาน (Deadline)</label>
                                <div class="h-10 px-3 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center text-[#0B3D8D] font-bold tabular-nums">{{ $fmtThaiDate($req->deadline_date) }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ระดับความเร่งด่วน</label>
                                <div class="h-10 px-3 rounded-lg border border-slate-200 bg-slate-50/70 flex items-center font-semibold {{ $req->urgency === 'เร่งด่วน' ? 'text-rose-700' : 'text-slate-800' }}">{{ $req->urgency }}</div>
                            </div>
                        </div>

                        @if($req->is_retroactive)
                            <div class="rounded-xl border border-rose-300 bg-rose-50/80 p-4 space-y-2 text-xs">
                                <div class="font-bold text-rose-800 flex items-center gap-2">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    <span>โหมดคำขอย้อนหลัง / เร่งด่วนพิเศษ (Retroactive Mode)</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                    <div><span class="text-rose-700">วันที่ใช้งานจริง:</span> <strong class="text-rose-950">{{ $fmtThaiDate($req->actual_used_date) }}</strong></div>
                                    <div><span class="text-rose-700">เหตุผลความจำเป็น:</span> <strong class="text-rose-950">{{ $req->retroactive_reason ?: '—' }}</strong></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- SECTION 2: รายละเอียดบรีฟงาน -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-indigo-50 text-[#0B3D8D] text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="text-sm font-semibold text-slate-900">รายละเอียดบรีฟงาน (Creative &amp; Graphic Brief)</h2>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4 text-xs sm:text-sm">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">ชื่องาน / ชื่อโปรเจกต์</label>
                            <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 font-bold text-slate-900">{{ $req->title }}</div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">จุดประสงค์การใช้งาน</label>
                            <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 text-slate-800">{{ $req->purpose ?: '—' }}</div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">ช่องทางเผยแพร่</label>
                            <div class="flex flex-wrap gap-2">
                                @forelse($channels as $ch)
                                    <span class="px-3 py-1 rounded-full bg-[#0B3D8D] text-white text-xs font-semibold inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-check text-[10px] text-[#FFB800]"></i>
                                        <span>{{ $ch }}</span>
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">— ไม่ได้ระบุ —</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ขนาดชิ้นงาน / สัดส่วน</label>
                                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 text-slate-800 font-medium">{{ $req->dimensions ?: '—' }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ข้อความพาดหัวหลัก (Headline)</label>
                                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 text-slate-900 font-semibold">{{ $req->headline ?: '—' }}</div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">ข้อความรอง (Sub-headline)</label>
                            <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 text-slate-800">{{ $req->sub_headline ?: '—' }}</div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">รายละเอียดเนื้อหา (Detail)</label>
                            <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 text-slate-800 whitespace-pre-line leading-relaxed">{{ $req->detail ?: '—' }}</div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">หมายเหตุเพิ่มเติม (Note)</label>
                            <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 text-slate-800 whitespace-pre-line">{{ $req->note ?: '—' }}</div>
                        </div>

                        @if(count($files) > 0)
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">ไฟล์อ้างอิงที่แนบ ({{ count($files) }} ไฟล์)</label>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($files as $f)
                                        <a href="{{ $f['url'] ?? '#' }}" target="_blank"
                                           class="px-3 py-2 rounded-lg bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-[#0B3D8D] text-xs font-semibold inline-flex items-center gap-2 transition-colors">
                                            <i class="fa-solid fa-paperclip text-[11px]"></i>
                                            <span>{{ $f['name'] ?? 'ไฟล์แนบ' }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- SECTION 3: Mockup Layout Preview -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold flex items-center justify-center"><i class="fa-solid fa-eye text-[10px]"></i></span>
                            <h2 class="text-sm font-semibold text-slate-900">ตัวอย่างการจัดวาง (Mockup Layout Preview)</h2>
                        </div>
                        <span class="text-[11px] text-slate-400">{{ $req->dimensions ?: 'Standard CI' }}</span>
                    </div>
                    <div class="p-5 sm:p-6 bg-slate-50/70">
                        <div class="max-w-md mx-auto rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-gradient-to-br from-[#0B3D8D] via-[#093072] to-[#051B42] text-white p-6 relative">
                            <div class="relative z-10 space-y-3">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FFB800] text-[#072457] font-bold uppercase">{{ $req->media_subtype }}</span>
                                    <span class="text-amber-300/90 font-semibold">KUMWELL CORP</span>
                                </div>
                                <div class="pt-2">
                                    <div class="text-lg sm:text-xl font-extrabold leading-snug text-white">{{ $req->headline ?: $req->title }}</div>
                                    @if($req->sub_headline)
                                        <div class="text-xs text-amber-300 font-medium mt-1">{{ $req->sub_headline }}</div>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-200/90 leading-relaxed border-t border-white/15 pt-2.5">{{ $req->detail ?: '—' }}</p>
                                <div class="pt-2 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-300">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($channels as $ch)
                                            <span class="px-2 py-0.5 rounded bg-white/10 text-white">{{ $ch }}</span>
                                        @endforeach
                                    </div>
                                    <span class="text-amber-300 font-semibold tabular-nums">ส่ง {{ $fmtThaiDate($req->deadline_date) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: 3-Step e-Signature & Comments -->
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-indigo-50 text-[#0B3D8D] text-xs font-bold flex items-center justify-center">3</span>
                        <h2 class="text-sm font-semibold text-slate-900">ลายเซ็นดิจิทัลและการอนุมัติ 3 ขั้นตอน</h2>
                    </div>
                    <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        @foreach($sigSteps as $s)
                            @php $signed = $step >= $s['num'] && ($s['at'] || $s['sig']); @endphp
                            <div class="rounded-xl border p-4 flex flex-col justify-between {{ $signed ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50/50' }}">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold text-slate-900">ขั้นที่ {{ $s['num'] }} • {{ $s['role'] }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $signed ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $signed ? 'ลงนามแล้ว' : 'รอดำเนินการ' }}
                                        </span>
                                    </div>
                                    <div class="h-20 rounded-lg bg-white border border-slate-200 flex items-center justify-center overflow-hidden my-2">
                                        @if($s['sig'])
                                            <img src="{{ $s['sig'] }}" alt="ลายเซ็น {{ $s['role'] }}" class="max-h-16 object-contain">
                                        @elseif($signed)
                                            <span class="text-[11px] font-semibold text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>อนุมัติในระบบแล้ว</span>
                                        @else
                                            <span class="text-[11px] text-slate-400">รอลงนาม</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="space-y-0.5 text-[11px] pt-1">
                                    <div class="font-semibold text-slate-800">{{ $s['name'] ?: '—' }}</div>
                                    <div class="text-slate-400 tabular-nums">{{ $fmtThaiDate($s['at'], true) }}</div>
                                    @if($s['note'])
                                        <div class="text-slate-600 pt-1 italic">"{{ $s['note'] }}"</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($req->comments->count() > 0)
                        <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 space-y-2.5 text-xs">
                            <div class="font-bold text-slate-800 pt-3">ประวัติคอมเมนต์ / การขอข้อมูลเพิ่มเติม ({{ $req->comments->count() }})</div>
                            @foreach($req->comments as $c)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="font-bold text-slate-900">{{ $c->author_name }} @if($c->author_role)<span class="font-normal text-slate-500">• {{ $c->author_role }}</span>@endif</span>
                                        <span class="text-slate-400 tabular-nums">{{ $fmtThaiDate($c->created_at, true) }}</span>
                                    </div>
                                    <div class="text-slate-700 mt-1">{{ $c->message }}</div>
                                    @if(!empty($c->attachments) && is_array($c->attachments))
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach($c->attachments as $att)
                                                <a href="{{ $att['url'] ?? '#' }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:border-indigo-400 p-1.5 transition-colors">
                                                    @if(!empty($att['isImage']))
                                                        <img src="{{ $att['url'] }}" alt="{{ $att['name'] ?? '' }}" class="w-10 h-10 rounded object-cover">
                                                    @else
                                                        <span class="w-6 h-6 rounded bg-rose-50 text-rose-600 flex items-center justify-center"><i class="fa-solid fa-file-pdf text-[10px]"></i></span>
                                                    @endif
                                                    <span class="text-[11px] font-semibold text-[#0B3D8D] max-w-[150px] truncate pr-1">{{ $att['name'] ?? 'ไฟล์แนบ' }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT 4 COLS: Sticky Summary Sidebar -->
            <aside class="lg:col-span-4 lg:sticky lg:top-20 space-y-5">
                <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-900">สรุปคำขอจัดทำสื่อ</h3>
                        <span class="font-mono text-xs font-bold text-[#0B3D8D]">{{ $req->request_code }}</span>
                    </div>
                    <dl class="space-y-2.5 text-xs">
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">ประเภทสื่อ</dt>
                            <dd class="font-semibold text-slate-900 text-right">{{ $typeLabel }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">รูปแบบ</dt>
                            <dd class="font-medium text-slate-800 text-right">{{ $req->media_subtype }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">ผลตรวจข้อมูล</dt>
                            <dd class="font-bold text-slate-900 text-right">{{ $compLabel }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">SLA มาตรฐาน</dt>
                            <dd class="font-bold text-[#0B3D8D] tabular-nums">{{ $req->sla_days }} วันทำการ</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">กำหนดส่ง</dt>
                            <dd class="font-bold text-slate-900 tabular-nums">{{ $fmtThaiDate($req->deadline_date) }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">ผู้ขอ / ฝ่าย</dt>
                            <dd class="font-medium text-slate-800 text-right">{{ $req->requester_name }}<br><span class="text-[11px] text-slate-500">{{ $req->department_name }}</span></dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3.5">
                    <h3 class="text-sm font-bold text-slate-900">ขั้นตอนการอนุมัติ 3 ระดับ</h3>
                    <ol class="space-y-3 text-xs">
                        @foreach($sigSteps as $s)
                            @php $done = $step >= $s['num']; @endphp
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5 {{ $done ? 'bg-[#0B3D8D] text-white' : 'bg-slate-200 text-slate-600' }}">
                                    @if($done)<i class="fa-solid fa-check text-[9px]"></i>@else{{ $s['num'] }}@endif
                                </span>
                                <div>
                                    <div class="font-semibold {{ $done ? 'text-slate-900' : 'text-slate-500' }}">{{ $s['title'] }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $s['desc'] }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </main>

    @include('partials.footer', ['waveColor' => 'text-[#F8F9FC]'])
</body>
</html>
