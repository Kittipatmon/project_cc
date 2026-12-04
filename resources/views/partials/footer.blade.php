@php
    $showLogos = $showLogos ?? true;
    $waveColor = $waveColor ?? 'text-white';
    $topMargin = $topMargin ?? '';
@endphp

@if($showLogos)
<!-- ======================================================== -->
<!-- SHARED DEPARTMENT / PARTNER LOGO STRIP                   -->
<!-- ======================================================== -->
<section class="py-10 sm:py-12 bg-white border-t border-slate-100 {{ $topMargin }}">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="flex flex-wrap items-center justify-center gap-6 sm:gap-14 opacity-65 grayscale hover:grayscale-0 transition-all text-xs font-bold text-slate-600">
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-bolt text-amber-500"></i> KUMWELL CORP</span>
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-bullhorn text-blue-600"></i> CORPORATE COMM</span>
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-chart-line text-cyan-600"></i> MARKETING &amp; BIZ</span>
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-microchip text-indigo-600"></i> ENGINEERING</span>
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-users text-emerald-600"></i> HUMAN RESOURCES</span>
        </div>
    </div>
</section>
@endif

<!-- ======================================================== -->
<!-- SHARED FOOTER: KUMWELL CC DEEP BLUE WAVE & CONSTELLATION -->
<!-- ======================================================== -->
<footer class="relative bg-gradient-to-b from-[#0A3070] to-[#041433] text-white pt-20 sm:pt-24 pb-10 {{ $showLogos ? '' : $topMargin }} overflow-hidden">

    <!-- Wave shape transition from page background to deep navy (Balanced left-to-right curve) -->
    <div class="absolute top-0 left-0 right-0 w-full overflow-hidden leading-none pointer-events-none z-10">
        <svg class="relative block w-full h-[38px] sm:h-[56px] {{ $waveColor }}" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,28 Q360,64 720,34 T1440,28 L1440,0 L0,0 Z"></path>
        </svg>
    </div>

    <!-- Tech Network Nodes / Constellation Graphic SVG (Contained cleanly inside deep blue area) -->
    <div class="absolute bottom-2 right-6 sm:right-10 w-64 sm:w-72 h-64 sm:h-72 opacity-20 pointer-events-none z-0">
        <svg viewBox="0 0 200 200" fill="none" stroke="currentColor" class="w-full h-full text-amber-300">
            <circle cx="40" cy="80" r="4" fill="currentColor"></circle>
            <circle cx="100" cy="40" r="4" fill="currentColor"></circle>
            <circle cx="160" cy="90" r="4" fill="currentColor"></circle>
            <circle cx="120" cy="150" r="4" fill="currentColor"></circle>
            <circle cx="60" cy="140" r="4" fill="currentColor"></circle>
            <line x1="40" y1="80" x2="100" y2="40" stroke-width="1.5"></line>
            <line x1="100" y1="40" x2="160" y2="90" stroke-width="1.5"></line>
            <line x1="160" y1="90" x2="120" y2="150" stroke-width="1.5"></line>
            <line x1="120" y1="150" x2="60" y2="140" stroke-width="1.5"></line>
            <line x1="60" y1="140" x2="40" y2="80" stroke-width="1.5"></line>
            <line x1="40" y1="80" x2="120" y2="150" stroke-width="1.5"></line>
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 pb-10 border-b border-white/10 text-xs">

            <!-- Col 1: Brand -->
            <div class="space-y-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 group">
                    <div class="w-7 h-7 rounded-lg bg-[#FFB800] text-[#072457] flex items-center justify-center font-black shadow-sm group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-cube text-xs"></i>
                    </div>
                    <span class="font-bold text-base tracking-tight text-white">kumwell cc</span>
                </a>
                <p class="text-slate-300 leading-relaxed">
                    3 ระบบดิจิทัลสำหรับฝ่ายสื่อสารองค์กร (CC) เพื่อความสะดวก โปร่งใส ไร้กระดาษ และต่อยอดธุรกิจอย่างยั่งยืน
                </p>
                <div class="text-[11px] text-amber-300">
                    อ้างอิง: CC26-IN-Memo-02 (5 ม.ค. 2569)
                </div>
            </div>

            <!-- Col 2: System Links -->
            <div class="space-y-2">
                <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-3">ระบบงานหลัก</h4>
                <ul class="space-y-2 text-slate-300">
                    <li><a href="{{ url('/estock') }}" class="hover:text-amber-300 transition-colors">1. Kumwell eStock System</a></li>
                    <li><a href="{{ url('/media') }}" class="hover:text-amber-300 transition-colors">2. CC Media Request System</a></li>
                    <li><a href="{{ url('/ecard') }}" class="hover:text-amber-300 transition-colors">3. e-Business Card System</a></li>
                </ul>
            </div>

            <!-- Col 3: Specifications -->
            <div class="space-y-2">
                <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-3">ข้อกำหนดและสเปก</h4>
                <ul class="space-y-2 text-slate-300">
                    <li><a href="{{ url('/checklist') }}" class="hover:text-amber-300 transition-colors">Checklist ความต้องการ (47 ข้อ)</a></li>
                    <li><a href="{{ url('/checklist') }}#qa" class="hover:text-amber-300 transition-colors">40 ประเด็นยืนยันก่อนพัฒนา</a></li>
                    <li><a href="{{ url('/#implementation') }}" class="hover:text-amber-300 transition-colors">แผนการพัฒนา 4 ระยะ (Phases)</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact / Org -->
            <div class="space-y-2">
                <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-3">หน่วยงานเจ้าของโครงการ</h4>
                <p class="text-slate-300">ฝ่ายสื่อสารองค์กร (Corporate Communication: CC)</p>
                <p class="text-slate-400">บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)</p>
                <div class="pt-2 text-amber-300">
                    Smart • Seamless • Sustainability
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="pt-7 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} Kumwell Corporation Public Company Limited. All rights reserved.
        </div>
    </div>
