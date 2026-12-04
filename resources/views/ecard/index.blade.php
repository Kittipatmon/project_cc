<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Business Card System • ระบบนามบัตรอิเล็กทรอนิกส์แบบครบวงจร</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kumwell: {
                            blue: '#0B47A4',
                            emerald: '#059669',
                            gold: '#FFB800'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'Prompt', 'sans-serif'],
                        prompt: ['Prompt', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        main .bg-white[class*="rounded-xl"][class*="border"],
        main .bg-white[class*="rounded-2xl"][class*="border"] {
            box-shadow: 0 4px 16px -4px rgba(11, 61, 141, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.045);
        }
    </style>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-prompt" x-data="ecardApp()">

    <!-- TOP GLOBAL SYSTEM SWITCHER (ชัดเจน แยกหน้าแต่ละระบบ ป้องกันการสับสน) -->
    <div class="bg-[#04122B] text-white text-[11px] py-2 px-4 sm:px-8 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-slate-300">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-white font-semibold">Kumwell CC Digital Hub:</span>
                <span>โครงการ 3 ระบบดิจิทัลสื่อสารองค์กร</span>
            </div>
            
            <div class="flex items-center gap-1.5 sm:gap-2">
                <a href="{{ url('/') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-white/20 text-slate-200 transition-colors">
                    <i class="fa-solid fa-home text-[10px] mr-1"></i> หน้าหลัก
                </a>
                <span class="text-slate-600">|</span>
                <a href="{{ url('/estock') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-amber-400 hover:text-slate-950 text-slate-200 transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-boxes-stacked text-[10px]"></i> ระบบที่ 1: eStock (คลัง)
                </a>
                <a href="{{ url('/media') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-cyan-500 hover:text-slate-950 text-slate-200 transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-stopwatch-20 text-[10px]"></i> ระบบที่ 2: CC Media
                </a>
                <span class="px-2.5 py-1 rounded bg-emerald-500 text-slate-950 font-bold shadow-sm flex items-center gap-1">
                    <i class="fa-solid fa-address-card text-[10px]"></i> ระบบที่ 3: e-Card (นามบัตร)
                </span>
                <a href="{{ url('/checklist') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-white/20 text-slate-200 transition-colors">
                    Checklist (47 ข้อ)
                </a>
            </div>
        </div>
    </div>

    <!-- TOP SYSTEM NAVBAR -->
    <header class="bg-[#04241B] text-white border-b border-white/10 sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition-colors p-1 rounded-lg">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="w-8 h-8 rounded-lg bg-emerald-500 text-slate-950 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-address-card text-sm"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm tracking-tight flex items-center gap-2">
                            <span>e-Business Card System</span>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">
                                ระบบที่ 3
                            </span>
                        </div>
                        <p class="text-[10px] text-slate-300">ระบบนามบัตรอิเล็กทรอนิกส์ & เชื่อมต่อ CRM</p>
                    </div>
                </div>

                <nav class="hidden md:flex items-center gap-2 text-xs font-medium">
                    <a href="{{ url('/') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">หน้าแรก</a>
                    <a href="{{ url('/estock') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">eStock</a>
                    <a href="{{ url('/media') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">CC Media</a>
                    <a href="{{ url('/ecard') }}" class="px-3 py-1.5 rounded-lg bg-emerald-500 text-slate-950 font-bold">e-Card</a>
                    <a href="{{ url('/checklist') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">Checklist</a>
                </nav>

                <div class="flex items-center gap-2">
                    <button @click="showRequestCardModal = true" class="px-3.5 py-1.5 rounded-full bg-emerald-400 text-slate-950 text-xs font-bold hover:bg-emerald-300 transition-all flex items-center gap-1.5 shadow">
                        <i class="fa-solid fa-id-badge text-xs"></i> ขอออกนามบัตรใหม่
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO HEADER -->
    <section class="bg-gradient-to-r from-[#064E3B] to-[#022C22] text-white py-12 px-5 sm:px-8 lg:px-12 relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-white/10 text-emerald-300 border border-white/10 inline-block">
                        อ้างอิงเอกสาร: หน้า 11–12
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                        โครงการระบบนามบัตรอิเล็กทรอนิกส์แบบครบวงจร
                    </h1>
                    <p class="text-slate-200 text-xs sm:text-sm font-light leading-relaxed">
                        แชร์นามบัตรผ่าน QR Code และ URL ไม่ต้องใช้กระดาษ ผูกกับฐานข้อมูลพนักงาน 
                        พร้อมระบบจัดเก็บข้อมูลลูกค้าเพื่อเชื่อมต่อระบบบริหารความสัมพันธ์ลูกค้า (CRM) ในอนาคต
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs shrink-0">
                    <div class="p-3 bg-white/10 rounded-xl border border-white/10 backdrop-blur-sm">
                        <div class="text-slate-300 text-[10px]">ระยะเวลาออกนามบัตร</div>
                        <div class="text-xl font-black text-emerald-300">7 วัน → 1 วัน</div>
                    </div>
                    <div class="p-3 bg-white/10 rounded-xl border border-white/10 backdrop-blur-sm">
                        <div class="text-slate-300 text-[10px]">ติดตามลูกค้า (Follow-up)</div>
                        <div class="text-xl font-black text-amber-300">≥ 90%</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN BODY -->
    <main class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-10 space-y-12">

        <!-- INTERACTIVE VIRTUAL CARD PREVIEW & CRM LEAD CAPTURE -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Interactive Card Mockup -->
            <div class="lg:col-span-5 bg-gradient-to-br from-[#0B2545] to-[#041E3A] rounded-3xl p-6 text-white shadow-xl border border-emerald-500/30">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-500 flex items-center justify-center text-slate-950 font-black text-xs">
                            K
                        </div>
                        <span class="font-extrabold text-sm tracking-tight">KUMWELL PLC</span>
                    </div>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300">
                        Official Template
                    </span>
                </div>

                <!-- Card Body -->
                <div class="my-6 text-center">
                    <div class="w-20 h-20 rounded-full bg-slate-700 border-2 border-emerald-400 mx-auto flex items-center justify-center text-3xl text-slate-200 mb-3 shadow-lg">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h3 class="font-bold text-lg text-white" x-text="cardData.name">สมเกียรติ มุ่งมั่นงาน</h3>
                    <p class="text-xs text-emerald-400 font-medium" x-text="cardData.position">ผู้จัดการฝ่ายพัฒนาธุรกิจ (Business Development)</p>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="cardData.dept">ฝ่ายการตลาดและพัฒนาธุรกิจ • Kumwell Corp</p>
                </div>

                <!-- Dynamic QR Code Container -->
                <div class="bg-white p-4 rounded-2xl flex items-center justify-between text-slate-900 shadow-lg">
                    <div class="w-20 h-20 bg-slate-100 rounded-xl border border-slate-200 flex items-center justify-center text-3xl text-slate-900">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="text-left text-xs space-y-1">
                        <div class="font-bold text-slate-900">แชร์ผ่าน QR Code หรือ Link</div>
                        <div class="text-[11px] text-slate-500">ลูกค้าสแกนเพื่อบันทึกข้อมูลติดต่อลงสมาร์ทโฟน</div>
                        <div class="text-emerald-700 font-bold text-[10px] flex items-center gap-1">
                            <i class="fa-solid fa-cloud-arrow-up text-[9px]"></i> ซิงก์ Lead สู่ระบบ CRM ทันที
                        </div>
                    </div>
                </div>

                <!-- Contact details on card -->
                <div class="mt-4 pt-3 border-t border-slate-700 space-y-2 text-xs text-slate-300">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-emerald-400 w-4"></i>
                        <span x-text="cardData.phone">02-954-3455 ต่อ 123</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-emerald-400 w-4"></i>
                        <span x-text="cardData.email">somkiat.m@kumwell.com</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-globe text-emerald-400 w-4"></i>
                        <span>www.kumwell.com</span>
                    </div>
                </div>
            </div>

            <!-- Right: CRM Lead Capture Simulator -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">CRM Lead Ingestion Engine</span>
                        <h2 class="text-lg font-bold text-slate-900 mt-0.5">จำลองหน้าจอฝั่งลูกค้าหลังสแกน QR Code</h2>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-800">
                        Customer View
                    </span>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    เมื่อลูกค้าสแกน QR Code บนมือถือ ระบบจะเปิดหน้าข้อมูลติดต่อของพนักงาน พร้อมฟอร์มให้ลูกค้ากรอกข้อมูลเพื่อเชื่อมต่อ 
                    ข้อมูลจะถูกบันทึกลงฐานข้อมูลกลางเพื่อนำไปใช้ในงาน CRM และแจ้งเตือน Reminder แก่ทีมขาย
                </p>

                <!-- Prospect Input Simulation -->
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3 text-xs">
                    <div class="font-bold text-slate-800 text-xs">กรอกข้อมูลผู้ติดต่อ (ลูกค้า):</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-slate-600 font-semibold mb-1">ชื่อ–นามสกุล *</label>
                            <input type="text" x-model="leadForm.name" class="w-full p-2 rounded-lg border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-slate-600 font-semibold mb-1">เบอร์โทรศัพท์ *</label>
                            <input type="text" x-model="leadForm.phone" class="w-full p-2 rounded-lg border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-slate-600 font-semibold mb-1">อีเมลติดต่อ *</label>
                            <input type="email" x-model="leadForm.email" class="w-full p-2 rounded-lg border border-slate-300 bg-white">
                        </div>
                        <div>
                            <label class="block text-slate-600 font-semibold mb-1">ชื่อบริษัท / องค์กร *</label>
                            <input type="text" x-model="leadForm.company" class="w-full p-2 rounded-lg border border-slate-300 bg-white">
                        </div>
                    </div>

                    <button type="button" @click="saveLeadToCRM()" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cloud-arrow-up"></i> บันทึกข้อมูลและซิงก์เข้าสู่ CRM ทันที
                    </button>
                </div>

                <!-- Captured Leads Table Simulator -->
                <div class="pt-3">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-bold text-xs text-slate-800">รายการข้อมูลลูกค้าล่าสุดที่บันทึกผ่านระบบ (Leads):</h4>
                        <span class="text-[10px] text-slate-400">อัปเดตเรียลไทม์</span>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-hidden">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-100 font-semibold text-slate-700">
                                <tr>
                                    <th class="p-2.5">ชื่อลูกค้า</th>
                                    <th class="p-2.5">บริษัท</th>
                                    <th class="p-2.5">พนักงานเจ้าของบัตร</th>
                                    <th class="p-2.5 text-center">Follow-up Reminder</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr>
                                    <td class="p-2.5 font-bold text-slate-800">คุณธนกฤต วิศวกรรม</td>
                                    <td class="p-2.5 text-slate-600">Mega Projects Co., Ltd.</td>
                                    <td class="p-2.5 text-blue-700">สมเกียรติ มุ่งมั่นงาน</td>
                                    <td class="p-2.5 text-center"><span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">เตือนติดตามใน 3 วัน</span></td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-slate-800">ดร. ปิยะวัฒน์ โครงสร้าง</td>
                                    <td class="p-2.5 text-slate-600">Thai Electric Power Group</td>
                                    <td class="p-2.5 text-blue-700">สมเกียรติ มุ่งมั่นงาน</td>
                                    <td class="p-2.5 text-center"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">ติดต่อเรียบร้อยแล้ว</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </section>

        <!-- 4-STEP APPROVAL FOR CARD ISSUANCE -->
        <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">ขั้นตอนการขอออกนามบัตรออนไลน์ (4 ขั้นตอน)</h2>
                    <p class="text-xs text-slate-500">ผูกกับฐานข้อมูลพนักงานและออก QR Code ทันทีเมื่อได้รับการอนุมัติ</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-emerald-50 text-emerald-800">
                    ลดเวลาจาก 7 วัน → 1 วัน
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                    <div class="w-7 h-7 rounded-full bg-slate-700 text-white font-bold text-xs flex items-center justify-center mx-auto mb-2">1</div>
                    <h4 class="font-bold text-slate-800 text-sm">พนักงานที่ร้องขอ</h4>
                    <p class="text-[11px] text-slate-500 mt-1">กรอกฟอร์มอัตโนมัติ (ผูกกับฐานข้อมูลพนักงาน)</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                    <div class="w-7 h-7 rounded-full bg-slate-700 text-white font-bold text-xs flex items-center justify-center mx-auto mb-2">2</div>
                    <h4 class="font-bold text-slate-800 text-sm">หัวหน้างาน</h4>
                    <p class="text-[11px] text-slate-500 mt-1">ตรวจสอบตำแหน่ง ฝ่าย และความจำเป็นในการใช้งาน</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                    <div class="w-7 h-7 rounded-full bg-slate-700 text-white font-bold text-xs flex items-center justify-center mx-auto mb-2">3</div>
                    <h4 class="font-bold text-slate-800 text-sm">Admin ฝ่าย CC</h4>
                    <p class="text-[11px] text-slate-500 mt-1">ตรวจสอบความถูกต้องตาม Corporate Identity และ Template</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-center">
                    <div class="w-7 h-7 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center mx-auto mb-2">4</div>
                    <h4 class="font-bold text-emerald-950 text-sm">ผู้จัดการฝ่าย CC</h4>
                    <p class="text-[11px] text-emerald-800 mt-1 font-bold">อนุมัติ → ระบบสร้างไฟล์และ QR Code ทันที</p>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-8 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            <p>e-Business Card System • ฝ่ายสื่อสารองค์กร (CC) บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)</p>
            <div class="mt-2 space-x-4">
                <a href="{{ url('/') }}" class="text-emerald-700 hover:underline">หน้าแรก</a>
                <a href="{{ url('/estock') }}" class="text-emerald-700 hover:underline">Kumwell eStock</a>
                <a href="{{ url('/media') }}" class="text-emerald-700 hover:underline">CC Media Request</a>
                <a href="{{ url('/checklist') }}" class="text-emerald-700 hover:underline">Checklist ขอบเขตระบบ</a>
            </div>
        </div>
    </footer>

    <script>
        function ecardApp() {
            return {
                cardData: {
                    name: 'สมเกียรติ มุ่งมั่นงาน',
                    position: 'ผู้จัดการฝ่ายพัฒนาธุรกิจ (Business Development)',
                    dept: 'ฝ่ายการตลาดและพัฒนาธุรกิจ',
                    phone: '02-954-3455 ต่อ 123',
                    email: 'somkiat.m@kumwell.com'
                },
                leadForm: {
                    name: 'คุณธนกฤต วิศวกรรม',
                    phone: '089-123-4567',
                    email: 'thanakrit@megaproject.co.th',
                    company: 'Mega Projects Co., Ltd.'
                },
                saveLeadToCRM() {
                    alert('ข้อมูลลูกค้า ' + this.leadForm.name + ' ถูกบันทึกเข้าสู่ฐานข้อมูล CRM เรียบร้อย พร้อมตั้งแจ้งเตือน Reminder ติดตามผล!');
                }
            }
        }
    </script>
</body>
</html>
