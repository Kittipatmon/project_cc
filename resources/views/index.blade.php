<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumwell CC • 3 ระบบดิจิทัลเพื่อองค์กรยุคใหม่</title>
    
    <!-- Google Fonts: Anuphan (Cadson Demak) & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            800: '#0B2B68',
                            900: '#071F4D',
                            950: '#051636'
                        },
                        kumwell: {
                            blue: '#0B47A4',
                            darkblue: '#072E6F',
                            deep: '#061D47',
                            gold: '#FFB800',
                            goldHover: '#E5A600',
                            lightGold: '#FFF9E6'
                        }
                    },
                    fontFamily: {
                        sans: ['Anuphan', 'Plus Jakarta Sans', 'sans-serif'],
                        prompt: ['Anuphan', 'Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <style>
        html, body {
            overflow-x: clip;
        }
        body {
            font-family: 'Anuphan', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.012em;
            background-color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-synthesis-weight: none;
        }

        /* Balanced typography for Anuphan (English hero H1 tight, Thai H2-H4 comfortable) */
        h1 {
            letter-spacing: -0.015em !important;
            line-height: 1.12 !important;
        }
        h2, h3, h4 {
            letter-spacing: 0.005em !important;
            line-height: 1.32 !important;
        }

        /* 3D Tilted Phone Simulation */
        .phone-mockup {
            border: 8px solid #0F172A;
            border-radius: 36px;
            box-shadow: 0 25px 50px -12px rgba(11, 43, 104, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.1);
            position: relative;
            background: #0B2545;
            overflow: hidden;
        }
        .phone-notch {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            height: 18px;
            width: 90px;
            background: #0F172A;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            z-index: 20;
        }

        /* Card Elevations */
        section .bg-white[class*="rounded-xl"][class*="border"],
        section .bg-white[class*="rounded-2xl"][class*="border"] {
            box-shadow: 0 4px 16px -4px rgba(11, 61, 141, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.045);
        }
        .elevated-card {
            box-shadow: 0 20px 35px -5px rgba(11, 43, 104, 0.12), 0 8px 16px -6px rgba(11, 43, 104, 0.08) !important;
            transform: translateY(-8px);
            border: 1px solid rgba(255, 184, 0, 0.3);
        }

        /* Smooth hover */
        .btn-gold {
            background-color: #FFB800;
            color: #071F4D;
            transition: all 0.25s ease;
        }
        .btn-gold:hover {
            background-color: #FFA500;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(255, 184, 0, 0.5);
        }

        .btn-outline {
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #FFFFFF;
            transition: all 0.25s ease;
        }
        .btn-outline:hover {
            border-color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* GPU-accelerated Parallax & Scroll Reveal */
        [data-parallax] {
            will-change: transform;
        }
        [data-reveal]:not(.is-revealed) {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
        }
        [data-reveal] {
            transition: opacity 0.38s cubic-bezier(0.2, 0.8, 0.2, 1),
                        transform 0.38s cubic-bezier(0.2, 0.8, 0.2, 1);
            will-change: opacity, transform;
        }
        /* Smoother, more graceful staggered entrance for the 4-card #systems section */
        #systems [data-reveal]:not(.is-revealed) {
            transform: translate3d(0, 24px, 0);
        }
        #systems [data-reveal] {
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        [data-reveal].is-revealed {
            opacity: 1;
            will-change: auto;
        }
        @media (prefers-reduced-motion: reduce) {
            [data-parallax] {
                transform: none !important;
                will-change: auto;
            }
            [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto;
            }
        }
    </style>
</head>
<body class="text-slate-800 antialiased selection:bg-amber-400 selection:text-slate-900">

    <!-- ======================================================== -->
    <!-- HERO SECTION WITH BLUE GRADIENT & YELLOW ACCENT BLOB     -->
    <!-- (Exact layout matching the reference image header)       -->
    <!-- ======================================================== -->
    <header class="relative bg-gradient-to-br from-[#0B3D8D] via-[#0A3378] to-[#072457] text-white overflow-hidden pb-24 sm:pb-32 lg:pb-40">
        
        <!-- Golden Yellow Curved Blob Background (Behind Phones on Mobile/Tablet, Top-Right on Desktop) — Parallax Layers -->
        <div class="absolute inset-0 pointer-events-none" data-parallax data-parallax-scope="hero" data-parallax-speed="0.22" data-parallax-mouse="-18">
            <div class="absolute bottom-8 sm:bottom-10 lg:bottom-auto lg:top-12 right-0 w-[340px] sm:w-[480px] lg:w-[560px] h-[360px] sm:h-[500px] lg:h-[600px] bg-[#FFB800] rounded-full blur-0 opacity-100 pointer-events-none transform translate-x-24 sm:translate-x-28 lg:translate-x-32 lg:-translate-y-12"
                 style="clip-path: ellipse(75% 65% at 65% 40%);"></div>
        </div>
        <div class="absolute inset-0 pointer-events-none" data-parallax data-parallax-scope="hero" data-parallax-speed="0.34" data-parallax-mouse="-28">
            <div class="absolute bottom-24 sm:bottom-32 lg:bottom-auto lg:top-20 right-16 sm:right-28 lg:right-32 w-52 sm:w-64 lg:w-72 h-52 sm:h-64 lg:h-72 bg-[#FFA500] rounded-full opacity-60 pointer-events-none"></div>
        </div>

        <!-- Secondary subtle blue wave backdrops -->
        <div class="absolute inset-0 pointer-events-none" data-parallax data-parallax-scope="hero" data-parallax-speed="-0.15" data-parallax-mouse="14">
            <div class="absolute -left-20 -bottom-20 w-96 h-96 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>
        </div>

        <!-- TOP-RIGHT NOTIFICATION BELL & PERSON ICON (Far Right Corner) -->
        <div class="absolute top-6 right-5 sm:right-8 lg:right-12 z-40 flex items-center gap-2.5" id="topRightControls">
            @php $notifList = $homeNotifications ?? []; $notifCount = count($notifList); @endphp

            <!-- Notification Bell Icon + Dropdown (Shown ONLY after employee login) -->
            @if(session('auth_employee'))
            <div class="relative" id="homeNotifWrapper">
                <button type="button" id="homeNotifBtn"
                        title="การแจ้งเตือนระบบ Kumwell CC"
                        aria-label="การแจ้งเตือน" aria-expanded="false"
                        class="relative w-10 h-10 rounded-full bg-[#061D47]/90 hover:bg-[#061D47] backdrop-blur-md border {{ $notifCount > 0 ? 'border-amber-300/60 text-amber-300' : 'border-white/20 text-white hover:text-amber-300' }} flex items-center justify-center shadow-lg transition-all">
                    <i class="fa-regular fa-bell text-[15px]"></i>
                    @if($notifCount > 0)
                        <span id="homeNotifBellBadge" class="absolute -top-1 -right-1 min-w-[19px] h-[19px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center tabular-nums shadow-sm ring-2 ring-[#061D47]">
                            {{ $notifCount }}
                        </span>
                    @endif
                </button>

                <!-- Notification Dropdown Card (Matches eStock Style 1:1) -->
                <div id="homeNotifDropdown"
                     class="hidden fixed left-4 right-4 top-[72px] sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80 rounded-2xl bg-white text-slate-800 border border-slate-200/90 shadow-xl overflow-hidden z-50">
                    <!-- Header -->
                    <div class="px-4 py-3 border-b border-slate-100 bg-white flex items-center justify-between gap-2">
                        <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <span>การแจ้งเตือนอัตโนมัติ</span>
                            <span id="homeNotifNewPill" class="{{ $notifCount > 0 ? '' : 'hidden' }} px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 text-[10px] font-bold tabular-nums">
                                <span id="homeNotifUnreadNum">{{ $notifCount }}</span> ใหม่
                            </span>
                        </div>
                        <button type="button" id="homeMarkAllReadBtn" class="text-[11px] font-semibold text-[#0B3D8D] hover:underline whitespace-nowrap">
                            อ่านทั้งหมดแล้ว
                        </button>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="px-2.5 py-1.5 border-b border-slate-100 bg-slate-50/70 flex items-center gap-1 text-[10.5px]" id="homeNotifTabs">
                        <button type="button" data-tab="all"
                                class="hn-tab px-2 py-0.5 rounded-md bg-white border border-slate-200/90 text-slate-900 font-bold shadow-2xs transition-colors">
                            ทั้งหมด ({{ $notifCount }})
                        </button>
                        <button type="button" data-tab="approval"
                                class="hn-tab px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800 font-medium transition-colors">
                            รออนุมัติ
                        </button>
                        <button type="button" data-tab="stock"
                                class="hn-tab px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800 font-medium transition-colors">
                            สต็อก / หมดอายุ
                        </button>
                    </div>

                    <!-- Items List -->
                    <div id="homeNotifList" class="max-h-72 overflow-y-auto divide-y divide-slate-100 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        @forelse($notifList as $n)
                            @php
                                $cat = $n['category'] ?? 'stock';
                                $sev = $n['severity'] ?? 'info';
                                $iconBoxClass = $cat === 'approval'
                                    ? 'bg-indigo-50 text-[#0B3D8D]'
                                    : ($sev === 'danger' ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600');
                                $iconClass = $cat === 'approval'
                                    ? 'fa-solid fa-file-signature'
                                    : ($sev === 'danger' ? 'fa-solid fa-calendar-xmark' : 'fa-solid fa-triangle-exclamation');
                            @endphp
                            <a href="{{ $n['url'] }}"
                               data-notif-id="{{ $n['id'] ?? '' }}"
                               data-notif-cat="{{ $cat }}"
                               class="hn-item px-3 py-2 hover:bg-slate-50/90 flex items-start gap-2.5 transition-colors block">
                                <div class="w-6 h-6 rounded-lg {{ $iconBoxClass }} flex items-center justify-center shrink-0 mt-0.5 text-[11px]">
                                    <i class="{{ $iconClass }}"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-[11.5px] font-bold text-slate-900 leading-snug">{{ $n['title'] }}</div>
                                    <div class="text-[10.5px] text-slate-500 mt-0.5 leading-snug">{{ $n['message'] }}</div>
                                    @if(!empty($n['time']))
                                        <div class="text-[9.5px] text-slate-400 mt-0.5 tabular-nums">{{ $n['time'] }}</div>
                                    @endif
                                </div>
                                <span class="hn-unread-dot w-1.5 h-1.5 rounded-full bg-[#0B3D8D] mt-1.5 shrink-0"></span>
                            </a>
                        @empty
                            <div class="py-8 px-4 text-center text-xs text-slate-400">
                                ไม่มีการแจ้งเตือนในขณะนี้
                            </div>
                        @endforelse
                        <div id="homeNotifEmptyTab" class="hidden py-7 px-4 text-center text-xs text-slate-400">
                            ไม่มีการแจ้งเตือนในหมวดนี้
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Person Icon / Authenticated User Dropdown (Desktop lg+ only; combined into Right Drawer on Mobile/Tablet) -->
            <div class="hidden lg:block relative" id="userMenuWrapper">
            @if(session('auth_employee'))
                @php $authEmp = session('auth_employee'); @endphp
                <div class="relative">
                    <button type="button" id="userMenuBtn"
                            title="{{ $authEmp['full_name'] }}"
                            aria-label="บัญชีผู้ใช้งาน" aria-expanded="false"
                            class="relative w-10 h-10 rounded-full bg-[#061D47]/90 hover:bg-[#061D47] backdrop-blur-md border border-amber-300/60 text-amber-300 hover:text-amber-200 flex items-center justify-center shadow-lg transition-all">
                        <i class="fa-solid fa-user text-[15px]"></i>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#061D47]"></span>
                    </button>

                    <!-- Compact User Dropdown Card -->
                    <div id="userMenuDropdown"
                         class="hidden absolute right-0 mt-2.5 w-64 rounded-2xl bg-white text-slate-800 border border-slate-200/90 shadow-xl overflow-hidden">
                        <div class="p-4 border-b border-slate-100 bg-slate-50/70">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#0B3D8D] text-amber-300 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-user text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-slate-900 truncate">{{ $authEmp['full_name'] }}</div>
                                    <div class="text-[11px] text-emerald-700 font-medium">เข้าสู่ระบบแล้ว</div>
                                </div>
                            </div>
                            @if(!empty($authEmp['dept_name']))
                                <div class="mt-2.5 text-[11px] text-slate-600 bg-white border border-slate-200/80 rounded-lg px-2.5 py-1.5 truncate">
                                    <i class="fa-regular fa-building text-slate-400 mr-1"></i>
                                    {{ $authEmp['dept_name'] }}
                                </div>
                            @endif
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="{{ url('/estock') }}"
                               class="w-full px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100 flex items-center gap-2.5 transition-colors">
                                <i class="fa-solid fa-boxes-stacked text-[#0B3D8D] w-4 text-center"></i>
                                <span>เข้าใช้งาน Kumwell eStock</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 transition-colors">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                    <span>ออกจากระบบ</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" title="เข้าสู่ระบบด้วยรหัสพนักงาน" aria-label="เข้าสู่ระบบ"
                   class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#061D47]/90 hover:bg-[#061D47] backdrop-blur-md border border-white/25 hover:border-amber-300/70 text-white hover:text-amber-300 text-xs font-semibold shadow-lg transition-all">
                    <i class="fa-solid fa-right-to-bracket text-xs text-amber-300"></i>
                    <span>เข้าสู่ระบบ</span>
                </a>
            @endif
            </div>

            <!-- Mobile & Tablet Combined Menu + User Drawer Toggle (< lg) -->
            <button type="button" id="homeMobileMenuBtn" aria-label="เปิดเมนูและบัญชีผู้ใช้" aria-expanded="false"
                    class="lg:hidden relative w-10 h-10 rounded-full bg-[#061D47]/90 hover:bg-[#061D47] backdrop-blur-md border {{ session('auth_employee') ? 'border-amber-300/60 text-amber-300' : 'border-white/20 text-white hover:text-amber-300' }} flex items-center justify-center shadow-lg transition-all">
                <i class="fa-solid fa-bars text-[15px]" id="homeMobileMenuIcon"></i>
                @if(session('auth_employee'))
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#061D47]"></span>
                @endif
            </button>

            <script>
                (function () {
                    const notifBtn = document.getElementById('homeNotifBtn');
                    const notifMenu = document.getElementById('homeNotifDropdown');
                    const userBtn = document.getElementById('userMenuBtn');
                    const userMenu = document.getElementById('userMenuDropdown');
                    const mobileBtn = document.getElementById('homeMobileMenuBtn');
                    const container = document.getElementById('topRightControls');

                    function openDrawer() {
                        const root = document.getElementById('homeMobileDrawerRoot');
                        const backdrop = document.getElementById('homeMobileBackdrop');
                        const drawer = document.getElementById('homeMobileDrawer');
                        if (!root || !backdrop || !drawer) return;
                        root.classList.remove('pointer-events-none');
                        backdrop.classList.remove('opacity-0');
                        backdrop.classList.add('opacity-100');
                        drawer.classList.remove('translate-x-full');
                        drawer.classList.add('translate-x-0');
                        document.body.style.overflow = 'hidden';
                        if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'true');
                    }

                    function closeDrawer() {
                        const root = document.getElementById('homeMobileDrawerRoot');
                        const backdrop = document.getElementById('homeMobileBackdrop');
                        const drawer = document.getElementById('homeMobileDrawer');
                        if (!root || !backdrop || !drawer) return;
                        root.classList.add('pointer-events-none');
                        backdrop.classList.remove('opacity-100');
                        backdrop.classList.add('opacity-0');
                        drawer.classList.remove('translate-x-0');
                        drawer.classList.add('translate-x-full');
                        document.body.style.overflow = '';
                        if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
                    }

                    window.closeHomeMobileDrawer = closeDrawer;

                    if (notifBtn && notifMenu) {
                        notifBtn.addEventListener('click', function (e) {
                            e.stopPropagation();
                            if (userMenu) userMenu.classList.add('hidden');
                            closeDrawer();
                            const isHidden = notifMenu.classList.toggle('hidden');
                            notifBtn.setAttribute('aria-expanded', String(!isHidden));
                        });
                    }
                    if (userBtn && userMenu) {
                        userBtn.addEventListener('click', function (e) {
                            e.stopPropagation();
                            if (notifMenu) notifMenu.classList.add('hidden');
                            closeDrawer();
                            const isHidden = userMenu.classList.toggle('hidden');
                            userBtn.setAttribute('aria-expanded', String(!isHidden));
                        });
                    }
                    if (mobileBtn) {
                        mobileBtn.addEventListener('click', function (e) {
                            e.stopPropagation();
                            if (notifMenu) notifMenu.classList.add('hidden');
                            if (userMenu) userMenu.classList.add('hidden');
                            const drawer = document.getElementById('homeMobileDrawer');
                            if (drawer && drawer.classList.contains('translate-x-0')) {
                                closeDrawer();
                            } else {
                                openDrawer();
                            }
                        });
                    }
                    document.addEventListener('click', function (e) {
                        if (container && !container.contains(e.target)) {
                            if (notifMenu) notifMenu.classList.add('hidden');
                            if (userMenu) userMenu.classList.add('hidden');
                        }
                    });
                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') closeDrawer();
                    });
                })();
            </script>
        </div>

        <!-- TOP NAVBAR -->
        <nav class="relative z-30 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-6">
            <div class="flex items-center justify-between gap-4">
                <!-- Brand / Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-[#FFB800] flex items-center justify-center text-[#072457] shadow-md group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-cube text-sm"></i>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-[15px] sm:text-[17px] tracking-tight text-white">Kumwell CC</div>
                        <div class="text-[10px] sm:text-[10.5px] font-medium text-amber-300/90 tracking-wide">Digital Systems Hub</div>
                    </div>
                </a>

                <!-- Desktop Nav Menu Items (Shown cleanly from lg / iPad Landscape upwards, never overlapping top-right icons) -->
                <div class="hidden lg:flex items-center gap-1 bg-[#061D47]/80 backdrop-blur-md border border-white/15 px-2 py-1.5 rounded-full text-[13px] font-medium text-slate-200 shadow-lg lg:mr-36 2xl:mr-0">
                    <a href="{{ url('/') }}" class="px-3.5 py-1.5 rounded-full bg-white/15 text-white font-semibold transition-colors whitespace-nowrap">หน้าหลัก</a>
                    <a href="{{ url('/estock') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">eStock</a>
                    <a href="{{ url('/media') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">CC Media</a>
                    <a href="{{ url('/ecard') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">e-Card</a>
                    <a href="{{ url('/checklist') }}" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">Checklist</a>
                    <a href="#portfolio" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">ผลงาน</a>
                    @php
                        $reqCounts = $homeRequestCounts ?? ['estock' => 0, 'media' => 0, 'total' => 0];
                    @endphp
                    <div class="relative" id="homeReqNavWrap">
                        <button type="button" id="homeReqNavBtn"
                                class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-amber-300 transition-colors inline-flex items-center gap-1.5 whitespace-nowrap">
                            <span>คำขอและสถานะ</span>
                            @if(session('auth_employee') && ($reqCounts['total'] ?? 0) > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold tabular-nums bg-[#FFB800] text-[#072457]">
                                    {{ $reqCounts['total'] }}
                                </span>
                            @endif
                        </button>
                        <div id="homeReqNavDropdown"
                             class="hidden absolute right-0 mt-2.5 w-60 rounded-2xl bg-white text-slate-800 border border-slate-200 shadow-2xl overflow-hidden z-50 p-1.5 space-y-1">
                            <a href="{{ url('/estock?view=requests') }}"
                               class="px-3 py-2.5 rounded-xl hover:bg-indigo-50 text-xs font-semibold text-slate-700 hover:text-[#0B3D8D] flex items-center justify-between transition-colors">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-boxes-stacked text-[#0B3D8D] w-4 text-center"></i>
                                    <span>คำขอเบิกวัสดุ (eStock)</span>
                                </span>
                                @if(session('auth_employee') && ($reqCounts['estock'] ?? 0) > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold tabular-nums">{{ $reqCounts['estock'] }}</span>
                                @endif
                            </a>
                            <a href="{{ url('/media?view=requests') }}"
                               class="px-3 py-2.5 rounded-xl hover:bg-indigo-50 text-xs font-semibold text-slate-700 hover:text-[#0B3D8D] flex items-center justify-between transition-colors">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-clapperboard text-[#0B3D8D] w-4 text-center"></i>
                                    <span>คำขอจัดทำสื่อ (CC Media)</span>
                                </span>
                                @if(session('auth_employee') && ($reqCounts['media'] ?? 0) > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold tabular-nums">{{ $reqCounts['media'] }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                    @if(!empty($canAccessManagement))
                        <a href="{{ url('/estock?view=admin_requests') }}" class="px-3.5 py-1.5 rounded-full bg-[#FFB800] hover:bg-amber-400 text-[#072457] font-bold transition-colors whitespace-nowrap inline-flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-sliders text-[11px]"></i>
                            <span>จัดการข้อมูล</span>
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        <!-- HERO MAIN CONTENT GRID -->
        <div class="relative z-20 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-10 sm:pt-16 lg:pt-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <!-- Left Column: Title, Subtitle & Action Buttons -->
                <div class="lg:col-span-6 space-y-5 sm:space-y-6" data-parallax data-parallax-scope="hero" data-parallax-speed="0.07">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-300 text-[11px] sm:text-xs font-semibold backdrop-blur-sm border border-white/10">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        CC26-IN-Memo-02 • ฝ่ายสื่อสารองค์กร (CC)
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[54px] xl:text-6xl font-extrabold tracking-tight leading-tight text-white font-prompt">
                        Smart and Seamless <br>
                        <span class="text-white">Digital Systems</span>
                    </h1>

                    <p class="text-slate-200 text-sm sm:text-base font-light leading-relaxed max-w-xl font-prompt">
                        โครงการพัฒนายกระดับ 3 ระบบดิจิทัลสำหรับฝ่ายสื่อสารองค์กร Kumwell 
                        เปลี่ยนผ่านสู่ระบบออนไลน์เต็มรูปแบบ เพิ่มความโปร่งใส ตรวจสอบย้อนหลังได้ 100% 
                        และลดการใช้กระดาษตามเป้าหมาย Sustainability
                    </p>

                    <!-- Hero Action Buttons (Yellow Primary + White Outline) -->
                    <div class="pt-1 sm:pt-2 flex flex-wrap items-center gap-3 sm:gap-4">
                        <a href="#systems" class="px-6 sm:px-7 py-3 sm:py-3.5 rounded-full text-xs sm:text-sm font-bold btn-gold shadow-lg flex items-center gap-2">
                            <span>สำรวจระบบทั้ง 3</span>
                            <i class="fa-solid fa-arrow-down text-xs"></i>
                        </a>
                        <a href="{{ url('/checklist') }}" class="px-5 sm:px-6 py-3 sm:py-3.5 rounded-full text-xs sm:text-sm font-semibold btn-outline flex items-center gap-2">
                            <span>ความต้องการระบบ (47 ข้อ)</span>
                            <i class="fa-solid fa-chevron-right text-xs opacity-70"></i>
                        </a>
                    </div>

                    <!-- Mini KPI indicators -->
                    <div class="pt-3 sm:pt-4 flex flex-wrap items-center gap-5 sm:gap-8 text-xs text-slate-300">
                        <div>
                            <div class="text-lg sm:text-xl font-black text-amber-300">100%</div>
                            <div class="text-[11px] text-slate-300">ลดเอกสารกระดาษ</div>
                        </div>
                        <div class="hidden sm:block w-px h-8 bg-white/20"></div>
                        <div>
                            <div class="text-lg sm:text-xl font-black text-white">4 ขั้น</div>
                            <div class="text-[11px] text-slate-300">e-Signature Workflow</div>
                        </div>
                        <div class="hidden sm:block w-px h-8 bg-white/20"></div>
                        <div>
                            <div class="text-lg sm:text-xl font-black text-amber-300">Real-time</div>
                            <div class="text-[11px] text-slate-300">สต็อก & ติดตาม SLA</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: 3D Tilted Mobile Phone Mockups (Responsive stage for all viewports) -->
                <div class="lg:col-span-6 relative flex justify-center items-center">
                    
                    <div class="relative w-full max-w-[460px] sm:max-w-[480px] h-[360px] sm:h-[465px] lg:h-[490px] scale-[0.80] sm:scale-95 lg:scale-100 origin-top sm:origin-center">

                        <!-- Main Central Phone (Tilted — Front Parallax Layer) -->
                        <div class="absolute right-4 sm:right-12 top-2 z-20" data-parallax data-parallax-scope="hero" data-parallax-speed="-0.14" data-parallax-mouse="20">
                        <div class="phone-mockup w-[220px] sm:w-[240px] h-[400px] sm:h-[440px] transform rotate-12 hover:rotate-6 transition-transform duration-500">
                            <div class="phone-notch"></div>
                            
                            <!-- Phone Screen Content (Kumwell eStock / CC Mobile App) -->
                            <div class="p-4 pt-7 text-white h-full flex flex-col justify-between bg-gradient-to-b from-[#0B2545] via-[#0E3566] to-[#0A1F3B]">
                                <div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-400 mb-2">
                                        <span class="font-bold text-amber-300">KUMWELL CC</span>
                                        <span>09:41</span>
                                    </div>
                                    <div class="text-xs font-bold text-white mb-0.5">Kumwell eStock</div>
                                    <div class="text-[10px] text-slate-300">คลังสื่อประชาสัมพันธ์ &amp; วัสดุ CC</div>

                                    <!-- Mock Balance Box -->
                                    <div class="mt-3 p-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15">
                                        <div class="text-[9px] text-slate-300">สื่อสิ่งพิมพ์ &amp; พัสดุพร้อมเบิก</div>
                                        <div class="text-sm font-bold text-amber-300">350 รายการ</div>
                                        <div class="text-[9px] text-emerald-400 mt-0.5 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-check text-[8px]"></i> สต็อกอัปเดตเรียลไทม์
                                        </div>
                                    </div>

                                    <!-- Recent Requisition Item -->
                                    <div class="mt-2.5 space-y-1.5 text-[9px]">
                                        <div class="p-2 rounded-lg bg-white/5 border border-white/5 flex items-center justify-between">
                                            <span class="flex items-center gap-1.5">
                                                <i class="fa-solid fa-tent text-amber-300 text-[8px]"></i> Roll-up ออกบูธ
                                            </span>
                                            <span class="text-amber-300 font-bold">5 ชิ้น</span>
                                        </div>
                                        <div class="p-2 rounded-lg bg-white/5 border border-white/5 flex items-center justify-between">
                                            <span class="flex items-center gap-1.5">
                                                <i class="fa-solid fa-book-open text-cyan-300 text-[8px]"></i> โบรชัวร์สื่อ PR
                                            </span>
                                            <span class="text-amber-300 font-bold">100 เล่ม</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Bottom Pill on Phone -->
                                <a href="{{ url('/estock') }}" class="p-2 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-[10px] text-center block transition-colors shadow">
                                    + ขอเบิกสื่อ &amp; พัสดุ (e-Signed)
                                </a>
                            </div>
                        </div>
                        </div>

                        <!-- Secondary Phone Behind (Angled Left — CC Media & PR — Back Parallax Layer) -->
                        <div class="absolute left-2 sm:left-6 top-12 z-10" data-parallax data-parallax-scope="hero" data-parallax-speed="0.10" data-parallax-mouse="-12">
                        <div class="phone-mockup w-[205px] sm:w-[225px] h-[380px] sm:h-[410px] transform -rotate-12 hover:-rotate-6 transition-transform duration-500 opacity-95">
                            <div class="phone-notch"></div>
                            
                            <!-- Phone Screen Content (CC Media Request App) -->
                            <div class="p-4 pt-7 text-white h-full flex flex-col justify-between bg-gradient-to-b from-[#092B5A] to-[#051838]">
                                <div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-400 mb-2">
                                        <span class="text-cyan-300 font-bold flex items-center gap-1">
                                            <i class="fa-solid fa-clapperboard text-[9px]"></i> CC MEDIA PR
                                        </span>
                                        <span>09:41</span>
                                    </div>
                                    <div class="text-xs font-bold text-white">คำขอจัดทำสื่อประชาสัมพันธ์</div>
                                    <div class="text-[9.5px] text-slate-300">ข่าว • งาน AW • ภาพถ่าย • Live</div>

                                    <!-- Media Type Chips -->
                                    <div class="mt-2.5 flex flex-wrap gap-1 text-[8px] font-semibold">
                                        <span class="px-1.5 py-0.5 rounded bg-cyan-500/20 text-cyan-200 border border-cyan-400/20">🎨 AW</span>
                                        <span class="px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-200 border border-amber-400/20">📸 ภาพถ่าย</span>
                                        <span class="px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-200 border border-rose-400/20">🎥 Live</span>
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-200 border border-emerald-400/20">📰 ข่าว PR</span>
                                    </div>

                                    <div class="mt-2.5 p-2 rounded-lg bg-cyan-500/20 border border-cyan-400/30 text-[9px]">
                                        <div class="text-cyan-200 font-semibold flex items-center gap-1">
                                            <i class="fa-solid fa-palette text-[8px]"></i> Artwork Facebook Post
                                        </div>
                                        <div class="text-[8px] text-slate-300 mt-0.5">SLA: กำหนดส่งอีก 5 วันทำการ</div>
                                        <div class="w-full bg-white/10 rounded-full h-1.5 mt-1.5 overflow-hidden">
                                            <div class="bg-cyan-400 h-1.5 rounded-full" style="width: 70%"></div>
                                        </div>
                                    </div>

                                    <!-- Second Media Task -->
                                    <div class="mt-2 p-2 rounded-lg bg-white/5 border border-white/10 text-[8.5px] flex items-center justify-between">
                                        <span class="flex items-center gap-1.5 text-slate-200">
                                            <i class="fa-solid fa-video text-rose-400 text-[8px]"></i> ถ่ายภาพ &amp; Live งานสัมมนา
                                        </span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    </div>
                                </div>

                                <a href="{{ url('/media') }}" class="p-2 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-[9px] text-center block transition-colors shadow">
                                    ส่งคำขอผลิตสื่อ PR →
                                </a>
                            </div>
                        </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- FLUID WAVE DIVIDER (Transition from deep blue to white) -->
        <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-none z-10 pointer-events-none">
            <svg class="relative block w-full h-[60px] sm:h-[100px] text-white" viewBox="0 0 1440 180" preserveAspectRatio="none" fill="currentColor">
                <path d="M0,64L80,85.3C160,107,320,149,480,154.7C640,160,800,128,960,101.3C1120,75,1280,53,1360,42.7L1440,32L1440,180L1360,180C1280,180,1120,180,960,180C800,180,640,180,480,180C320,180,160,180,80,180L0,180Z"></path>
            </svg>
        </div>
    </header>

    <!-- ======================================================== -->
    <!-- MOBILE & TABLET RIGHT-SIDE SLIDE-OVER DRAWER (< lg)      -->
    <!-- Combines Navigation Links + User Account / Login         -->
    <!-- ======================================================== -->
    <div id="homeMobileDrawerRoot" class="lg:hidden fixed inset-0 z-50 pointer-events-none" aria-modal="true" role="dialog">
        <!-- Dimmed Backdrop -->
        <div id="homeMobileBackdrop" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
             class="absolute inset-0 bg-[#041433]/60 backdrop-blur-xs opacity-0 transition-opacity duration-300"></div>

        <!-- Slide-Over Panel from Right -->
        <aside id="homeMobileDrawer"
               class="absolute top-0 right-0 h-full w-[min(84vw,320px)] bg-gradient-to-b from-[#0B3D8D] via-[#082C6A] to-[#051B42] text-white shadow-2xl border-l border-white/15 transform translate-x-full transition-transform duration-300 ease-out flex flex-col justify-between overflow-y-auto">
            <div>
                <!-- Drawer Header -->
                <div class="px-5 py-5 border-b border-white/10 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-cube text-xs"></i>
                        </div>
                        <div class="leading-tight">
                            <div class="font-bold text-sm text-white">Kumwell CC</div>
                            <div class="text-[10px] text-amber-300/90">Digital Systems Hub</div>
                        </div>
                    </a>
                    <button type="button" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                            aria-label="ปิดเมนู"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Combined User Account / Login Block -->
                <div class="px-4 pt-4 pb-3 border-b border-white/10">
                    @if(session('auth_employee'))
                        @php $drawerEmp = session('auth_employee'); @endphp
                        <div class="p-3.5 rounded-2xl bg-[#061D47]/80 border border-white/15 space-y-2.5">
                            <div class="flex items-center gap-3">
                                <div class="relative w-10 h-10 rounded-full bg-[#FFB800] text-[#072457] flex items-center justify-center shrink-0 shadow-sm">
                                    <i class="fa-solid fa-user text-sm"></i>
                                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#061D47]"></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-white truncate">{{ $drawerEmp['full_name'] }}</div>
                                    <div class="text-[11px] text-emerald-300 font-medium flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        <span>เข้าสู่ระบบแล้ว</span>
                                    </div>
                                </div>
                            </div>
                            @if(!empty($drawerEmp['dept_name']))
                                <div class="text-[11px] text-slate-200 bg-white/10 rounded-lg px-2.5 py-1.5 truncate">
                                    <i class="fa-regular fa-building text-amber-300 mr-1.5"></i>
                                    {{ $drawerEmp['dept_name'] }}
                                </div>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="w-full py-3 px-4 rounded-xl bg-[#FFB800] hover:bg-amber-400 text-[#072457] text-xs font-bold shadow-md flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-regular fa-user text-xs"></i>
                            <span>เข้าสู่ระบบด้วยรหัสพนักงาน</span>
                        </a>
                    @endif
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-1.5 text-sm font-medium">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-amber-300/80">เมนูระบบ Kumwell CC</div>
                    <a href="{{ url('/') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl bg-white/15 text-white font-semibold flex items-center gap-3 transition-colors">
                        <i class="fa-solid fa-house text-amber-300 text-xs w-4 text-center"></i>
                        <span>หน้าหลัก</span>
                    </a>
                    <a href="{{ url('/estock') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center gap-3 transition-colors">
                        <i class="fa-solid fa-boxes-stacked text-amber-300 text-xs w-4 text-center"></i>
                        <span>Kumwell eStock</span>
                    </a>
                    <a href="{{ url('/media') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center gap-3 transition-colors">
                        <i class="fa-solid fa-clapperboard text-cyan-300 text-xs w-4 text-center"></i>
                        <span>CC Media Request</span>
                    </a>
                    <a href="{{ url('/ecard') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center gap-3 transition-colors">
                        <i class="fa-solid fa-address-card text-emerald-300 text-xs w-4 text-center"></i>
                        <span>e-Business Card</span>
                    </a>
                    <a href="{{ url('/checklist') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center gap-3 transition-colors">
                        <i class="fa-solid fa-list-check text-indigo-300 text-xs w-4 text-center"></i>
                        <span>Checklist (47 ข้อ)</span>
                    </a>
                    <a href="#portfolio" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center gap-3 transition-colors">
                        <i class="fa-solid fa-images text-amber-300 text-xs w-4 text-center"></i>
                        <span>ผลงานฝ่าย CC</span>
                    </a>
                    <a href="{{ url('/estock?view=requests') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center justify-between transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-list-check text-amber-300 text-xs w-4 text-center"></i>
                            <span>คำขอเบิกวัสดุ (eStock)</span>
                        </span>
                        @if(session('auth_employee') && ($reqCounts['estock'] ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full bg-[#FFB800] text-[#072457] text-[10.5px] font-bold tabular-nums">{{ $reqCounts['estock'] }}</span>
                        @endif
                    </a>
                    <a href="{{ url('/media?view=requests') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                       class="px-3.5 py-2.5 rounded-xl text-slate-100 hover:bg-white/10 flex items-center justify-between transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-clapperboard text-cyan-300 text-xs w-4 text-center"></i>
                            <span>คำขอจัดทำสื่อ (CC Media)</span>
                        </span>
                        @if(session('auth_employee') && ($reqCounts['media'] ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full bg-[#FFB800] text-[#072457] text-[10.5px] font-bold tabular-nums">{{ $reqCounts['media'] }}</span>
                        @endif
                    </a>
                    @if(!empty($canAccessManagement))
                        <div class="my-2 border-t border-white/10"></div>
                        <a href="{{ url('/estock?view=admin_requests') }}" onclick="window.closeHomeMobileDrawer && window.closeHomeMobileDrawer()"
                           class="px-3.5 py-2.5 rounded-xl bg-[#FFB800] hover:bg-amber-400 text-[#072457] font-bold flex items-center gap-3 shadow-sm transition-colors">
                            <i class="fa-solid fa-sliders text-xs w-4 text-center"></i>
                            <span>จัดการข้อมูล</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Drawer Footer / Logout -->
            <div class="p-4 border-t border-white/10 space-y-3">
                @if(session('auth_employee'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-400/30 text-rose-200 text-xs font-semibold flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i>
                            <span>ออกจากระบบ</span>
                        </button>
                    </form>
                @endif
                <div class="text-center text-[10px] text-slate-400">
                    Smart • Seamless • Sustainability
                </div>
            </div>
        </aside>
    </div>


    <!-- ======================================================== -->
    <!-- SECTION 2: WELCOME / CONCEPT SECTION                     -->
    <!-- (Left: 3D Isometric workstation graphic, Right: Text)    -->
    <!-- ======================================================== -->
    <section class="py-16 sm:py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: 3D Isometric Desktop & Device Graphic (Custom SVG & Vector Artwork) -->
                <div class="lg:col-span-6 flex justify-center">
                    <div class="relative w-full max-w-[440px]" data-parallax data-parallax-scope="section" data-parallax-speed="-0.09" data-parallax-mouse="10">
                        
                        <!-- Isometric Canvas Card -->
                        <div class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-100 shadow-xl relative overflow-hidden">
                            <!-- Yellow desk pad like in image (subtle counter-parallax) -->
                            <div class="absolute inset-0 pointer-events-none" data-parallax data-parallax-scope="section" data-parallax-speed="0.06" data-parallax-mouse="-12">
                                <div class="absolute bottom-4 left-6 w-52 h-44 bg-[#FFB800] rounded-2xl transform -rotate-12 opacity-90"></div>
                            </div>
                            
                            <!-- Isometric Graphic Elements -->
                            <div class="relative z-10 flex flex-col gap-4">
                                <!-- Top: Dual Screen Workstation Representation -->
                                <div class="flex items-center gap-3">
                                    <!-- Screen 1: Analytics Chart -->
                                    <div class="w-1/2 p-3 bg-white rounded-xl shadow-md border border-slate-200">
                                        <div class="flex items-center justify-between text-[10px] text-slate-400 mb-2">
                                            <span class="font-bold text-slate-700">Stock Report</span>
                                            <i class="fa-solid fa-chart-pie text-amber-500"></i>
                                        </div>
                                        <div class="h-16 flex items-end gap-1.5 px-2 pt-2">
                                            <div class="w-1/4 bg-blue-600 rounded-t h-8"></div>
                                            <div class="w-1/4 bg-amber-400 rounded-t h-14"></div>
                                            <div class="w-1/4 bg-blue-400 rounded-t h-10"></div>
                                            <div class="w-1/4 bg-emerald-500 rounded-t h-12"></div>
                                        </div>
                                    </div>

                                    <!-- Screen 2: Laptop Mockup -->
                                    <div class="w-1/2 p-3 bg-white rounded-xl shadow-md border border-slate-200">
                                        <div class="flex items-center justify-between text-[10px] text-slate-400 mb-2">
                                            <span class="font-bold text-slate-700">Media SLA</span>
                                            <i class="fa-solid fa-laptop text-blue-600"></i>
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="h-2 bg-slate-100 rounded-full w-full"></div>
                                            <div class="h-2 bg-slate-100 rounded-full w-4/5"></div>
                                            <div class="h-2 bg-amber-200 rounded-full w-3/5"></div>
                                            <div class="h-2 bg-emerald-200 rounded-full w-5/6"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom on yellow pad: Smartphone & Paperless Note -->
                                <a href="{{ url('/ecard') }}" class="flex items-center justify-between p-3.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl shadow-lg transition-all group block text-inherit no-underline">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-amber-400 text-slate-950 flex items-center justify-center font-bold text-xs group-hover:scale-110 transition-transform">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold font-prompt group-hover:text-amber-400 transition-colors">e-Business Card</div>
                                            <div class="text-[10px] text-slate-400">Scan & Sync to CRM</div>
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 group-hover:bg-emerald-500/30">
                                        เปิดระบบ →
                                    </span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right: Concept Details (Matches reference layout) -->
                <div class="lg:col-span-6 space-y-4" data-reveal>
                    <!-- Small Yellow Line & Sub-label -->
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-amber-400"></span>
                        <span class="text-xs font-bold tracking-widest text-amber-500">ภาพรวมระบบดิจิทัล</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight font-prompt leading-snug">
                        Kumwell CC ศูนย์กลางระบบดิจิทัล <br>
                        <span class="text-blue-800">เชื่อมโยงทุกการทำงาน ทุกที่ ทุกเวลา</span>
                    </h2>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-prompt font-light">
                        ฝ่ายสื่อสารองค์กร (CC) ต้องการยกระดับการทำงานให้มีประสิทธิภาพสูงสุด ลดขั้นตอนซ้ำซ้อน 
                        เพิ่มความโปร่งใส ตรวจสอบย้อนหลังได้ 100% ภายใต้ 3 หัวใจหลัก:
                    </p>

                    <div class="space-y-3 pt-2">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 font-prompt">Smart (ฉลาดและแม่นยำ)</h4>
                                <p class="text-xs text-slate-500 font-prompt">ตัดสต็อกเรียลไทม์ ตรวจสอบความครบถ้วนของข้อมูลก่อนผลิต และคำนวณ SLA อัตโนมัติ</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
                                <i class="fa-solid fa-arrows-split-up-and-left"></i>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 font-prompt">Seamless (ไร้รอยต่อ)</h4>
                                <p class="text-xs text-slate-500 font-prompt">อนุมัติผ่าน e-Signature 3-4 ขั้นตอน บันทึก Timestamp ทุกจุด เชื่อมโยงข้อมูลทุกฝ่าย</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 font-prompt">Sustainability (ยั่งยืนและไร้กระดาษ)</h4>
                                <p class="text-xs text-slate-500 font-prompt">ลดการใช้นามบัตรกระดาษและใบเบิกแมนนวล 100% พร้อมจัดเก็บข้อมูลลูกค้าต่อยอด CRM</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- SECTION 3: BENEFITS / 4 PILLARS CARDS                    -->
    <!-- (Header with yellow dash, 4 horizontal cards, 2nd card   -->
    <!-- elevated with raised shadow like in reference image)     -->
    <!-- ======================================================== -->
    <section id="systems" class="py-20 bg-white relative">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            
            <!-- Section Header (Left Aligned) -->
            <div class="text-left max-w-3xl mr-auto mb-16 space-y-2" data-reveal>
                <div class="flex items-center justify-start gap-2">
                    <span class="w-6 h-0.5 bg-amber-400"></span>
                    <span class="text-xs font-bold tracking-widest text-amber-500">วัตถุประสงค์และประโยชน์ที่ได้รับ</span>
                    <span class="w-6 h-0.5 bg-amber-400"></span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-prompt">
                    วัตถุประสงค์และคุณประโยชน์ระบบ Kumwell CC
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-prompt">
                    ผลลัพธ์ร่วมและวัตถุประสงค์หลักจาก 3 ระบบดิจิทัลที่พัฒนาขึ้นเพื่อสนับสนุนการทำงานของทุกฝ่าย
                </p>
            </div>

            <!-- 4 Horizontal Cards Grid (Clickable Cards, Left Aligned Text) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                
                <!-- Card 1: Kumwell eStock -->
                <a href="{{ url('/estock') }}" data-reveal data-reveal-delay="0" class="group bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-xl hover:border-amber-400 hover:-translate-y-2 transition-all duration-300 cursor-pointer block text-inherit no-underline text-left">
                    <div>
                        <!-- Gold Line Art Icon (Left Aligned) -->
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl mb-5 ml-0 mr-auto group-hover:scale-110 group-hover:bg-amber-400 group-hover:text-slate-950 transition-all duration-300">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 text-left text-base font-prompt group-hover:text-blue-700 transition-colors">คลังวัสดุสื่อสาร CC</h3>
                        <div class="text-[11px] text-amber-600 font-semibold text-left mb-2">Kumwell eStock System</div>
                        <p class="text-xs text-slate-500 text-left leading-relaxed font-prompt">
                            จัดการสื่อและของที่ระลึกสู่ดิจิทัล เบิกจ่ายโปร่งใส ตรวจเช็กสต็อกเรียลไทม์
                        </p>
                    </div>
                </a>

                <!-- Card 2: CC Media Request -->
                <a href="{{ url('/media') }}" data-reveal data-reveal-delay="120" class="group bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-xl hover:border-amber-400 hover:-translate-y-2 transition-all duration-300 cursor-pointer block text-inherit no-underline text-left">
                    <div>
                        <!-- Gold Line Art Icon (Left Aligned) -->
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl mb-5 ml-0 mr-auto group-hover:scale-110 group-hover:bg-amber-400 group-hover:text-slate-950 transition-all duration-300">
                            <i class="fa-solid fa-stopwatch-20"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 text-left text-base font-prompt group-hover:text-cyan-700 transition-colors">คำขอผลิตสื่อ PR</h3>
                        <div class="text-[11px] text-cyan-600 font-semibold text-left mb-2">CC Media Request System</div>
                        <p class="text-xs text-slate-500 text-left leading-relaxed font-prompt">
                            ส่งคำขอสื่อ (AW, ข่าว, Live, รูปภาพ) เป็นระบบ กำหนด SLA ชัดเจน ติดตามสถานะได้ทันที
                        </p>
                    </div>
                </a>

                <!-- Card 3: e-Business Card -->
                <a href="{{ url('/ecard') }}" data-reveal data-reveal-delay="240" class="group bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-xl hover:border-amber-400 hover:-translate-y-2 transition-all duration-300 cursor-pointer block text-inherit no-underline text-left">
                    <div>
                        <!-- Gold Line Art Icon (Left Aligned) -->
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl mb-5 ml-0 mr-auto group-hover:scale-110 group-hover:bg-amber-400 group-hover:text-slate-950 transition-all duration-300">
                            <i class="fa-solid fa-address-card"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 text-left text-base font-prompt group-hover:text-emerald-700 transition-colors">นามบัตรดิจิทัล</h3>
                        <div class="text-[11px] text-emerald-600 font-semibold text-left mb-2">e-Business Card System</div>
                        <p class="text-xs text-slate-500 text-left leading-relaxed font-prompt">
                            แชร์นามบัตรผ่าน QR Code บันทึกลูกค้าเข้า CRM ทันที ลดต้นทุนการพิมพ์ 100%
                        </p>
                    </div>
                </a>

                <!-- Card 4: Sustainability & Checklist -->
                <a href="{{ url('/checklist') }}" data-reveal data-reveal-delay="360" class="group bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-xl hover:border-amber-400 hover:-translate-y-2 transition-all duration-300 cursor-pointer block text-inherit no-underline text-left">
                    <div>
                        <!-- Gold Line Art Icon (Left Aligned) -->
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl mb-5 ml-0 mr-auto group-hover:scale-110 group-hover:bg-amber-400 group-hover:text-slate-950 transition-all duration-300">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 text-left text-base font-prompt group-hover:text-indigo-700 transition-colors">ความคุ้มค่าและความยั่งยืน</h3>
                        <div class="text-[11px] text-indigo-600 font-semibold text-left mb-2">Digital & ESG Sustainability</div>
                        <p class="text-xs text-slate-500 text-left leading-relaxed font-prompt">
                            ลดการใช้กระดาษ สรุปงบประมาณแม่นยำ พร้อมตรวจสอบข้อกำหนด 47 รายการ
                        </p>
                    </div>
                </a>

            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- SECTION 4: EVOLUTION / MOBILE APP SHOWCASE               -->
    <!-- (Angled Yellow Shape, Sleek Mobile Phone, Text & Yellow  -->
    <!-- Button like in reference image)                          -->
    <!-- ======================================================== -->
    <section class="py-20 sm:py-28 bg-white relative overflow-hidden">
        
        <!-- Concentric Triple Semicircles on the Left Edge — Layered Parallax (Strictly behind Phone on Mobile/Tablet) -->
        <!-- Layer 1: Outer Circle (Largest, Bright Sunshine Gold) -->
        <div class="absolute inset-0 pointer-events-none z-0" data-parallax data-parallax-scope="section" data-parallax-speed="0.18" data-parallax-mouse="-18">
            <div class="absolute left-0 top-[250px] sm:top-[280px] lg:top-1/2 -translate-x-1/2 -translate-y-1/2 w-[340px] sm:w-[460px] lg:w-[820px] h-[340px] sm:h-[460px] lg:h-[820px] bg-[#FFB800] rounded-full pointer-events-none"></div>
        </div>
        <!-- Layer 2: Middle Circle (Medium, Pure Warm Gold) -->
        <div class="absolute inset-0 pointer-events-none z-0" data-parallax data-parallax-scope="section" data-parallax-speed="0.11" data-parallax-mouse="-11">
            <div class="absolute left-0 top-[250px] sm:top-[280px] lg:top-1/2 -translate-x-1/2 -translate-y-1/2 w-[230px] sm:w-[320px] lg:w-[540px] h-[230px] sm:h-[320px] lg:h-[540px] bg-[#FFAD00] rounded-full pointer-events-none"></div>
        </div>
        <!-- Layer 3: Innermost Circle (Smallest, Slightly Deeper Gold) -->
        <div class="absolute inset-0 pointer-events-none z-0" data-parallax data-parallax-scope="section" data-parallax-speed="0.05" data-parallax-mouse="-5">
            <div class="absolute left-0 top-[250px] sm:top-[280px] lg:top-1/2 -translate-x-1/2 -translate-y-1/2 w-[140px] sm:w-[190px] lg:w-[320px] h-[140px] sm:h-[190px] lg:h-[320px] bg-[#FFA200] rounded-full pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Centered Realistic Smartphone Mockup (Floating Parallax) -->
                <div class="lg:col-span-6 flex justify-center relative">
                    <div class="relative z-10" data-parallax data-parallax-scope="section" data-parallax-speed="-0.11" data-parallax-mouse="16">
                    <div class="phone-mockup w-[240px] sm:w-[260px] h-[460px] sm:h-[500px] shadow-2xl relative z-10">
                        <div class="phone-notch"></div>
                        
                        <!-- Phone Screen: e-Business Card Digital Profile -->
                        <div class="p-5 pt-8 text-white h-full flex flex-col justify-between bg-gradient-to-b from-[#0B2A59] via-[#082046] to-[#04122B]">
                            <div>
                                <div class="flex items-center justify-between text-[10px] text-slate-400 mb-4">
                                    <span class="font-bold text-amber-400">KUMWELL PLC</span>
                                    <span>Verified Card</span>
                                </div>

                                <!-- Employee Avatar & Card -->
                                <div class="text-center py-2">
                                    <div class="w-16 h-16 rounded-full bg-slate-700 border-2 border-amber-400 mx-auto flex items-center justify-center text-2xl text-amber-300 mb-2 shadow-lg">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <div class="font-bold text-sm text-white font-prompt">สมเกียรติ มุ่งมั่นงาน</div>
                                    <div class="text-[11px] text-amber-400 font-prompt">Business Development Mgr.</div>
                                    <div class="text-[9px] text-slate-400">Kumwell Corporation PLC.</div>
                                </div>

                                <!-- Dynamic QR Code Container -->
                                <div class="mt-4 p-3 bg-white rounded-xl flex items-center justify-center gap-3 text-slate-900 shadow-md">
                                    <div class="w-14 h-14 bg-slate-100 rounded border border-slate-200 flex items-center justify-center text-2xl text-slate-900">
                                        <i class="fa-solid fa-qrcode"></i>
                                    </div>
                                    <div class="text-left text-[10px] space-y-0.5">
                                        <div class="font-bold text-slate-900">Scan to Connect</div>
                                        <div class="text-slate-500">บันทึกข้อมูลติดต่อทันที</div>
                                        <div class="text-emerald-700 font-bold text-[9px] flex items-center gap-1">
                                            <i class="fa-solid fa-database text-[8px]"></i> ซิงก์สู่ระบบ CRM
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Phone Button -->
                            <div class="p-2.5 rounded-xl bg-amber-400 text-slate-950 font-bold text-[11px] text-center shadow">
                                แชร์นามบัตรผ่าน QR / Link
                            </div>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- Right: Text & Details -->
                <div class="lg:col-span-6 space-y-5" data-reveal>
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-amber-400"></span>
                        <span class="text-xs font-bold tracking-widest text-amber-500">การเปลี่ยนผ่านสู่ดิจิทัล</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 font-prompt leading-tight">
                        ยกระดับกระบวนการทำงาน <br>
                        <span class="text-blue-800">สู่ Digital Workflow ของ Kumwell</span>
                    </h2>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-prompt font-light">
                        หมดยุคการใช้นามบัตรกระดาษที่สูญหายง่ายและแก้ไขข้อมูลไม่ได้ 
                        ระบบ e-Business Card ช่วยให้พนักงานทุกคนสามารถสร้าง แชร์ และปรับปรุงข้อมูลตำแหน่งงานได้ทันทีผ่านระบบหลังบ้าน 
                        พร้อมระบบ Lead Capture ที่จัดเก็บข้อมูลลูกค้าเพื่อนำไปต่อยอดระบบบริหารความสัมพันธ์ลูกค้า (CRM) ในอนาคต
                    </p>

                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-prompt pt-1">
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-amber-500"></i>
                            <span>Template มาตรฐานองค์กร ผูกกับฐานข้อมูลพนักงาน</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-amber-500"></i>
                            <span>ออก QR Code อัตโนมัติทันทีหลังผู้จัดการฝ่าย CC อนุมัติ</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-amber-500"></i>
                            <span>ระบบแจ้งเตือนอัตโนมัติ (Reminder) เพื่อติดตามลูกค้า (Follow-up)</span>
                        </li>
                    </ul>

                    <div class="pt-3">
                        <a href="{{ url('/ecard') }}" class="px-7 py-3 rounded-full text-xs sm:text-sm font-bold btn-gold shadow-md inline-flex items-center gap-2">
                            <span>เปิดหน้าระบบนามบัตรดิจิทัล</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- SECTION 5: PORTFOLIO SHOWCASE (ผลงานฝ่ายสื่อสารองค์กร)    -->
    <!-- ======================================================== -->
    <section id="portfolio" class="py-20 sm:py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-10 space-y-2.5" data-reveal>
                <div class="flex items-center justify-center gap-2">
                    <span class="w-6 h-0.5 bg-amber-400"></span>
                    <span class="text-xs font-bold tracking-widest text-amber-500">ผลงานของเรา</span>
                    <span class="w-6 h-0.5 bg-amber-400"></span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-prompt">
                    ผลงานฝ่ายสื่อสารองค์กร (CC Portfolio)
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-prompt leading-relaxed">
                    รวมตัวอย่างผลงานสื่อประชาสัมพันธ์ กราฟิก วิดีโอ ภาพถ่ายกิจกรรม และสื่อสิ่งพิมพ์ตามมาตรฐานแบรนด์ Kumwell
                </p>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-10" id="portfolioFilters" data-reveal>
                <button type="button" data-filter="all"
                        class="pf-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-[#0B3D8D] text-white shadow-sm transition-all">
                    ทั้งหมด (6)
                </button>
                <button type="button" data-filter="graphic"
                        class="pf-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-[#0B3D8D] hover:text-[#0B3D8D] transition-all">
                    งานกราฟิก
                </button>
                <button type="button" data-filter="video"
                        class="pf-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-[#0B3D8D] hover:text-[#0B3D8D] transition-all">
                    งานวิดีโอ
                </button>
                <button type="button" data-filter="photo"
                        class="pf-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-[#0B3D8D] hover:text-[#0B3D8D] transition-all">
                    งานถ่ายภาพ
                </button>
                <button type="button" data-filter="event"
                        class="pf-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-[#0B3D8D] hover:text-[#0B3D8D] transition-all">
                    สิ่งพิมพ์ &amp; อีเวนต์
                </button>
            </div>

            <!-- 6 Portfolio Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="portfolioGrid">

                <!-- Portfolio 1: Graphic -->
                <article data-category="graphic" data-reveal data-reveal-delay="0"
                         data-title="Artwork ประชาสัมพันธ์งานสัมมนา Smart Lightning 2026"
                         data-catlabel="งานกราฟิก"
                         data-dept="ฝ่ายการตลาด • 2569"
                         data-desc="ออกแบบชุด Key Visual และภาพประชาสัมพันธ์หลายขนาด (1:1, 16:9, Roll-up) สำหรับงานสัมมนาวิชาการระบบป้องกันฟ้าผ่าอัจฉริยะ คุมโทน Kumwell Navy & Gold ตามมาตรฐาน CI องค์กร"
                         class="pf-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-amber-400 hover:-translate-y-1.5 transition-all duration-300 cursor-pointer flex flex-col">
                    <div class="relative aspect-[16/10] bg-gradient-to-br from-[#0B3D8D] via-[#092F6E] to-[#051B42] p-5 flex flex-col justify-between overflow-hidden">
                        <div class="absolute -right-8 -top-8 w-36 h-36 rounded-full bg-[#FFB800]/25 blur-xl group-hover:scale-125 transition-transform duration-500"></div>
                        <div class="absolute -left-6 -bottom-10 w-32 h-32 rounded-full bg-sky-400/20 blur-xl"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold">งานกราฟิก</span>
                            <span class="w-8 h-8 rounded-full bg-white/10 group-hover:bg-[#FFB800] text-white group-hover:text-[#072457] flex items-center justify-center text-xs transition-colors">
                                <i class="fa-solid fa-expand"></i>
                            </span>
                        </div>
                        <div class="relative z-10 space-y-1">
                            <div class="text-[10px] font-bold tracking-widest text-amber-300 uppercase">KUMWELL SEMINAR 2026</div>
                            <div class="text-base font-extrabold text-white leading-snug">SMART LIGHTNING PROTECTION</div>
                            <div class="text-[11px] text-slate-200/90">Key Visual · Social Banner · Roll-up</div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-[#0B3D8D] transition-colors">
                                Artwork ประชาสัมพันธ์งานสัมมนา Smart Lightning 2026
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                ออกแบบชุด Key Visual และภาพประชาสัมพันธ์ครบทุกแพลตฟอร์ม ทั้งออนไลน์และป้ายหน้างาน
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span><i class="fa-regular fa-building mr-1"></i>ฝ่ายการตลาด</span>
                            <span class="font-semibold text-[#0B3D8D]">ดูรายละเอียด →</span>
                        </div>
                    </div>
                </article>

                <!-- Portfolio 2: Video -->
                <article data-category="video" data-reveal data-reveal-delay="80"
                         data-title="วิดีโอแนะนำผลิตภัณฑ์ Grounding System รุ่นใหม่"
                         data-catlabel="งานวิดีโอ"
                         data-dept="ฝ่ายขายโครงการ • 2569"
                         data-desc="ถ่ายทำและตัดต่อวิดีโอความยาว 60 วินาที พร้อม Motion Graphic อธิบายหลักการทำงานของระบบต่อลงดินรุ่นใหม่ รองรับทั้งจอ LED งานออกบูธและช่องทาง YouTube / Facebook"
                         class="pf-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-amber-400 hover:-translate-y-1.5 transition-all duration-300 cursor-pointer flex flex-col">
                    <div class="relative aspect-[16/10] bg-gradient-to-br from-[#0F2747] via-[#133A6E] to-[#081B36] p-5 flex flex-col justify-between overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-14 h-14 rounded-full bg-[#FFB800]/90 group-hover:scale-110 text-[#072457] flex items-center justify-center text-lg shadow-xl transition-transform duration-300">
                                <i class="fa-solid fa-play ml-0.5"></i>
                            </div>
                        </div>
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-amber-400 text-[#072457] text-[10px] font-bold">งานวิดีโอ</span>
                            <span class="px-2 py-0.5 rounded bg-black/40 text-white text-[10px] font-mono">01:00</span>
                        </div>
                        <div class="relative z-10 flex items-center justify-between text-[10.5px] text-slate-200">
                            <span class="font-semibold text-amber-300">Product Launch &amp; Motion Graphic</span>
                            <span>Full HD 16:9</span>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-[#0B3D8D] transition-colors">
                                วิดีโอแนะนำผลิตภัณฑ์ Grounding System รุ่นใหม่
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                คลิปโปรโมตผลิตภัณฑ์พร้อม Motion Graphic สำหรับนำเสนอลูกค้าและเผยแพร่บนโซเชียลมีเดีย
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span><i class="fa-regular fa-building mr-1"></i>ฝ่ายขายโครงการ</span>
                            <span class="font-semibold text-[#0B3D8D]">ดูรายละเอียด →</span>
                        </div>
                    </div>
                </article>

                <!-- Portfolio 3: Photo -->
                <article data-category="photo" data-reveal data-reveal-delay="160"
                         data-title="ภาพถ่ายพิธีลงนาม MOU และงานสัมมนาวิชาการประจำปี"
                         data-catlabel="งานถ่ายภาพ"
                         data-dept="ฝ่ายพัฒนาธุรกิจ • 2569"
                         data-desc="บันทึกภาพบรรยากาศพิธีเปิด การลงนามความร่วมมือ (MOU) ภาพผู้บริหาร และภาพกิจกรรมตลอดงาน พร้อมปรับแต่งสีส่งภาพไฮไลต์อย่างรวดเร็วเพื่อใช้ทำข่าวประชาสัมพันธ์"
                         class="pf-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-amber-400 hover:-translate-y-1.5 transition-all duration-300 cursor-pointer flex flex-col">
                    <div class="relative aspect-[16/10] bg-gradient-to-br from-[#064E3B] via-[#0B3D8D] to-[#072457] p-5 flex flex-col justify-between overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 rounded-full bg-emerald-400/20 blur-2xl group-hover:scale-125 transition-transform duration-500"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-emerald-400 text-slate-950 text-[10px] font-bold">งานถ่ายภาพ</span>
                            <span class="w-8 h-8 rounded-full bg-white/10 group-hover:bg-emerald-400 text-white group-hover:text-slate-950 flex items-center justify-center text-xs transition-colors">
                                <i class="fa-solid fa-camera"></i>
                            </span>
                        </div>
                        <div class="relative z-10 space-y-1">
                            <div class="text-[10px] font-bold tracking-widest text-emerald-300 uppercase">CORPORATE EVENT</div>
                            <div class="text-base font-extrabold text-white leading-snug">MOU SIGNING &amp; EXECUTIVE PHOTO</div>
                            <div class="text-[11px] text-slate-200/90">Event Coverage · PR Highlights</div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-[#0B3D8D] transition-colors">
                                ภาพถ่ายพิธีลงนาม MOU และงานสัมมนาวิชาการประจำปี
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                เก็บภาพบรรยากาศพิธีการ ผู้บริหาร และกิจกรรมสำคัญ พร้อมส่งภาพไฮไลต์สำหรับข่าว PR
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span><i class="fa-regular fa-building mr-1"></i>ฝ่ายพัฒนาธุรกิจ</span>
                            <span class="font-semibold text-[#0B3D8D]">ดูรายละเอียด →</span>
                        </div>
                    </div>
                </article>

                <!-- Portfolio 4: Print & Event -->
                <article data-category="event" data-reveal data-reveal-delay="0"
                         data-title="แคตตาล็อกผลิตภัณฑ์และคู่มือมาตรฐานความปลอดภัย 2026"
                         data-catlabel="สิ่งพิมพ์ & อีเวนต์"
                         data-dept="ฝ่ายวิศวกรรม • 2569"
                         data-desc="จัดทำรูปเล่มแคตตาล็อกผลิตภัณฑ์ทั้งฉบับพิมพ์และ E-Catalog ดิจิทัล จัดวางข้อมูลสเปกทางเทคนิค ตารางเปรียบเทียบ และกราฟิกประกอบให้อ่านง่ายและทันสมัย"
                         class="pf-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-amber-400 hover:-translate-y-1.5 transition-all duration-300 cursor-pointer flex flex-col">
                    <div class="relative aspect-[16/10] bg-gradient-to-br from-[#1E293B] via-[#0B3D8D] to-[#072457] p-5 flex flex-col justify-between overflow-hidden">
                        <div class="absolute right-4 bottom-4 w-20 h-24 rounded-lg bg-white/10 border border-white/20 rotate-6 group-hover:rotate-3 transition-transform duration-300 flex flex-col justify-between p-2">
                            <div class="w-8 h-1.5 rounded bg-[#FFB800]"></div>
                            <div class="space-y-1">
                                <div class="w-full h-1 rounded bg-white/40"></div>
                                <div class="w-3/4 h-1 rounded bg-white/30"></div>
                            </div>
                        </div>
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-sky-400 text-slate-950 text-[10px] font-bold">สิ่งพิมพ์ &amp; อีเวนต์</span>
                        </div>
                        <div class="relative z-10 space-y-1 pr-20">
                            <div class="text-[10px] font-bold tracking-widest text-sky-300 uppercase">PRODUCT CATALOG</div>
                            <div class="text-base font-extrabold text-white leading-snug">KUMWELL MASTER CATALOG 2026</div>
                            <div class="text-[11px] text-slate-200/90">Print &amp; Interactive E-Catalog</div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-[#0B3D8D] transition-colors">
                                แคตตาล็อกผลิตภัณฑ์และคู่มือมาตรฐานความปลอดภัย 2026
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                ออกแบบรูปเล่มแคตตาล็อกสินค้าและ E-Catalog สำหรับทีมขายและลูกค้าโครงการ
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span><i class="fa-regular fa-building mr-1"></i>ฝ่ายวิศวกรรม</span>
                            <span class="font-semibold text-[#0B3D8D]">ดูรายละเอียด →</span>
                        </div>
                    </div>
                </article>

                <!-- Portfolio 5: Graphic ESG -->
                <article data-category="graphic" data-reveal data-reveal-delay="80"
                         data-title="สื่อประชาสัมพันธ์แคมเปญ ESG & Carbon Reduction"
                         data-catlabel="งานกราฟิก"
                         data-dept="ฝ่ายสื่อสารองค์กร • 2569"
                         data-desc="ออกแบบชุด Infographic รายงานผลความยั่งยืน โครงการลดการใช้กระดาษและพลังงานภายในองค์กร เพื่อสื่อสารภายในผ่าน LINE OA, จอประชาสัมพันธ์ และ Annual Report"
                         class="pf-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-amber-400 hover:-translate-y-1.5 transition-all duration-300 cursor-pointer flex flex-col">
                    <div class="relative aspect-[16/10] bg-gradient-to-br from-[#065F46] via-[#047857] to-[#0B3D8D] p-5 flex flex-col justify-between overflow-hidden">
                        <div class="absolute -right-8 -top-8 w-36 h-36 rounded-full bg-amber-300/20 blur-xl group-hover:scale-125 transition-transform duration-500"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold">งานกราฟิก</span>
                            <span class="w-8 h-8 rounded-full bg-white/10 group-hover:bg-[#FFB800] text-white group-hover:text-[#072457] flex items-center justify-center text-xs transition-colors">
                                <i class="fa-solid fa-leaf"></i>
                            </span>
                        </div>
                        <div class="relative z-10 space-y-1">
                            <div class="text-[10px] font-bold tracking-widest text-emerald-200 uppercase">ESG &amp; SUSTAINABILITY</div>
                            <div class="text-base font-extrabold text-white leading-snug">GREEN DIGITAL WORKFLOW</div>
                            <div class="text-[11px] text-emerald-100/90">Infographic · Internal PR · Report</div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-[#0B3D8D] transition-colors">
                                สื่อประชาสัมพันธ์แคมเปญ ESG &amp; Carbon Reduction
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                ชุด Infographic และสื่อรณรงค์ความยั่งยืนภายในองค์กร รองรับการสื่อสารทุกช่องทาง
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span><i class="fa-regular fa-building mr-1"></i>ฝ่ายสื่อสารองค์กร</span>
                            <span class="font-semibold text-[#0B3D8D]">ดูรายละเอียด →</span>
                        </div>
                    </div>
                </article>

                <!-- Portfolio 6: Event Booth -->
                <article data-category="event" data-reveal data-reveal-delay="160"
                         data-title="ออกแบบบูธนิทรรศการและจอ LED งานแสดงสินค้าวิศวกรรมไฟฟ้า"
                         data-catlabel="สิ่งพิมพ์ & อีเวนต์"
                         data-dept="ฝ่ายการตลาด • 2569"
                         data-desc="ออกแบบฉากหลังบูธ (Backdrop), ป้ายสแตนดี้, จอ LED แสดงผลรอบบูธ และสื่อแจกหน้างานครบชุด สร้างความโดดเด่นและภาพลักษณ์ผู้นำด้านระบบความปลอดภัยไฟฟ้า"
                         class="pf-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-amber-400 hover:-translate-y-1.5 transition-all duration-300 cursor-pointer flex flex-col">
                    <div class="relative aspect-[16/10] bg-gradient-to-br from-[#072457] via-[#0B3D8D] to-[#B45309] p-5 flex flex-col justify-between overflow-hidden">
                        <div class="absolute -left-8 -top-8 w-36 h-36 rounded-full bg-[#FFB800]/25 blur-xl group-hover:scale-125 transition-transform duration-500"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-sky-400 text-slate-950 text-[10px] font-bold">สิ่งพิมพ์ &amp; อีเวนต์</span>
                            <span class="w-8 h-8 rounded-full bg-white/10 group-hover:bg-[#FFB800] text-white group-hover:text-[#072457] flex items-center justify-center text-xs transition-colors">
                                <i class="fa-solid fa-display"></i>
                            </span>
                        </div>
                        <div class="relative z-10 space-y-1">
                            <div class="text-[10px] font-bold tracking-widest text-amber-300 uppercase">EXHIBITION BOOTH</div>
                            <div class="text-base font-extrabold text-white leading-snug">TEMCA &amp; ELECTRICAL EXPO</div>
                            <div class="text-[11px] text-slate-200/90">Booth Design · LED Screen · Backdrop</div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-[#0B3D8D] transition-colors">
                                ออกแบบบูธนิทรรศการและจอ LED งานแสดงสินค้าวิศวกรรมไฟฟ้า
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed line-clamp-2">
                                สื่อจัดแสดงหน้างาน Backdrop จอ LED และอุปกรณ์ออกบูธครบชุดตามอัตลักษณ์แบรนด์
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span><i class="fa-regular fa-building mr-1"></i>ฝ่ายการตลาด</span>
                            <span class="font-semibold text-[#0B3D8D]">ดูรายละเอียด →</span>
                        </div>
                    </div>
                </article>

            </div>

            <!-- CTA under Portfolio -->
            <div class="text-center mt-10" data-reveal>
                <a href="{{ url('/media?view=form') }}"
                   class="px-7 py-3 rounded-full text-xs sm:text-sm font-bold btn-gold shadow-md inline-flex items-center gap-2">
                    <i class="fa-solid fa-clapperboard text-xs"></i>
                    <span>ส่งคำขอจัดทำสื่อกับฝ่าย CC</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ======================================================== -->
    <!-- SECTION 6: FAQ (คำถามที่พบบ่อย — Clean Minimalist Style)  -->
    <!-- ======================================================== -->
    <section id="faq" class="py-20 sm:py-24 bg-white relative">
        <div class="max-w-5xl mx-auto px-5 sm:px-8 lg:px-12">

            <!-- Left-Aligned Minimal Header -->
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-prompt mb-8 sm:mb-10" data-reveal>
                คำถามที่พบบ่อย
            </h2>

            <!-- Clean Hairline Divider Accordion List -->
            <div class="divide-y divide-slate-200/90 border-b border-slate-200/90" id="faqAccordion" data-reveal>

                <!-- FAQ 1 -->
                <div class="faq-item">
                    <button type="button" class="faq-trigger w-full py-5 text-left flex items-center justify-between gap-6 group" aria-expanded="false">
                        <span class="font-bold text-slate-900 group-hover:text-[#0B3D8D] text-sm sm:text-[15px] leading-snug transition-colors">
                            การเบิกอุปกรณ์และวัสดุ (Kumwell eStock) มีขั้นตอนอนุมัติกี่ระดับ และตัดสต็อกเมื่อใด?
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-700 faq-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="faq-panel hidden pb-5 pr-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ระบบใช้การลงนามดิจิทัล (e-Signature) ทั้งหมด <strong>4 ขั้นตอน</strong> ได้แก่ (1) ผู้ขอเบิกลงนามส่งคำขอ → (2) หัวหน้าฝ่ายพิจารณาอนุมัติ → (3) เจ้าหน้าที่ฝ่าย CC ตรวจเช็กและจัดเตรียมวัสดุ → (4) ผู้จัดการฝ่าย CC อนุมัติขั้นสุดท้าย โดยระบบจะ<strong>ตัดสต็อกอัตโนมัติทันทีในขั้นที่ 4</strong> พร้อมบันทึกวันเวลา (Timestamp) ครบทุกขั้นตอน
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <button type="button" class="faq-trigger w-full py-5 text-left flex items-center justify-between gap-6 group" aria-expanded="false">
                        <span class="font-bold text-slate-900 group-hover:text-[#0B3D8D] text-sm sm:text-[15px] leading-snug transition-colors">
                            หากเบิกอุปกรณ์ออกบูธ ต้องดำเนินการส่งคืนอย่างไร?
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-700 faq-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="faq-panel hidden pb-5 pr-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        อุปกรณ์ในหมวด <strong>อุปกรณ์ออกบูธ</strong> หรือหมวดที่กำหนดให้ต้องส่งคืน จะให้ระบุ <strong>วันกำหนดคืน</strong> แยกรายชิ้นตั้งแต่ตอนกรอกแบบฟอร์ม เมื่อใช้งานเสร็จสามารถนำส่งคืนและกด <strong>เซ็นรับคืนออนไลน์</strong> ในระบบ เพื่อให้ยอดสต็อกบวกกลับเข้าคลังอัตโนมัติ
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <button type="button" class="faq-trigger w-full py-5 text-left flex items-center justify-between gap-6 group" aria-expanded="false">
                        <span class="font-bold text-slate-900 group-hover:text-[#0B3D8D] text-sm sm:text-[15px] leading-snug transition-colors">
                            การขอจัดทำสื่อประชาสัมพันธ์ (CC Media) ต้องส่งคำขอล่วงหน้ากี่วันทำการ (SLA)?
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-700 faq-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="faq-panel hidden pb-5 pr-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ระบบคำนวณวันส่งงานอัตโนมัติโดยไม่นับวันเสาร์–อาทิตย์ ตามเกณฑ์มาตรฐาน SLA ดังนี้:
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li><strong>งานกราฟิก (Graphic Design):</strong> ล่วงหน้า 7 วันทำการ (กรณีขอแก้ไขงาน บวกเพิ่ม +3 วันทำการ)</li>
                            <li><strong>งานวิดีโอ (Video Production):</strong> ล่วงหน้า 14 วันทำการ (กรณีขอแก้ไขงาน บวกเพิ่ม +5 วันทำการ)</li>
                            <li><strong>งานถ่ายภาพ (Photography):</strong> ล่วงหน้า 5 วันทำการ</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <button type="button" class="faq-trigger w-full py-5 text-left flex items-center justify-between gap-6 group" aria-expanded="false">
                        <span class="font-bold text-slate-900 group-hover:text-[#0B3D8D] text-sm sm:text-[15px] leading-snug transition-colors">
                            สามารถดึงโปรเจกต์เก่ามาทำเวอร์ชันใหม่ (Duplicate) หรือส่งไฟล์โต้ตอบกับฝ่าย CC ได้หรือไม่?
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-700 faq-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="faq-panel hidden pb-5 pr-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ได้ครับ ในหน้าแบบฟอร์มขอจัดทำสื่อจะมีช่อง <strong>ดึงข้อมูลจากโปรเจกต์เก่ามาทำเวอร์ชันใหม่ (Duplicate)</strong> ซึ่งดึงเฉพาะคำขอเดิมของคุณมาช่วยกรอกบรีฟให้อัตโนมัติ และในหน้าติดตามสถานะยังสามารถคอมเมนต์โต้ตอบพร้อมแนบไฟล์รูปภาพหรือ PDF กับฝ่ายผลิต CC ได้แบบเรียลไทม์
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item">
                    <button type="button" class="faq-trigger w-full py-5 text-left flex items-center justify-between gap-6 group" aria-expanded="false">
                        <span class="font-bold text-slate-900 group-hover:text-[#0B3D8D] text-sm sm:text-[15px] leading-snug transition-colors">
                            กรณีใช้งานเร่งด่วนหรือส่งคำขอย้อนหลัง ระบบรองรับหรือไม่?
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-700 faq-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="faq-panel hidden pb-5 pr-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        รองรับครับ ทั้งระบบ eStock และ CC Media มีโหมด <strong>บันทึกคำขอย้อนหลัง (Retroactive Mode)</strong> โดยผู้ขอสามารถระบุวันที่ใช้งานจริงและเหตุผลความจำเป็น ระบบจะติดป้ายสถานะย้อนหลังไว้ในประวัติและรายงานเพื่อความโปร่งใสในการตรวจสอบ
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item">
                    <button type="button" class="faq-trigger w-full py-5 text-left flex items-center justify-between gap-6 group" aria-expanded="false">
                        <span class="font-bold text-slate-900 group-hover:text-[#0B3D8D] text-sm sm:text-[15px] leading-snug transition-colors">
                            ทำไมจึงต้องเข้าสู่ระบบก่อนส่งคำขอ และเหตุใดจึงเห็นเฉพาะคำขอของตนเอง?
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-700 faq-chevron transition-transform duration-200 shrink-0"></i>
                    </button>
                    <div class="faq-panel hidden pb-5 pr-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        เพื่อความปลอดภัยของข้อมูลองค์กรและการยืนยันตัวตนผู้ลงนาม e-Signature ระบบจะผูกคำขอและการแจ้งเตือนกับบัญชีพนักงานที่เข้าสู่ระบบโดยอัตโนมัติ ผู้ใช้งานทั่วไปจึงเห็นเฉพาะคำขอของตนเอง ขณะที่หัวหน้าฝ่ายและฝ่าย CC จะเห็นรายการที่เกี่ยวข้องตามสิทธิ์บทบาท (RBAC) ครับ
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- PORTFOLIO LIGHTBOX PREVIEW MODAL -->
    <div id="portfolioModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#041433]/65 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden border border-slate-200 shadow-2xl">
            <div class="px-6 py-4 bg-gradient-to-r from-[#0B3D8D] to-[#072457] text-white flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span id="pfModalCat" class="inline-block px-2.5 py-0.5 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold mb-1"></span>
                    <h3 id="pfModalTitle" class="font-bold text-sm sm:text-base leading-snug"></h3>
                </div>
                <button type="button" id="pfModalClose" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="p-6 space-y-4 text-xs sm:text-sm">
                <div id="pfModalDept" class="text-xs font-semibold text-[#0B3D8D] flex items-center gap-1.5"></div>
                <p id="pfModalDesc" class="text-slate-600 leading-relaxed"></p>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" id="pfModalCloseBtn" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">ปิด</button>
                    <a href="{{ url('/media?view=form') }}" class="px-4 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-bold transition-colors inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-paper-plane text-[10px]"></i>
                        <span>ขอจัดทำสื่อลักษณะนี้</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            // 1. Portfolio Category Filter
            const filterBtns = Array.from(document.querySelectorAll('.pf-filter-btn'));
            const pfCards = Array.from(document.querySelectorAll('.pf-card'));

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const cat = btn.dataset.filter || 'all';
                    filterBtns.forEach(b => {
                        const active = b === btn;
                        b.className = active
                            ? 'pf-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-[#0B3D8D] text-white shadow-sm transition-all'
                            : 'pf-filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-[#0B3D8D] hover:text-[#0B3D8D] transition-all';
                    });
                    pfCards.forEach(card => {
                        const show = cat === 'all' || card.dataset.category === cat;
                        card.classList.toggle('hidden', !show);
                    });
                });
            });

            // 2. Portfolio Lightbox Modal
            const modal = document.getElementById('portfolioModal');
            const mCat = document.getElementById('pfModalCat');
            const mTitle = document.getElementById('pfModalTitle');
            const mDept = document.getElementById('pfModalDept');
            const mDesc = document.getElementById('pfModalDesc');

            function closePfModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            pfCards.forEach(card => {
                card.addEventListener('click', () => {
                    if (!modal) return;
                    if (mCat) mCat.textContent = card.dataset.catlabel || '';
                    if (mTitle) mTitle.textContent = card.dataset.title || '';
                    if (mDept) mDept.innerHTML = '<i class="fa-regular fa-building"></i> <span>' + (card.dataset.dept || '') + '</span>';
                    if (mDesc) mDesc.textContent = card.dataset.desc || '';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            document.getElementById('pfModalClose')?.addEventListener('click', closePfModal);
            document.getElementById('pfModalCloseBtn')?.addEventListener('click', closePfModal);
            modal?.addEventListener('click', (e) => { if (e.target === modal) closePfModal(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closePfModal(); });

            // 3. Homepage Notification Tabs + Read/Unread Sync with eStock
            (function () {
                const STORAGE_KEY = 'kumwell_estock_read_notifs';
                const items = Array.from(document.querySelectorAll('.hn-item'));
                const tabs = Array.from(document.querySelectorAll('.hn-tab'));
                const emptyTab = document.getElementById('homeNotifEmptyTab');
                const bellBadge = document.getElementById('homeNotifBellBadge');
                const newPill = document.getElementById('homeNotifNewPill');
                const unreadNum = document.getElementById('homeNotifUnreadNum');
                const markAllBtn = document.getElementById('homeMarkAllReadBtn');
                if (!items.length) return;

                let readIds = [];
                try { readIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); } catch (e) { readIds = []; }
                if (!Array.isArray(readIds)) readIds = [];

                function saveRead() {
                    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(readIds)); } catch (e) {}
                }

                function refreshReadUI() {
                    let unread = 0;
                    items.forEach(el => {
                        const id = el.dataset.notifId || '';
                        const isRead = id && readIds.includes(id);
                        const dot = el.querySelector('.hn-unread-dot');
                        if (dot) dot.classList.toggle('hidden', isRead);
                        if (!isRead) unread++;
                    });
                    if (unreadNum) unreadNum.textContent = String(unread);
                    if (newPill) newPill.classList.toggle('hidden', unread === 0);
                    if (bellBadge) {
                        bellBadge.textContent = String(unread);
                        bellBadge.classList.toggle('hidden', unread === 0);
                    }
                }

                items.forEach(el => {
                    el.addEventListener('click', () => {
                        const id = el.dataset.notifId || '';
                        if (id && !readIds.includes(id)) {
                            readIds.push(id);
                            saveRead();
                            refreshReadUI();
                        }
                    });
                });

                markAllBtn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    items.forEach(el => {
                        const id = el.dataset.notifId || '';
                        if (id && !readIds.includes(id)) readIds.push(id);
                    });
                    saveRead();
                    refreshReadUI();
                });

                tabs.forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const tab = btn.dataset.tab || 'all';
                        tabs.forEach(t => {
                            const active = t === btn;
                            t.className = active
                                ? 'hn-tab px-2.5 py-1 rounded-lg bg-white border border-slate-200/90 text-slate-900 font-bold shadow-2xs transition-colors'
                                : 'hn-tab px-2.5 py-1 rounded-lg text-slate-500 hover:text-slate-800 font-medium transition-colors';
                        });
                        let visible = 0;
                        items.forEach(el => {
                            const show = tab === 'all' || el.dataset.notifCat === tab;
                            el.classList.toggle('hidden', !show);
                            if (show) visible++;
                        });
                        if (emptyTab) emptyTab.classList.toggle('hidden', visible > 0);
                    });
                });

                refreshReadUI();
            })();

            // 4. FAQ Accordion
            const reqNavBtn = document.getElementById('homeReqNavBtn');
            const reqNavMenu = document.getElementById('homeReqNavDropdown');
            if (reqNavBtn && reqNavMenu) {
                reqNavBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    reqNavMenu.classList.toggle('hidden');
                });
                document.addEventListener('click', (e) => {
                    if (!reqNavMenu.contains(e.target) && e.target !== reqNavBtn) {
                        reqNavMenu.classList.add('hidden');
                    }
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') reqNavMenu.classList.add('hidden');
                });
            }

            const faqItems = Array.from(document.querySelectorAll('.faq-item'));
            faqItems.forEach(item => {
                const trigger = item.querySelector('.faq-trigger');
                const panel = item.querySelector('.faq-panel');
                const chevron = item.querySelector('.faq-chevron');
                trigger?.addEventListener('click', () => {
                    const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                    // Close others for a clean accordion feel
                    faqItems.forEach(other => {
                        const ot = other.querySelector('.faq-trigger');
                        const op = other.querySelector('.faq-panel');
                        const oc = other.querySelector('.faq-chevron');
                        ot?.setAttribute('aria-expanded', 'false');
                        op?.classList.add('hidden');
                        oc?.classList.remove('rotate-180');
                    });
                    if (!isOpen) {
                        trigger.setAttribute('aria-expanded', 'true');
                        panel?.classList.remove('hidden');
                        chevron?.classList.add('rotate-180');
                    }
                });
            });
        })();
    </script>

    @include('partials.footer')

    <!-- 60fps GPU-Accelerated Scroll + Mouse Parallax & Scroll-Reveal Engine -->
    <script>
        (function () {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));

            if (prefersReduced) {
                revealEls.forEach(el => el.classList.add('is-revealed'));
                return;
            }

            // 1. Snappy Scroll-Reveal via IntersectionObserver
            if ('IntersectionObserver' in window && revealEls.length) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const rawDelay = parseInt(el.dataset.revealDelay || '0', 10);
                        const delay = el.closest('#systems') ? rawDelay : Math.round(rawDelay * 0.5);
                        if (delay > 0) {
                            setTimeout(() => el.classList.add('is-revealed'), delay);
                        } else {
                            el.classList.add('is-revealed');
                        }
                        obs.unobserve(el);
                    });
                }, { threshold: 0.05, rootMargin: '0px 0px -10px 0px' });

                revealEls.forEach(el => observer.observe(el));
            } else {
                revealEls.forEach(el => el.classList.add('is-revealed'));
            }

            // 2. Direct 1:1 Scroll Parallax (zero lag) + Crisp Subtle Mouse Parallax
            const nodes = Array.from(document.querySelectorAll('[data-parallax]')).map(el => ({
                el,
                section: el.closest('header, section') || el.parentElement,
                scope: el.dataset.parallaxScope || 'section',
                speed: parseFloat(el.dataset.parallaxSpeed || '0'),
                mouse: parseFloat(el.dataset.parallaxMouse || '0') * 0.65,
            }));

            if (!nodes.length) return;

            const isCoarsePointer = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
            let targetMouseX = 0;
            let targetMouseY = 0;
            let smoothMouseX = 0;
            let smoothMouseY = 0;
            let rafId = null;

            function scheduleRender() {
                if (rafId === null) {
                    rafId = window.requestAnimationFrame(render);
                }
            }

            function render() {
                rafId = null;
                const scrollY = window.scrollY || window.pageYOffset || 0;
                const vh = window.innerHeight || 800;

                // Snappy mouse response (no sluggish swimming)
                smoothMouseX += (targetMouseX - smoothMouseX) * 0.28;
                smoothMouseY += (targetMouseY - smoothMouseY) * 0.28;

                const needsMoreFrames =
                    Math.abs(targetMouseX - smoothMouseX) > 0.002 ||
                    Math.abs(targetMouseY - smoothMouseY) > 0.002;

                for (let i = 0; i < nodes.length; i++) {
                    const item = nodes[i];
                    const rect = item.section ? item.section.getBoundingClientRect() : item.el.getBoundingClientRect();

                    if (rect.bottom < -180 || rect.top > vh + 180) continue;

                    let scrollOffsetY = 0;
                    if (item.scope === 'hero') {
                        const clampedScroll = Math.min(scrollY, rect.height + 120);
                        scrollOffsetY = clampedScroll * item.speed;
                    } else {
                        const sectionCenter = rect.top + rect.height / 2;
                        const deltaFromCenter = sectionCenter - vh / 2;
                        scrollOffsetY = Math.max(-60, Math.min(60, deltaFromCenter * item.speed));
                    }

                    const mouseOffsetX = isCoarsePointer ? 0 : smoothMouseX * item.mouse;
                    const mouseOffsetY = isCoarsePointer ? 0 : smoothMouseY * (item.mouse * 0.6);

                    // Scroll is applied 1:1 immediately with zero trailing lag
                    const finalX = mouseOffsetX;
                    const finalY = scrollOffsetY + mouseOffsetY;

                    item.el.style.transform = `translate3d(${finalX.toFixed(1)}px, ${finalY.toFixed(1)}px, 0)`;
                }

                if (needsMoreFrames) {
                    scheduleRender();
                }
            }

            window.addEventListener('scroll', scheduleRender, { passive: true });
            window.addEventListener('resize', scheduleRender, { passive: true });

            if (!isCoarsePointer) {
                window.addEventListener('mousemove', (e) => {
                    targetMouseX = (e.clientX / window.innerWidth) - 0.5;
                    targetMouseY = (e.clientY / window.innerHeight) - 0.5;
                    scheduleRender();
                }, { passive: true });

                document.addEventListener('mouseleave', () => {
                    targetMouseX = 0;
                    targetMouseY = 0;
                    scheduleRender();
                }, { passive: true });
            }

            // Initial position pass
            scheduleRender();
        })();
    </script>

</body>
</html>