</footer>

<!-- Floating Back-to-Top Button (Shown when scrolled down > 360px) -->
<button type="button" id="kwBackToTopBtn" aria-label="กลับขึ้นด้านบน" title="กลับขึ้นด้านบน"
        class="print:hidden fixed bottom-6 right-5 sm:bottom-8 sm:right-8 z-40 w-12 h-12 rounded-full bg-[#0B3D8D] hover:bg-[#072457] text-[#FFB800] hover:text-white shadow-xl border border-white/15 flex items-center justify-center opacity-0 translate-y-3 pointer-events-none transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#FFB800]/70 group">
    <!-- Subtle Circular Scroll Progress Ring -->
    <svg class="absolute inset-0 w-full h-full -rotate-90 pointer-events-none" viewBox="0 0 48 48" aria-hidden="true">
        <circle cx="24" cy="24" r="21.5" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="2.5"></circle>
        <circle id="kwBackToTopRing" cx="24" cy="24" r="21.5" fill="none" stroke="#FFB800" stroke-width="2.5" stroke-linecap="round"
                stroke-dasharray="135.09" stroke-dashoffset="135.09"></circle>
    </svg>
    <i class="fa-solid fa-arrow-up text-sm relative z-10 group-hover:-translate-y-0.5 transition-transform"></i>
</button>

<script>
    (function () {
        if (window.__kwBackToTopBound) return;
        window.__kwBackToTopBound = true;

        const btn = document.getElementById('kwBackToTopBtn');
        const ring = document.getElementById('kwBackToTopRing');
        if (!btn) return;

        const circumference = 2 * Math.PI * 21.5;

        function updateBackToTop() {
            const scrollY = window.scrollY || window.pageYOffset || 0;
            const docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            const progress = Math.min(1, Math.max(0, scrollY / docHeight));

            if (ring) {
                ring.style.strokeDashoffset = (circumference * (1 - progress)).toFixed(2);
            }

            if (scrollY > 360) {
                btn.classList.remove('opacity-0', 'translate-y-3', 'pointer-events-none');
                btn.classList.add('opacity-100', 'translate-y-0');
            } else {
                btn.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none');
                btn.classList.remove('opacity-100', 'translate-y-0');
            }
        }

        btn.addEventListener('click', function () {
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
        });

        window.addEventListener('scroll', updateBackToTop, { passive: true });
        window.addEventListener('resize', updateBackToTop, { passive: true });
        updateBackToTop();
    })();
</script>
