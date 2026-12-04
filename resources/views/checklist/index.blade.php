<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist & สรุปความต้องการ • 3 ระบบดิจิทัล CC Kumwell</title>
    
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
                            indigo: '#4338CA',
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
<body class="bg-slate-50 text-slate-800 antialiased font-prompt" x-data="checklistApp()">

    <!-- TOP GLOBAL SYSTEM SWITCHER (ชัดเจน แยกหน้าแต่ละระบบ ป้องกันการสับสน) -->
    <div class="bg-[#04122B] text-white text-[11px] py-2 px-4 sm:px-8 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-slate-300">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                <span class="text-white font-semibold">Kumwell CC Digital Hub:</span>
                <span>โครงการ 3 ระบบดิจิทัลสื่อสารองค์กร</span>
            </div>
            
            <div class="flex items-center gap-1.5 sm:gap-2">
                <a href="{{ url('/') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-white/20 text-slate-200 transition-colors">
                    <i class="fa-solid fa-home text-[10px] mr-1"></i> หน้าหลัก
                </a>
                <span class="text-slate-600">|</span>
                <a href="{{ url('/estock') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-amber-400 hover:text-slate-950 text-slate-200 transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-boxes-stacked text-[10px]"></i> ระบบที่ 1: eStock
                </a>
                <a href="{{ url('/media') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-cyan-500 hover:text-slate-950 text-slate-200 transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-stopwatch-20 text-[10px]"></i> ระบบที่ 2: CC Media
                </a>
                <a href="{{ url('/ecard') }}" class="px-2.5 py-1 rounded bg-white/10 hover:bg-emerald-500 hover:text-slate-950 text-slate-200 transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-address-card text-[10px]"></i> ระบบที่ 3: e-Card
                </a>
                <span class="px-2.5 py-1 rounded bg-indigo-500 text-white font-bold shadow-sm flex items-center gap-1">
                    <i class="fa-solid fa-clipboard-check text-[10px]"></i> Checklist (47 ข้อ)
                </span>
            </div>
        </div>
    </div>

    <!-- TOP SYSTEM NAVBAR -->
    <header class="bg-[#1E1B4B] text-white border-b border-white/10 sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition-colors p-1 rounded-lg">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center font-bold">
                        <i class="fa-solid fa-clipboard-check text-sm"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm tracking-tight flex items-center gap-2">
                            <span>Requirement Checklist & Q&A</span>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-indigo-400/20 text-indigo-300 border border-indigo-400/30">
                                47 ข้อกำหนด
                            </span>
                        </div>
                        <p class="text-[10px] text-slate-300">รายการตรวจสอบความต้องการ & 40 ประเด็นยืนยันก่อนพัฒนา</p>
                    </div>
                </div>

                <nav class="hidden md:flex items-center gap-2 text-xs font-medium">
                    <a href="{{ url('/') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">หน้าแรก</a>
                    <a href="{{ url('/estock') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">eStock</a>
                    <a href="{{ url('/media') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">CC Media</a>
                    <a href="{{ url('/ecard') }}" class="px-3 py-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">e-Card</a>
                    <a href="{{ url('/checklist') }}" class="px-3 py-1.5 rounded-lg bg-indigo-500 text-white font-bold">Checklist</a>
                </nav>

                <div class="flex items-center gap-2">
                    <button onclick="window.print()" class="px-3 py-1.5 rounded-full bg-white/10 text-white text-xs font-semibold hover:bg-white/20 transition-all flex items-center gap-1.5 border border-white/20">
                        <i class="fa-solid fa-print text-xs"></i> พิมพ์เอกสาร
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO HEADER -->
    <section class="bg-gradient-to-r from-[#2E1065] to-[#1E1B4B] text-white py-12 px-5 sm:px-8 lg:px-12 relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-white/10 text-indigo-300 border border-white/10 inline-block">
                        อ้างอิงเอกสาร: ข้อ 8 & ข้อ 9
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                        Checklist ความต้องการระบบ & ประเด็นยืนยันก่อนพัฒนา
                    </h1>
                    <p class="text-slate-200 text-xs sm:text-sm font-light leading-relaxed">
                        ใช้สำหรับตรวจรับขอบเขตงาน (Scope Verification) และเตรียมการประชุมเชิงปฏิบัติการเพื่อความเข้าใจตรงกัน 100%
                    </p>
                </div>

                <div class="bg-white/10 rounded-2xl p-4 border border-white/10 backdrop-blur-sm flex items-center gap-4 shrink-0">
                    <div class="w-14 h-14 rounded-xl bg-indigo-500 flex items-center justify-center text-white font-black text-xl shadow">
                        <span x-text="progressPercentage">0</span>%
                    </div>
                    <div>
                        <div class="text-slate-300 text-xs">ความคืบหน้าการตรวจรับ</div>
                        <div class="text-lg font-bold text-white"><span x-text="checkedCount">0</span> จาก 47 ข้อ</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN BODY -->
    <main class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-10 space-y-12">

        <!-- CHECKLIST TABS & CONTROLS -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2 text-xs font-medium">
                    <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-1.5 rounded-lg transition-colors">
                        ทั้งหมด (47)
                    </button>
                    <button @click="tab = 'estock'" :class="tab === 'estock' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100'" class="px-3.5 py-1.5 rounded-lg transition-colors">
                        8.1 eStock System (15)
                    </button>
                    <button @click="tab = 'media'" :class="tab === 'media' ? 'bg-cyan-600 text-white' : 'bg-cyan-50 text-cyan-700 hover:bg-cyan-100'" class="px-3.5 py-1.5 rounded-lg transition-colors">
                        8.2 Media Request (19)
                    </button>
                    <button @click="tab = 'ecard'" :class="tab === 'ecard' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'" class="px-3.5 py-1.5 rounded-lg transition-colors">
                        8.3 e-Business Card (13)
                    </button>
                </div>

                <div class="relative w-full sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-xs text-slate-400"></i>
                    <input type="text" x-model="search" placeholder="ค้นหาข้อกำหนด..." class="w-full pl-8 pr-3 py-1.5 text-xs rounded-lg border border-slate-300">
                </div>
            </div>

            <!-- Progress bar -->
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" :style="`width: ${progressPercentage}%`"></div>
            </div>

            <!-- List items -->
            <div class="divide-y divide-slate-100 max-h-[550px] overflow-y-auto pr-2">
                <template x-for="item in filteredItems" :key="item.id">
                    <div class="py-2.5 px-2 hover:bg-slate-50/80 rounded-lg flex items-start gap-3 transition-colors">
                        <input type="checkbox" :id="'chk_' + item.id" :checked="item.checked" @change="toggleItem(item.id)"
                               class="mt-1 w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                        <label :for="'chk_' + item.id" class="text-xs sm:text-sm cursor-pointer flex-1"
                               :class="item.checked ? 'line-through text-slate-400' : 'text-slate-700 font-normal'">
                            <span class="font-mono text-[11px] font-semibold text-slate-400 mr-1.5" x-text="'[' + item.category + ']'"></span>
                            <span x-text="item.text"></span>
                        </label>
                        <span class="text-[10px] font-medium px-2 py-0.5 rounded shrink-0"
                              :class="{
                                  'bg-blue-100 text-blue-700': item.category === 'eStock',
                                  'bg-cyan-100 text-cyan-700': item.category === 'Media',
                                  'bg-emerald-100 text-emerald-700': item.category === 'eCard'
                              }" x-text="item.category">
                        </span>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs text-slate-400">
                <span>* สถานะการเช็กจะถูกบันทึกลงในเครื่อง (LocalStorage)</span>
                <button @click="resetChecklist()" class="text-rose-600 hover:text-rose-800 font-semibold text-xs">
                    ล้างการตรวจรับทั้งหมด
                </button>
            </div>
        </section>

        <!-- SECTION 9: 40 OPEN QUESTIONS -->
        <section id="qa" class="space-y-6">
            <div>
                <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">SECTION 9</span>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">ประเด็นที่ควรยืนยันก่อนพัฒนา (40 ข้อ)</h2>
                <p class="text-xs text-slate-500">จัดหมวดหมู่คำถามสำคัญเพื่อประชุมร่วมกับฝ่าย CC และผู้เกี่ยวข้อง</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Group 1 -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                    <h3 class="font-bold text-sm text-slate-900 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <span>9.1 ประเด็นร่วม 3 ระบบ</span>
                        <span class="text-xs px-2 py-0.5 rounded bg-slate-100 text-slate-600">10 ข้อ</span>
                    </h3>
                    <ol class="space-y-2 text-xs text-slate-600 list-decimal list-inside leading-relaxed">
                        <li>ใช้ระบบ Login กลางของบริษัท (เช่น AD / SSO) หรือสร้างบัญชีแยกในระบบ?</li>
                        <li>มีรายชื่อฝ่าย, แผนก, ตำแหน่ง และสายอนุมัติที่เป็นปัจจุบันในระบบ HR หรือไม่?</li>
                        <li>ใครเป็น Data Owner และ System Admin หลักของแต่ละระบบ?</li>
                        <li>ต้องเก็บประวัติย้อนหลังและข้อมูล Audit Trail นานเท่าใด?</li>
                        <li>นโยบาย Backup & Disaster Recovery กำหนดความถี่อย่างไร?</li>
                        <li>ต้องรองรับการใช้งานบน Tablet / Mobile ในระดับ Responsive หรือ App?</li>
                        <li>เชื่อมต่อระบบ Notification ผ่าน Email กลาง หรือ LINE Notify?</li>
                        <li>ต้องมี Dashboard สรุปภาพรวมระดับผู้บริหารระดับสูง (C-Level) หรือไม่?</li>
                        <li>การจัดการข้อมูลส่วนบุคคล (PDPA) สำหรับข้อมูลลูกค้าในระบบ e-Card?</li>
                        <li>กำหนดเงื่อนไขการมอบอำนาจอนุมัติแทน (Delegation) เมื่อผู้อนุมัติไม่อยู่อย่างไร?</li>
                    </ol>
                </div>

                <!-- Group 2 -->
                <div class="bg-white p-5 rounded-2xl border border-blue-200 bg-blue-50/20 shadow-sm space-y-3">
                    <h3 class="font-bold text-sm text-blue-950 pb-2 border-b border-blue-100 flex items-center justify-between">
                        <span>9.2 Kumwell eStock System</span>
                        <span class="text-xs px-2 py-0.5 rounded bg-blue-100 text-blue-800">10 ข้อ</span>
                    </h3>
                    <ol class="space-y-2 text-xs text-slate-700 list-decimal list-inside leading-relaxed">
                        <li>ฟิลด์ข้อมูลพัสดุ: ต้องเก็บรหัสบาร์โค้ด, ราคาต่อหน่วย, ผู้ขาย หรือ Rack?</li>
                        <li>จังหวะตัดสต็อก: ตัดทันทีเมื่อ ผจก. CC อนุมัติ หรือตัดเมื่อจ่ายของจริง?</li>
                        <li>กรณีของมีพอแค่บางรายการ รองรับการอนุมัติบางส่วน (Partial) หรือไม่?</li>
                        <li>การคืนอุปกรณ์ออกบูธ: ใครเป็นผู้ตรวจนับสภาพอุปกรณ์?</li>
                        <li>กรณีอุปกรณ์ชำรุด สูญหาย หรือคืนไม่ครบ มีขั้นตอนบันทึกอย่างไร?</li>
                        <li>เกณฑ์ “สต็อกใกล้หมด” ใช้ค่า Min-Stock แยกรายชิ้น หรือใช้เกณฑ์ 30-60 วัน?</li>
                        <li>การแจ้งเตือนใกล้หมดอายุ (โบรชัวร์รุ่นเก่า) แยกกฎอย่างไร?</li>
                        <li>งบประมาณและต้นทุน ต้องผูกกับรหัสโครงการ/Cost Center บัญชีหรือไม่?</li>
                        <li>การเบิกย้อนหลังฉุกเฉิน (Retroactive): ใครมีสิทธิ์กดเปิดโหมดนี้?</li>
                        <li>รองรับ Barcode / QR Code Scanner ตอนตรวจนับสต็อกประจำปีหรือไม่?</li>
                    </ol>
                </div>

                <!-- Group 3 -->
                <div class="bg-white p-5 rounded-2xl border border-cyan-200 bg-cyan-50/20 shadow-sm space-y-3">
                    <h3 class="font-bold text-sm text-cyan-950 pb-2 border-b border-cyan-100 flex items-center justify-between">
                        <span>9.3 CC Media Request System</span>
                        <span class="text-xs px-2 py-0.5 rounded bg-cyan-100 text-cyan-800">10 ข้อ</span>
                    </h3>
                    <ol class="space-y-2 text-xs text-slate-700 list-decimal list-inside leading-relaxed">
                        <li>ฟอร์มขอผลิต: นอกจากกราฟิก ต้องมีฟอร์มเฉพาะสำหรับ VDO และถ่ายภาพแยกไหม?</li>
                        <li>ระดับความเร่งด่วน: แบ่งกี่ระดับ และมีผลต่อ SLA กี่วัน?</li>
                        <li>ปฏิทินวันทำการ: อ้างอิงวันหยุดประเพณีของบริษัท Kumwell หรือไม่?</li>
                        <li>การแก้งาน: จำกัดรอบการแก้ไขฟรีกี่ครั้งก่อนส่งอนุมัติใหม่?</li>
                        <li>สถานะสีส้ม (รอข้อมูลเพิ่ม): เริ่มนับเวลา SLA เมื่อข้อมูลครบ (เขียว) ใช่ไหม?</li>
                        <li>สถานะสีน้ำเงิน vs สีแดง: ใครเป็นผู้มีอำนาจเปลี่ยนสถานะ?</li>
                        <li>การยกเลิกอัตโนมัติเมื่อค้างเกิน 3 เดือน: มีระบบส่งเตือนล่วงหน้าไหม?</li>
                        <li>Preview/Mockup: แนบรูปตัวอย่าง หรือต้องมีตัว Render ในตัว?</li>
                        <li>การจัดเก็บไฟล์งานเสร็จสิ้น: เก็บไฟล์ Final Artwork Hi-res ที่ใด?</li>
                        <li>การจ่ายงานภายในทีม CC: มีระบบมอบหมายให้ Designer รายบุคคลหรือไม่?</li>
                    </ol>
                </div>

                <!-- Group 4 -->
                <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/20 shadow-sm space-y-3">
                    <h3 class="font-bold text-sm text-emerald-950 pb-2 border-b border-emerald-100 flex items-center justify-between">
                        <span>9.4 e-Business Card System</span>
                        <span class="text-xs px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">10 ข้อ</span>
                    </h3>
                    <ol class="space-y-2 text-xs text-slate-700 list-decimal list-inside leading-relaxed">
                        <li>ฟิลด์บนนามบัตร: ต้องรองรับ 2 ภาษา (ไทย/อังกฤษ) หรือไม่?</li>
                        <li>การแก้ไขข้อมูล: พนักงานแก้เองได้ หรือต้องส่งขออนุมัติใหม่ทุกครั้ง?</li>
                        <li>QR Code: เป็น Dynamic URL เดียวตลอดไปแม้พนักงานเปลี่ยนเบอร์ใช่ไหม?</li>
                        <li>PDPA Consent: หน้าจอที่ลูกค้าสแกน ต้องมีข้อความยินยอมนโยบายความเป็นส่วนตัวไหม?</li>
                        <li>การผูก Lead: ข้อมูลลูกค้าจะจับคู่กับพนักงานคนนั้นตลอด Sales Cycle ไหม?</li>
                        <li>ระบบ CRM ในอนาคต: จะเชื่อมต่อกับระบบใด (Salesforce, In-house CRM)?</li>
                        <li>การป้องกันข้อมูลซ้ำ (Deduplication): ใช้เบอร์โทรหรืออีเมลเป็น Unique Key?</li>
                        <li>การตั้ง Reminder: กำหนดเวลาเตือนอัตโนมัติกี่วันหลังลูกค้าสแกน?</li>
                        <li>กรณีพนักงานลาออก: บัตรดิจิทัลจะระงับการทำงาน (Deactivate) ทันทีอย่างไร?</li>
                        <li>กระบวนการขอพิมพ์นามบัตรกระดาษ: จัดส่งให้โรงพิมพ์ใด และมีโควตาต่อคนไหม?</li>
                    </ol>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-8 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            <p>Requirement Checklist & Clarifications • ฝ่ายสื่อสารองค์กร (CC) บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)</p>
            <div class="mt-2 space-x-4">
                <a href="{{ url('/') }}" class="text-indigo-700 hover:underline">หน้าแรก</a>
                <a href="{{ url('/estock') }}" class="text-indigo-700 hover:underline">Kumwell eStock</a>
                <a href="{{ url('/media') }}" class="text-indigo-700 hover:underline">CC Media Request</a>
                <a href="{{ url('/ecard') }}" class="text-indigo-700 hover:underline">e-Business Card</a>
            </div>
        </div>
    </footer>

    <script>
        function checklistApp() {
            return {
                tab: 'all',
                search: '',
                items: [
                    // 8.1 eStock System (15 items)
                    { id: 1, category: 'eStock', text: 'จัดการข้อมูลวัสดุ เพิ่ม/แก้ไข รูปภาพ รายละเอียด และวันหมดอายุ', checked: false },
                    { id: 2, category: 'eStock', text: 'แบ่งหมวดหมู่วัสดุ 4 หมวด (สื่อสิ่งพิมพ์, ของที่ระลึก, เอกสารสำนักงาน, อุปกรณ์ออกบูธ)', checked: false },
                    { id: 3, category: 'eStock', text: 'แสดงยอดคงเหลือแบบเรียลไทม์ (Real-time Stock Balance)', checked: false },
                    { id: 4, category: 'eStock', text: 'สร้างคำขอเบิก พร้อมรายการ จำนวน เหตุผล/กิจกรรม และฝ่าย/แผนก', checked: false },
                    { id: 5, category: 'eStock', text: 'ตรวจสอบวันเบิกล่วงหน้าอย่างน้อย 2 วันทำการ (ไม่นับเสาร์–อาทิตย์)', checked: false },
                    { id: 6, category: 'eStock', text: 'อนุมัติ 4 ขั้นตอน (ผู้ขอ → หัวหน้า → Admin CC → ผจก. CC)', checked: false },
                    { id: 7, category: 'eStock', text: 'บันทึก Timestamp และชื่อผู้ลงนามอิเล็กทรอนิกส์ทุกขั้นตอน', checked: false },
                    { id: 8, category: 'eStock', text: 'แสดงสถานะคำขอแบบ Track & Trace', checked: false },
                    { id: 9, category: 'eStock', text: 'แจ้งเตือน Stock ใกล้หมดล่วงหน้า 30–60 วัน', checked: false },
                    { id: 10, category: 'eStock', text: 'แจ้งเตือนการอนุมัติและกำหนดคืนอุปกรณ์ออกบูธ', checked: false },
                    { id: 11, category: 'eStock', text: 'จัดการการคืนอุปกรณ์และต้องกดยืนยันคืนในระบบออนไลน์', checked: false },
                    { id: 12, category: 'eStock', text: 'จัดการต้นทุนและงบประมาณแยกฝ่าย/แผนก/กิจกรรม', checked: false },
                    { id: 13, category: 'eStock', text: 'รายงานแบบเลือกฟิลด์และช่วงวันที่ (Report Field Selector & Date Range)', checked: false },
                    { id: 14, category: 'eStock', text: 'Export รายงานรองรับ 3 รูปแบบ: Excel, PDF, CSV', checked: false },
                    { id: 15, category: 'eStock', text: 'รองรับการขอเบิกย้อนหลังฉุกเฉิน (Retroactive Request Mode) พร้อมเหตุผลและอนุมัติพิเศษ', checked: false },

                    // 8.2 CC Media Request System (19 items)
                    { id: 16, category: 'Media', text: 'เลือกประเภทงาน 3 ประเภท: กราฟิก / วิดีโอ / งานถ่ายภาพ', checked: false },
                    { id: 17, category: 'Media', text: 'เลือกรูปแบบสื่อ ช่องทางเผยแพร่ จุดประสงค์ และความเร่งด่วน', checked: false },
                    { id: 18, category: 'Media', text: 'ระบบตรวจสอบความครบถ้วนของข้อมูลก่อนส่งผลิต', checked: false },
                    { id: 19, category: 'Media', text: 'แสดงสถานะความครบถ้วนด้วยสีเขียว (ครบ) / สีส้ม (รอข้อมูลเพิ่ม) / สีแดง (ไม่ครบ)', checked: false },
                    { id: 20, category: 'Media', text: 'ขอข้อมูลเพิ่มผ่าน Comment และแสดงตัวนับจำนวนครั้งที่ขอ (เช่น "ขอข้อมูล 2 ครั้ง")', checked: false },
                    { id: 21, category: 'Media', text: 'แจ้งเตือนผ่านอีเมลหรือ Notification ภายในระบบเมื่อมีการอัปเดตงาน', checked: false },
                    { id: 22, category: 'Media', text: 'กำหนดวันร้องขอ วันนัดส่ง และวันจบงาน', checked: false },
                    { id: 23, category: 'Media', text: 'อนุมัติ 3 ขั้นตอน (ผู้ร้องขอ → ผจก.ฝ่ายผู้ร้องขอ → ผจก.ฝ่าย CC)', checked: false },
                    { id: 24, category: 'Media', text: 'ระบบแนบไฟล์ เอกสารอนุมัติผลิตภัณฑ์ และ Reference', checked: false },
                    { id: 25, category: 'Media', text: 'ตรวจสอบระยะเวลาล่วงหน้าตาม SLA (กราฟิก ≥7 วัน, VDO ≥14 วัน, ถ่ายภาพ ≥5 วัน)', checked: false },
                    { id: 26, category: 'Media', text: 'จัดการสถานะงานตลอดวงจร (รอยืนยัน, ข้อมูลไม่ครบ, พร้อมทำ, กำลังทำ, เสร็จสิ้น, ยกเลิก)', checked: false },
                    { id: 27, category: 'Media', text: 'ฟอร์มกราฟิกมีฟิลด์: ชื่อ AW, ช่องทาง, ขนาด, Headline, Sub-headline, Detail, Deadline', checked: false },
                    { id: 28, category: 'Media', text: 'Auto-fill ข้อมูลผู้ขอจากระบบ Login', checked: false },
                    { id: 29, category: 'Media', text: 'รองรับการแนบไฟล์ภาพและเอกสาร PNG, JPG, PDF', checked: false },
                    { id: 30, category: 'Media', text: 'มีช่องใส่ Comment / Note แนวทางให้ทีมผลิตทราบ', checked: false },
                    { id: 31, category: 'Media', text: 'รองรับ Template เดิม / Duplicate AW ที่เคยทำไว้เพื่อความรวดเร็ว', checked: false },
                    { id: 32, category: 'Media', text: 'มี Preview หรือ Mockup Layout ให้ดูภาพรวมก่อนส่งผลิต', checked: false },
                    { id: 33, category: 'Media', text: 'รองรับคำขอจัดทำย้อนหลัง / ถ่ายภาพย้อนหลัง พร้อมเหตุผลและอนุมัติพิเศษ', checked: false },
                    { id: 34, category: 'Media', text: 'ระบบรายงาน Dashboard และสถิติงานรายบุคคลในฝ่าย CC (Export Excel, CSV, PDF)', checked: false },

                    // 8.3 e-Business Card System (13 items)
                    { id: 35, category: 'eCard', text: 'สร้างและแก้ไขนามบัตรผ่านระบบหลังบ้าน (Admin)', checked: false },
                    { id: 36, category: 'eCard', text: 'ใช้ Template มาตรฐานที่บริษัทรับรอง', checked: false },
                    { id: 37, category: 'eCard', text: 'แสดงข้อมูลตำแหน่ง ฝ่าย และช่องทางติดต่อ', checked: false },
                    { id: 38, category: 'eCard', text: 'แชร์นามบัตรผ่าน QR Code และ URL Link โดยไม่ต้องใช้กระดาษ', checked: false },
                    { id: 39, category: 'eCard', text: 'รองรับการแสดงผลทั้งบนมือถือและส่งผ่านอีเมล', checked: false },
                    { id: 40, category: 'eCard', text: 'ฟอร์มขอออกนามบัตรออนไลน์ ผูกกับฐานข้อมูลพนักงาน', checked: false },
                    { id: 41, category: 'eCard', text: 'อนุมัติ 4 ขั้นตอน (พนักงาน → หัวหน้า → Admin CC → ผจก. CC)', checked: false },
                    { id: 42, category: 'eCard', text: 'สร้างไฟล์นามบัตรพร้อม QR Code อัตโนมัติทันทีเมื่อได้รับการอนุมัติ', checked: false },
                    { id: 43, category: 'eCard', text: 'ให้ลูกค้าสแกน QR แล้วกรอกข้อมูลเพื่อเชื่อมต่อเข้าสู่ระบบ', checked: false },
                    { id: 44, category: 'eCard', text: 'จัดเก็บข้อมูลลูกค้า เช่น ชื่อ เบอร์ อีเมล และองค์กร เข้าสู่ฐานข้อมูล', checked: false },
                    { id: 45, category: 'eCard', text: 'ฝ่ายที่เกี่ยวข้องสามารถดึงข้อมูล Lead และวิเคราะห์ข้อมูลได้', checked: false },
                    { id: 46, category: 'eCard', text: 'มีระบบส่ง Reminder เพื่อติดตามลูกค้า (Follow-up)', checked: false },
                    { id: 47, category: 'eCard', text: 'เตรียมแนวทางเชื่อมต่อระบบ CRM, Email หรือ Web ในอนาคต', checked: false }
                ],
                init() {
                    const saved = localStorage.getItem('kumwell_checklist_state_v2');
                    if (saved) {
                        try {
                            const parsed = JSON.parse(saved);
                            this.items.forEach(item => {
                                if (parsed[item.id] !== undefined) {
                                    item.checked = parsed[item.id];
                                }
                            });
                        } catch (e) {
                            console.error('Error loading checklist', e);
                        }
                    }
                },
                toggleItem(id) {
                    const target = this.items.find(i => i.id === id);
                    if (target) {
                        target.checked = !target.checked;
                        this.saveState();
                    }
                },
                saveState() {
                    const stateObj = {};
                    this.items.forEach(item => {
                        stateObj[item.id] = item.checked;
                    });
                    localStorage.setItem('kumwell_checklist_state_v2', JSON.stringify(stateObj));
                },
                resetChecklist() {
                    if (confirm('คุณต้องการล้างสถานะการเช็กทั้งหมดหรือไม่?')) {
                        this.items.forEach(i => i.checked = false);
                        this.saveState();
                    }
                },
                get totalCount() {
                    return this.items.length;
                },
                get checkedCount() {
                    return this.items.filter(i => i.checked).length;
                },
                get progressPercentage() {
                    return Math.round((this.checkedCount / this.totalCount) * 100);
                },
                get filteredItems() {
                    return this.items.filter(item => {
                        let matchesCategory = true;
                        if (this.tab === 'estock') matchesCategory = (item.category === 'eStock');
                        if (this.tab === 'media') matchesCategory = (item.category === 'Media');
                        if (this.tab === 'ecard') matchesCategory = (item.category === 'eCard');

                        let matchesSearch = true;
                        if (this.search.trim() !== '') {
                            matchesSearch = item.text.toLowerCase().includes(this.search.toLowerCase()) ||
                                            item.category.toLowerCase().includes(this.search.toLowerCase());
                        }

                        return matchesCategory && matchesSearch;
                    });
                }
            }
        }
    </script>
</body>
</html>
