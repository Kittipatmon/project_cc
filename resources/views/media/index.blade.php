<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kumwell CC Media Request — ระบบขอจัดทำสื่อประชาสัมพันธ์</title>

    <!-- Fonts: Anuphan + Plus Jakarta Sans (Unified Kumwell Corporate Identity) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            50:  '#EEF4FF',
                            100: '#DBE7FE',
                            200: '#BBD1FC',
                            300: '#8AB0FA',
                            400: '#4F84F2',
                            500: '#1D56C9',
                            600: '#0B3D8D',
                            700: '#093072',
                            800: '#072457',
                            900: '#051B42',
                            950: '#03112B',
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
        html, body {
            overflow-x: clip;
        }
        body {
            letter-spacing: 0.01em;
            font-synthesis-weight: none;
        }
        [x-cloak] { display: none !important; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        canvas.sig-canvas { touch-action: none; cursor: crosshair; }
        select.clean-select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748B' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 0.6rem center;
            background-repeat: no-repeat;
            background-size: 1.1rem 1.1rem;
            padding-right: 2.2rem;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
        /* Shimmer Skeleton Loader */
        .skeleton-shimmer {
            background: linear-gradient(90deg, #E2E8F0 25%, #F8FAFC 40%, #E2E8F0 65%);
            background-size: 400% 100%;
            animation: kw-shimmer 1.35s ease-in-out infinite;
        }
        @keyframes kw-shimmer {
            0% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        /* Hide visual scrollbars while keeping smooth wheel/touch scrolling */
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Soft dimensional card shadow across all pages & panels */
        main .bg-white[class*="rounded-xl"][class*="border"],
        main .bg-white[class*="rounded-2xl"][class*="border"],
        .kw-card-shadow {
            box-shadow: 0 4px 16px -4px rgba(11, 61, 141, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.045);
        }
        .kw-card-shadow-hover {
            box-shadow: 0 4px 16px -4px rgba(11, 61, 141, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.05);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .kw-card-shadow-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px -6px rgba(11, 61, 141, 0.15), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
        }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F8F9FC] text-slate-800 antialiased font-sans min-h-screen flex flex-col" x-data="mediaApp()" x-init="initApp()">

    <!-- ======================================================== -->
    <!-- TOP NAVIGATION BAR (Exact Kumwell eStock Navy & Gold)    -->
    <!-- ======================================================== -->
    <header class="bg-gradient-to-r from-[#0B3D8D] via-[#093275] to-[#072457] text-white border-b border-[#051B42] shadow-md sticky top-0 z-40" @click.away="showMobileNav = false">
        <div class="w-full px-5 sm:px-8 lg:px-10 h-16 flex items-center justify-between gap-2 sm:gap-4">

            <!-- Left: Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-clapperboard text-xs sm:text-sm"></i>
                </div>
                <div class="leading-tight">
                    <div class="font-bold text-sm sm:text-[16px] tracking-tight text-white">Kumwell CC Media</div>
                    <div class="text-[9.5px] sm:text-[10px] font-medium text-amber-300/90 tracking-wide">CC Digital Systems</div>
                </div>
            </a>

            <!-- Center: Translucent Dark-Navy Pill Navigation (lg+ Desktop & iPad Landscape) -->
            <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1 bg-[#061D47]/75 backdrop-blur-md border border-white/15 px-1.5 py-1.5 rounded-full text-xs xl:text-[13px] font-medium text-slate-200 shadow-inner">
                <a href="{{ url('/') }}"
                   class="px-2.5 xl:px-3.5 py-1.5 rounded-full text-slate-200 hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">
                    หน้าหลัก
                </a>
                <button type="button" @click="switchMode('catalog')"
                        :class="currentMode === 'catalog' ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-amber-300'"
                        class="px-2.5 xl:px-3.5 py-1.5 rounded-full transition-colors whitespace-nowrap">
                    บริการผลิตสื่อ
                </button>
                <button type="button" @click="switchMode('form')"
                        :class="currentMode === 'form' ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-amber-300'"
                        class="px-2.5 xl:px-3.5 py-1.5 rounded-full transition-colors whitespace-nowrap">
                    ฟอร์มขอจัดทำสื่อ
                </button>
                <button type="button" @click="switchMode('requests')"
                        :class="currentMode === 'requests' ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-amber-300'"
                        class="px-2.5 xl:px-3.5 py-1.5 rounded-full transition-colors inline-flex items-center gap-1.5 whitespace-nowrap">
                    <span>คำขอและสถานะ</span>
                    <span x-show="authUser && (activeRequestsCount + pendingApprovals.length) > 0" x-cloak
                          class="px-1.5 py-0.2 rounded-full text-[10px] font-bold tabular-nums bg-[#FFB800] text-[#072457]"
                          x-text="activeRequestsCount + pendingApprovals.length"></span>
                </button>
            </nav>

            <!-- Right: Notification Bell (Only after Login) + User Profile / Login -->
            <div class="flex items-center gap-2.5 shrink-0">

                <!-- Unified Notification Bell (Identical across Homepage, eStock & CC Media) -->
                <div x-show="authUser" x-cloak class="relative" @click.away="showNotifDropdown = false">
                    <button type="button" @click="showNotifDropdown = !showNotifDropdown; showUserDropdown = false" title="การแจ้งเตือนอัตโนมัติ"
                            :class="unreadNotifCount > 0 ? 'border-amber-300/60 bg-[#061D47]/85 text-amber-300 hover:bg-[#061D47]' : 'border-white/20 bg-[#061D47]/70 text-slate-200 hover:bg-[#061D47] hover:text-amber-300'"
                            class="relative w-9 h-9 rounded-full border flex items-center justify-center transition-colors shadow-sm">
                        <i class="fa-regular fa-bell text-sm"></i>
                        <span x-show="unreadNotifCount > 0" x-cloak
                              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center tabular-nums shadow-sm ring-2 ring-[#072457]"
                              x-text="unreadNotifCount"></span>
                    </button>

                    <div x-show="showNotifDropdown" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="fixed left-3 right-3 top-[68px] sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80 bg-white rounded-xl border border-slate-200 shadow-xl z-50 overflow-hidden text-slate-800">
                        <div class="px-3.5 py-2.5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="text-[11.5px] font-bold text-slate-900">การแจ้งเตือนอัตโนมัติ</span>
                                <span x-show="unreadNotifCount > 0" x-cloak
                                      class="px-1.5 py-0.2 rounded-full bg-rose-50 text-rose-600 text-[9.5px] font-bold tabular-nums"
                                      x-text="unreadNotifCount + ' ใหม่'"></span>
                            </div>
                            <button type="button" @click="markAllNotifsRead()"
                                    class="text-[10.5px] font-semibold text-[#0B3D8D] hover:underline shrink-0">
                                อ่านทั้งหมดแล้ว
                            </button>
                        </div>
                        <div class="px-2.5 py-1.5 bg-slate-50/70 border-b border-slate-100 flex items-center gap-1 text-[10.5px]">
                            <button type="button" @click="notifTab = 'all'"
                                    :class="notifTab === 'all' ? 'bg-white text-slate-900 font-bold shadow-xs border border-slate-200' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2 py-0.5 rounded-md transition-colors">
                                ทั้งหมด (<span x-text="notifications.length"></span>)
                            </button>
                            <button type="button" @click="notifTab = 'approval'"
                                    :class="notifTab === 'approval' ? 'bg-white text-slate-900 font-bold shadow-xs border border-slate-200' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2 py-0.5 rounded-md transition-colors">
                                รออนุมัติ
                            </button>
                            <button type="button" @click="notifTab = 'stock'"
                                    :class="notifTab === 'stock' ? 'bg-white text-slate-900 font-bold shadow-xs border border-slate-200' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2 py-0.5 rounded-md transition-colors">
                                สต็อก / หมดอายุ
                            </button>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            <template x-if="filteredNotifications.length === 0">
                                <div class="py-6 px-4 text-center text-[11px] text-slate-400">ไม่มีรายการแจ้งเตือนในหมวดนี้</div>
                            </template>
                            <template x-for="n in filteredNotifications" :key="n.id">
                                <button type="button" @click="openFromNotification(n)"
                                        class="w-full text-left px-3 py-2 hover:bg-slate-50 flex items-start gap-2.5 transition-colors">
                                    <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 mt-0.5 text-[11px]"
                                         :class="n.severity === 'danger' ? 'bg-rose-50 text-rose-600' : (n.severity === 'warning' ? 'bg-amber-50 text-amber-600' : 'bg-indigo-50 text-[#0B3D8D]')">
                                        <i class="fa-solid"
                                           :class="n.category === 'approval' ? 'fa-file-signature' : (n.severity === 'danger' ? 'fa-calendar-xmark' : 'fa-triangle-exclamation')"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-[11.5px] font-bold text-slate-900 leading-snug" x-text="n.title"></div>
                                        <div class="text-[10.5px] text-slate-500 mt-0.5 leading-snug" x-text="n.message"></div>
                                        <div x-show="n.time" class="text-[9.5px] text-slate-400 mt-0.5 tabular-nums" x-text="n.time"></div>
                                    </div>
                                    <span x-show="!isNotifRead(n.id)" class="w-1.5 h-1.5 rounded-full bg-[#0B3D8D] shrink-0 mt-1.5"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Authenticated User Profile OR Guest Login Button -->
                <div class="relative" @click.away="showUserDropdown = false">
                    <template x-if="authUser">
                        <button type="button" @click="showUserDropdown = !showUserDropdown; showNotifDropdown = false"
                                class="flex items-center gap-2.5 pl-2.5 pr-1.5 py-1 rounded-full bg-[#061D47]/70 hover:bg-[#061D47] border border-white/15 hover:border-amber-300/50 transition-all text-left">
                            <div class="hidden xl:block text-right leading-tight pl-1">
                                <div class="text-xs font-semibold text-white" x-text="authUser.full_name"></div>
                                <div class="text-[10.5px] text-amber-300/85 truncate max-w-[150px]" x-text="authUser.dept_name"></div>
                            </div>
                            <div class="relative w-8 h-8 rounded-full bg-[#FFB800] text-[#072457] text-xs font-bold flex items-center justify-center shadow-sm shrink-0">
                                <span x-text="userInitials"></span>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#061D47]"></span>
                            </div>
                        </button>
                    </template>
                    <template x-if="!authUser">
                        <a href="{{ route('login') }}" title="เข้าสู่ระบบด้วยรหัสพนักงาน"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#FFB800] hover:bg-amber-400 text-[#072457] text-xs font-bold shadow-sm transition-colors">
                            <i class="fa-solid fa-right-to-bracket text-[12px]"></i>
                            <span class="hidden sm:inline">เข้าสู่ระบบ</span>
                        </a>
                    </template>

                    <div x-show="showUserDropdown && authUser" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-64 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden text-slate-800">
                        <div class="p-4 bg-slate-50/80 border-b border-slate-100">
                            <div class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-emerald-700 mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span>เข้าสู่ระบบแล้ว</span>
                            </div>
                            <div class="text-sm font-bold text-slate-900 truncate" x-text="authUser?.full_name"></div>
                            <div x-show="authUser?.dept_name" class="mt-2 text-[11px] text-slate-600 bg-white border border-slate-200/80 rounded-lg px-2.5 py-1.5 truncate">
                                <i class="fa-regular fa-building text-slate-400 mr-1"></i>
                                <span x-text="authUser?.dept_name"></span>
                            </div>
                            <div class="mt-1.5 text-[10.5px] font-semibold text-[#0B3D8D] bg-indigo-50 border border-indigo-200/80 rounded-lg px-2.5 py-1 flex items-center gap-1.5 truncate">
                                <i class="fa-solid fa-user-shield text-[10px]"></i>
                                <span class="truncate" x-text="rbac.roleName"></span>
                            </div>
                        </div>
                        <div class="p-2 space-y-1">
                            <a href="{{ url('/') }}" class="w-full px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100 flex items-center gap-2.5 transition-colors">
                                <i class="fa-solid fa-house text-indigo-600 w-4 text-center"></i>
                                <span>กลับหน้าหลัก Kumwell CC</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 transition-colors">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                    <span>ออกจากระบบ</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile & iPad Portrait Sub-Bar (< lg) -->
        <div class="lg:hidden bg-white text-slate-800 border-t border-slate-200/80 border-b border-slate-200 px-5 sm:px-8 py-2.5 flex items-center justify-between">
            <button type="button" @click="showMobileNav = !showMobileNav" aria-label="เปิดเมนูนำทาง"
                    class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200/80 text-slate-800 text-xs font-semibold transition-colors">
                <i class="fa-solid text-sm text-[#0B3D8D]" :class="showMobileNav ? 'fa-xmark' : 'fa-bars'"></i>
                <span>เมนู</span>
            </button>
            <div class="text-xs font-semibold text-[#0B3D8D]"
                 x-text="currentMode === 'catalog' ? 'บริการผลิตสื่อ' : (currentMode === 'form' ? 'ฟอร์มขอจัดทำสื่อ' : (currentMode === 'approvals' ? 'รอฉันอนุมัติ' : 'คำขอและสถานะ'))"></div>
        </div>

        <!-- Mobile & iPad Portrait Collapsible Menu (< lg) -->
        <div x-show="showMobileNav" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="lg:hidden bg-white text-slate-800 border-b border-slate-200 px-5 sm:px-8 py-3 shadow-lg">
            <nav class="flex flex-col sm:grid sm:grid-cols-2 gap-1 text-sm font-medium">
                <a href="{{ url('/') }}" class="px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100 flex items-center gap-3">
                    <i class="fa-solid fa-house text-xs w-4 text-center text-slate-400"></i>
                    <span>หน้าหลัก</span>
                </a>
                <button type="button" @click="switchMode('catalog'); showMobileNav = false"
                        :class="currentMode === 'catalog' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100'"
                        class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center gap-3">
                    <i class="fa-solid fa-clapperboard text-xs w-4 text-center" :class="currentMode === 'catalog' ? 'text-indigo-600' : 'text-slate-400'"></i>
                    <span>บริการผลิตสื่อ</span>
                </button>
                <button type="button" @click="switchMode('form'); showMobileNav = false"
                        :class="currentMode === 'form' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100'"
                        class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center gap-3">
                    <i class="fa-solid fa-file-pen text-xs w-4 text-center" :class="currentMode === 'form' ? 'text-indigo-600' : 'text-slate-400'"></i>
                    <span>ฟอร์มขอจัดทำสื่อ</span>
                </button>
                <button type="button" @click="switchMode('requests'); showMobileNav = false"
                        :class="currentMode === 'requests' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100'"
                        class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center justify-between">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-list-check text-xs w-4 text-center" :class="currentMode === 'requests' ? 'text-indigo-600' : 'text-slate-400'"></i>
                        <span>คำขอและสถานะ</span>
                    </span>
                    <span x-show="authUser && (activeRequestsCount + pendingApprovals.length) > 0" x-cloak class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FFB800] text-[#072457]" x-text="activeRequestsCount + pendingApprovals.length"></span>
                </button>
            </nav>
        </div>
    </header>

    <!-- ======================================================== -->
    <!-- MAIN CONTENT                                             -->
    <!-- ======================================================== -->
    <main class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-6 sm:py-8 flex-1 w-full">

        <!-- Toast Alert -->
        <div x-show="toast.show" x-cloak x-transition
             class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 px-5 py-3 rounded-xl shadow-xl border text-xs sm:text-sm font-semibold flex items-center gap-2.5"
             :class="toast.type === 'error' ? 'bg-rose-600 text-white border-rose-500' : 'bg-[#072457] text-white border-amber-400/50'">
            <i class="fa-solid" :class="toast.type === 'error' ? 'fa-circle-xmark text-rose-200' : 'fa-circle-check text-[#FFB800]'"></i>
            <span x-text="toast.message"></span>
        </div>

        <!-- SHIMMER SKELETON LOADER -->
        <div x-show="isLoading" class="space-y-6" aria-busy="true">
            <div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl skeleton-shimmer shrink-0"></div>
                    <div class="space-y-2">
                        <div class="h-4 w-56 rounded skeleton-shimmer"></div>
                        <div class="h-3 w-72 max-w-[60vw] rounded skeleton-shimmer"></div>
                    </div>
                </div>
                <div class="flex gap-2.5">
                    <div class="h-10 w-48 rounded-lg skeleton-shimmer"></div>
                    <div class="h-10 w-36 rounded-lg skeleton-shimmer"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="n in 6" :key="'sk-' + n">
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="w-11 h-11 rounded-xl skeleton-shimmer"></div>
                            <div class="h-6 w-24 rounded-full skeleton-shimmer"></div>
                        </div>
                        <div class="h-4 w-3/4 rounded skeleton-shimmer"></div>
                        <div class="h-3 w-full rounded skeleton-shimmer"></div>
                        <div class="h-9 w-full rounded-lg skeleton-shimmer mt-2"></div>
                    </div>
                </template>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 1: บริการผลิตสื่อ (MEDIA SERVICE CATALOG — Matches eStock Style) -->
        <!-- ===================================================================== -->
        <div x-show="!isLoading && currentMode === 'catalog'" x-cloak class="space-y-6">

            <!-- Top Filter Bar (Exact eStock Card Style) -->
            <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 shrink-0">
                    <div class="w-11 h-11 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-clapperboard"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            ระบบขอจัดทำสื่อประชาสัมพันธ์ (CC Media Request)
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            เลือกประเภทงานสื่อที่ต้องการ ระบบคำนวณกำหนดส่งล่วงหน้า (SLA วันทำการ) ให้อัตโนมัติ
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 lg:max-w-2xl lg:justify-end">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="catalogSearch" placeholder="ค้นหาประเภทสื่อ เช่น โปสเตอร์, วิดีโอ, ถ่ายภาพ..."
                               class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15">
                    </div>

                    <select x-model="catalogTypeFilter"
                            class="clean-select h-10 px-3.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-medium focus:outline-none cursor-pointer transition-colors"
                            style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%23FFFFFF' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E&quot;);">
                        <option value="all" class="bg-white text-slate-800">ทุกประเภทสื่อ (3 หมวด)</option>
                        <option value="graphic" class="bg-white text-slate-800">1. งานกราฟิก (7 วันทำการ)</option>
                        <option value="video" class="bg-white text-slate-800">2. งานวิดีโอ (14 วันทำการ)</option>
                        <option value="photo" class="bg-white text-slate-800">3. งานถ่ายภาพ (5 วันทำการ)</option>
                    </select>

                    <!-- Card / Table View Toggle -->
                    <div class="inline-flex items-center p-1 rounded-lg bg-slate-100 border border-slate-200/80 self-end sm:self-auto shrink-0">
                        <button type="button" @click="catalogViewMode = 'card'"
                                :class="catalogViewMode === 'card' ? 'bg-white text-[#0B3D8D] shadow-xs font-semibold' : 'text-slate-500 hover:text-slate-800'"
                                class="h-8 px-2.5 rounded-md text-xs transition-all inline-flex items-center gap-1.5" title="แสดงแบบการ์ด">
                            <i class="fa-solid fa-grip text-[11px]"></i>
                            <span>การ์ด</span>
                        </button>
                        <button type="button" @click="catalogViewMode = 'table'"
                                :class="catalogViewMode === 'table' ? 'bg-white text-[#0B3D8D] shadow-xs font-semibold' : 'text-slate-500 hover:text-slate-800'"
                                class="h-8 px-2.5 rounded-md text-xs transition-all inline-flex items-center gap-1.5" title="แสดงแบบตาราง">
                            <i class="fa-solid fa-table-list text-[11px]"></i>
                            <span>ตาราง</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- SLA Quick Reference Strip -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-[#0B3D8D] flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-palette"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">งานกราฟิก (Graphic)</div>
                            <div class="text-[11px] text-slate-500">สิ่งพิมพ์ &amp; ออนไลน์ • แก้ไข +3 วันทำการ</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-[#0B3D8D] text-xs font-bold tabular-nums shrink-0">7 วันทำการ</span>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-film"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">งานวิดีโอ (Video)</div>
                            <div class="text-[11px] text-slate-500">โปรโมต สัมภาษณ์ อีเวนต์ • แก้ไข +5 วันทำการ</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-xs font-bold tabular-nums shrink-0">14 วันทำการ</span>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">งานถ่ายภาพ (Photo)</div>
                            <div class="text-[11px] text-slate-500">อีเวนต์ สินค้า บุคคล (ไม่นับเสาร์–อาทิตย์)</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold tabular-nums shrink-0">5 วันทำการ</span>
                </div>
            </div>

            <!-- Service Catalog Grid (Card View) -->
            <div x-show="catalogViewMode === 'card'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="svc in filteredServices" :key="svc.id">
                    <div class="bg-white rounded-xl border border-slate-200/90 hover:border-indigo-300 kw-card-shadow-hover flex flex-col justify-between overflow-hidden">
                        <div class="p-5 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-base shrink-0"
                                     :class="svc.type === 'graphic' ? 'bg-indigo-50 text-[#0B3D8D]' : (svc.type === 'video' ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600')">
                                    <i class="fa-solid" :class="svc.icon"></i>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold tabular-nums border"
                                      :class="svc.type === 'graphic' ? 'bg-indigo-50/70 text-[#0B3D8D] border-indigo-200' : (svc.type === 'video' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200')"
                                      x-text="'ล่วงหน้า ' + svc.slaDays + ' วันทำการ'"></span>
                            </div>

                            <div>
                                <div class="text-[11px] font-semibold uppercase tracking-wide"
                                     :class="svc.type === 'graphic' ? 'text-[#0B3D8D]' : (svc.type === 'video' ? 'text-amber-600' : 'text-emerald-600')"
                                     x-text="svc.categoryLabel"></div>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 mt-0.5" x-text="svc.subtype"></h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed" x-text="svc.desc"></p>
                            </div>

                            <div class="rounded-lg border border-slate-200/80 divide-y divide-slate-100 text-[11px]">
                                <div class="px-3 py-1.5 flex items-center justify-between">
                                    <span class="text-slate-500">ส่งได้เร็วสุด</span>
                                    <span class="font-semibold text-slate-800 tabular-nums" x-text="formatThaiDate(calcMinDeadline(svc.type))"></span>
                                </div>
                                <div class="px-3 py-1.5 flex items-center justify-between">
                                    <span class="text-slate-500">กรณีขอแก้ไขงาน</span>
                                    <span class="font-medium text-slate-700" x-text="svc.revisionNote"></span>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-1">
                            <button type="button" @click="startRequestWithService(svc)"
                                    class="w-full h-10 px-4 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                                <i class="fa-solid fa-plus text-[11px]"></i>
                                <span>เลือกสร้างคำขอประเภทนี้</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Service Catalog Table (Table View) -->
            <div x-show="catalogViewMode === 'table'" x-cloak class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="py-3.5 px-4">หมวดหมู่</th>
                                <th class="py-3.5 px-4">รูปแบบงาน &amp; รายละเอียด</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">กำหนดล่วงหน้า (SLA)</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">ส่งได้เร็วสุด</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">กรณีขอแก้ไขงาน</th>
                                <th class="py-3.5 px-4 text-right whitespace-nowrap">ดำเนินการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-if="filteredServices.length === 0">
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-slate-400">ไม่พบบริการผลิตสื่อที่ค้นหา</td>
                                </tr>
                            </template>
                            <template x-for="svc in filteredServices" :key="'tbl-' + svc.id">
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs shrink-0"
                                                  :class="svc.type === 'graphic' ? 'bg-indigo-50 text-[#0B3D8D]' : (svc.type === 'video' ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600')">
                                                <i class="fa-solid" :class="svc.icon"></i>
                                            </span>
                                            <span class="font-bold"
                                                  :class="svc.type === 'graphic' ? 'text-[#0B3D8D]' : (svc.type === 'video' ? 'text-amber-700' : 'text-emerald-700')"
                                                  x-text="svc.categoryLabel"></span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 min-w-[240px]">
                                        <div class="font-bold text-slate-900" x-text="svc.subtype"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed" x-text="svc.desc"></div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold tabular-nums border"
                                              :class="svc.type === 'graphic' ? 'bg-indigo-50/70 text-[#0B3D8D] border-indigo-200' : (svc.type === 'video' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200')"
                                              x-text="svc.slaDays + ' วันทำการ'"></span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-slate-800 tabular-nums" x-text="formatThaiDate(calcMinDeadline(svc.type))"></td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-slate-600" x-text="svc.revisionNote"></td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <button type="button" @click="startRequestWithService(svc)"
                                                class="px-3.5 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                            <span>สร้างคำขอ</span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 2: ฟอร์มขอจัดทำสื่อ + บรีฟกราฟิก + Live Preview (Step 1)          -->
        <!-- ===================================================================== -->
        <div x-show="!isLoading && currentMode === 'form'" x-cloak class="space-y-5">

            <!-- Page Header Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900">แบบฟอร์มขอจัดทำสื่อ &amp; บรีฟงาน</h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            กราฟิก 7 วันทำการ · วิดีโอ 14 วันทำการ · ถ่ายภาพ 5 วันทำการ (ไม่นับเสาร์–อาทิตย์)
                        </p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold self-start sm:self-auto">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>อนุมัติออนไลน์ 3 ขั้นตอน (e-Signature)</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- LEFT 8 COLS: Form Sections -->
                <div class="lg:col-span-8 space-y-5">

                    <!-- CARD 1: Requester Info + Duplicate + Media Type & SLA -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">1</span>
                                <h2 class="text-sm font-semibold text-slate-900">ข้อมูลผู้ขอและประเภทสื่อที่ต้องการ</h2>
                            </div>
                            <span class="text-[11px] text-slate-400">ดึงข้อมูลจากบัญชีพนักงานอัตโนมัติ</span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-4">
                            <!-- Authenticated Requester Strip OR Login Prompt -->
                            <template x-if="authUser">
                                <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-full bg-[#0B3D8D] text-[#FFB800] text-xs font-bold flex items-center justify-center shrink-0" x-text="userInitials"></div>
                                        <div class="min-w-0">
                                            <div class="text-xs sm:text-sm font-bold text-slate-900 truncate" x-text="authUser.full_name"></div>
                                            <div class="text-[11px] text-slate-500 truncate" x-text="authUser.dept_name || 'ไม่ระบุฝ่าย'"></div>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10.5px] font-semibold shrink-0">ยืนยันตัวตนแล้ว</span>
                                </div>
                            </template>
                            <template x-if="!authUser">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-amber-50 border border-amber-200">
                                    <div class="flex items-center gap-2.5 text-xs text-amber-900">
                                        <i class="fa-solid fa-lock text-amber-600 shrink-0"></i>
                                        <span>กรุณาเข้าสู่ระบบด้วยบัญชีพนักงานก่อนส่งคำขอจัดทำสื่อ</span>
                                    </div>
                                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold text-center shrink-0 transition-colors">
                                        เข้าสู่ระบบ →
                                    </a>
                                </div>
                            </template>

                            <!-- Duplicate from Old Project (Memo Item 1 & 6) -->
                            <div class="p-3.5 rounded-xl bg-indigo-50/50 border border-indigo-200/70 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <label class="text-xs font-semibold text-[#0B3D8D] flex items-center gap-1.5">
                                        <i class="fa-regular fa-clone"></i>
                                        <span>ดึงข้อมูลจากโปรเจกต์เก่ามาทำเวอร์ชันใหม่ (Duplicate)</span>
                                    </label>
                                    <button type="button" x-show="form.duplicatedFromCode" x-cloak @click="clearDuplicate()"
                                            class="text-[11px] text-rose-600 hover:underline">ล้างการคัดลอก</button>
                                </div>
                                <select @change="duplicateFromRequest($event.target.value)" x-model="duplicateSelectId"
                                        :disabled="!authUser || myMediaRequests.length === 0"
                                        class="clean-select w-full h-9 px-3 rounded-lg border border-indigo-200 bg-white disabled:bg-slate-50 disabled:text-slate-400 text-xs text-slate-700 focus:outline-none focus:border-indigo-500">
                                    <option value="" x-text="!authUser ? '— กรุณาเข้าสู่ระบบเพื่อดึงคำขอเก่าของคุณ —' : (myMediaRequests.length === 0 ? '— ยังไม่มีคำขอจัดทำสื่อเก่าของคุณในระบบ —' : '— สร้างคำขอใหม่ (หรือเลือกจากคำขอเดิมของคุณ ' + myMediaRequests.length + ' รายการ) —')"></option>
                                    <template x-for="r in myMediaRequests" :key="'dup-' + r.id">
                                        <option :value="r.id" x-text="r.code + ' • ' + r.title + ' (' + r.mediaSubtype + ')'"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Nickname + Locked Dept -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">ชื่อเล่นผู้บรีฟ (สำหรับประสานงาน)</label>
                                    <input type="text" x-model="form.requesterNickname" placeholder="เช่น กิต, แอน, บอล"
                                           class="w-full h-10 px-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">ฝ่าย / แผนก</label>
                                    <div class="relative">
                                        <input type="text" :value="authUser?.dept_name || 'กรุณาเข้าสู่ระบบ'" readonly
                                               class="w-full h-10 px-3 pr-9 rounded-lg border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed">
                                        <i class="fa-solid fa-lock text-slate-400 text-xs absolute right-3 top-1/2 -translate-y-1/2"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Media Type + Subtype -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">ประเภทสื่อ <span class="text-rose-500">*</span></label>
                                    <select x-model="form.mediaType" @change="onMediaTypeChange()"
                                            class="clean-select w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                                        <option value="graphic">งานกราฟิก — ล่วงหน้า 7 วันทำการ</option>
                                        <option value="video">งานวิดีโอ — ล่วงหน้า 14 วันทำการ</option>
                                        <option value="photo">งานถ่ายภาพ — ล่วงหน้า 5 วันทำการ</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">รูปแบบ / ประเภทย่อย <span class="text-rose-500">*</span></label>
                                    <select x-model="form.mediaSubtype"
                                            class="clean-select w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                                        <template x-for="sub in subtypesForCurrentType" :key="sub">
                                            <option :value="sub" x-text="sub"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <!-- Deadline + Urgency -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">วันที่ต้องการรับงาน (Deadline) <span class="text-rose-500">*</span></label>
                                    <input type="date" x-model="form.deadlineDate"
                                           class="w-full h-10 px-3 rounded-lg border text-xs sm:text-sm tabular-nums focus:outline-none focus:border-indigo-500"
                                           :class="(form.deadlineDate && form.deadlineDate < minDeadlineDate && !form.isRetroactive) ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300'">
                                    <div class="text-[11px] text-slate-500 mt-1" x-show="!form.isRetroactive">
                                        กำหนดเร็วสุดตาม SLA (<span x-text="currentSlaDays"></span> วันทำการ): <strong class="text-[#0B3D8D]" x-text="formatThaiDate(minDeadlineDate)"></strong>
                                    </div>
                                    <!-- Special Auto-Appearing Retroactive Trigger Button (Memo Item 7) -->
                                    <div x-show="form.deadlineDate && form.deadlineDate < minDeadlineDate && !form.isRetroactive" x-cloak
                                         class="mt-2 p-2.5 rounded-lg bg-rose-50 border border-rose-200 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] font-semibold text-rose-800">
                                            <i class="fa-solid fa-triangle-exclamation mr-1"></i>วันที่เลือกเร็วกว่า SLA หรือเป็นวันย้อนหลัง
                                        </span>
                                        <button type="button" @click="form.isRetroactive = true; form.actualUsedDate = form.deadlineDate"
                                                class="px-2.5 py-1 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold shadow-2xs transition-colors">
                                            เปิดโหมดคำขอย้อนหลัง
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">ระดับความเร่งด่วน</label>
                                    <select x-model="form.urgency"
                                            class="clean-select w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                                        <option value="ปกติ">ปกติ (ตาม SLA มาตรฐาน)</option>
                                        <option value="เร่งด่วน">เร่งด่วน (โปรดระบุเหตุผลในหมายเหตุ)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Retroactive Mode Toggle (Memo Item 7) -->
                            <div class="rounded-xl border p-3.5 transition-all"
                                 :class="form.isRetroactive ? 'bg-rose-50/80 border-rose-300' : 'bg-slate-50/70 border-slate-200/80'">
                                <label class="flex items-center justify-between gap-3 cursor-pointer">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                                             :class="form.isRetroactive ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600'">
                                            <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold" :class="form.isRetroactive ? 'text-rose-800' : 'text-slate-800'">
                                                โหมดคำขอย้อนหลัง / เร่งด่วนพิเศษ (Retroactive Mode)
                                            </div>
                                            <div class="text-[11px] text-slate-500">
                                                กรณีงานเร่งด่วนที่ต้องใช้ก่อนกำหนด SLA หรือบันทึกย้อนหลัง ต้องได้รับอนุมัติจากผู้จัดการ CC และติด Flag ใน KPI
                                            </div>
                                        </div>
                                    </div>
                                    <input type="checkbox" x-model="form.isRetroactive" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500">
                                </label>
                                <div x-show="form.isRetroactive" x-cloak class="mt-3 pt-3 border-t border-rose-200/80 space-y-3">
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="text-[10.5px] font-semibold text-rose-700 mr-1 self-center">เลือกเหตุผลด่วน:</span>
                                        <template x-for="preset in ['ผู้บริหารสั่งด่วนหน้างาน', 'กิจกรรมเกิดขึ้นแล้วและต้องบันทึกย้อนหลัง', 'ประสานงานหน้างานก่อนส่งบรีฟในระบบ']" :key="preset">
                                            <button type="button" @click="form.retroactiveReason = preset"
                                                    class="px-2.5 py-1 rounded-full text-[10.5px] font-semibold border transition-colors"
                                                    :class="form.retroactiveReason === preset ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-rose-700 border-rose-200 hover:border-rose-400'"
                                                    x-text="preset"></button>
                                        </template>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-rose-800 mb-1">วันที่ใช้งานจริง *</label>
                                            <input type="date" x-model="form.actualUsedDate"
                                                   class="w-full h-9 px-3 rounded-lg border border-rose-300 bg-white text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-rose-800 mb-1">เหตุผลความจำเป็น *</label>
                                            <input type="text" x-model="form.retroactiveReason" placeholder="เช่น ผู้บริหารสั่งด่วนหน้างาน / เปลี่ยนกำหนดการกะทันหัน"
                                                   class="w-full h-9 px-3 rounded-lg border border-rose-300 bg-white text-xs">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: Creative & Graphic Brief Details (Memo Item 6) -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">2</span>
                                <h2 class="text-sm font-semibold text-slate-900">รายละเอียดบรีฟงาน (Creative &amp; Graphic Brief)</h2>
                            </div>
                            <span class="text-[11px] text-slate-400">ข้อมูลครบถ้วนช่วยลดรอบการขอข้อมูลเพิ่ม</span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">ชื่องาน / ชื่อโปรเจกต์ <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="form.title" placeholder="เช่น Artwork ประชาสัมพันธ์งานสัมมนา Smart Lightning 2026"
                                       class="w-full h-10 px-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">จุดประสงค์การใช้งาน</label>
                                <input type="text" x-model="form.purpose" placeholder="เช่น เพื่อประชาสัมพันธ์เชิญชวนลูกค้าลงทะเบียน หรือใช้เปิดในบูธแสดงสินค้า"
                                       class="w-full h-10 px-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                            </div>

                            <!-- Multi-Select Channels -->
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-2">ช่องทางเผยแพร่ (เลือกได้หลายช่องทาง)</label>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="ch in availableChannels" :key="ch">
                                        <button type="button" @click="toggleChannel(ch)"
                                                :class="form.channels.includes(ch) ? 'bg-[#0B3D8D] text-white border-[#0B3D8D]' : 'bg-white text-slate-600 border-slate-300 hover:border-indigo-400'"
                                                class="px-3 py-1.5 rounded-full border text-xs font-medium transition-colors inline-flex items-center gap-1.5">
                                            <i class="fa-solid text-[10px]" :class="form.channels.includes(ch) ? 'fa-check text-[#FFB800]' : 'fa-plus text-slate-400'"></i>
                                            <span x-text="ch"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">ขนาดชิ้นงาน / สัดส่วน (Dimensions)</label>
                                    <input type="text" x-model="form.dimensions" placeholder="เช่น 1080×1080 px, A4 แนวตั้ง, 1920×1080 px"
                                           class="w-full h-10 px-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">ข้อความพาดหัวหลัก (Headline)</label>
                                    <input type="text" x-model="form.headline" placeholder="ข้อความหลักที่ต้องการให้เด่นที่สุดบนชิ้นงาน"
                                           class="w-full h-10 px-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">ข้อความรอง (Sub-headline)</label>
                                <input type="text" x-model="form.subHeadline" placeholder="ข้อความขยายความใต้พาดหัวหลัก"
                                       class="w-full h-10 px-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">รายละเอียดเนื้อหา / ข้อความที่ต้องใส่ในชิ้นงาน (Detail)</label>
                                <textarea rows="3" x-model="form.detail" placeholder="ระบุวันเวลา สถานที่ ข้อความบังคับ ข้อมูลสินค้า หรือแนวทางที่ต้องการ..."
                                          class="w-full p-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">หมายเหตุเพิ่มเติม (Note)</label>
                                <textarea rows="2" x-model="form.note" placeholder="เช่น โทนสีที่ต้องการ ข้อควรระวัง หรือลิงก์ Reference เพิ่มเติม"
                                          class="w-full p-3 rounded-lg border border-slate-300 text-xs sm:text-sm focus:outline-none focus:border-indigo-500"></textarea>
                            </div>

                            <!-- File Attachments (png/jpg/pdf) -->
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">แนบไฟล์อ้างอิง / Reference (PNG, JPG, PDF — สูงสุด 10MB/ไฟล์)</label>
                                <label class="flex flex-col items-center justify-center p-5 rounded-xl border-2 border-dashed border-slate-300 hover:border-indigo-400 bg-slate-50/70 cursor-pointer transition-colors">
                                    <i class="fa-solid fa-cloud-arrow-up text-xl text-indigo-600 mb-1.5"></i>
                                    <span class="text-xs font-semibold text-slate-700">คลิกเพื่อเลือกไฟล์ภาพหรือ PDF อ้างอิง</span>
                                    <span class="text-[11px] text-slate-400 mt-0.5">เลือกได้หลายไฟล์พร้อมกัน (.png, .jpg, .pdf)</span>
                                    <input type="file" multiple accept=".png,.jpg,.jpeg,.webp,.pdf" @change="handleFileSelect($event)" class="hidden">
                                </label>
                                <div x-show="selectedFiles.length > 0" x-cloak class="mt-3 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                    <template x-for="(item, idx) in selectedFiles" :key="'ref-up-' + idx">
                                        <div class="group relative rounded-xl border border-slate-200 bg-white overflow-hidden shadow-2xs hover:border-indigo-300 transition-colors">
                                            <button type="button" @click="removeSelectedFile(idx)" title="ลบไฟล์นี้"
                                                    class="absolute top-1.5 right-1.5 z-10 w-6 h-6 rounded-full bg-rose-600/90 hover:bg-rose-700 text-white flex items-center justify-center shadow-xs transition-colors">
                                                <i class="fa-solid fa-xmark text-[10px]"></i>
                                            </button>
                                            <template x-if="item.isImage && item.previewUrl">
                                                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                                                    <img :src="item.previewUrl" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                </div>
                                            </template>
                                            <template x-if="!item.isImage">
                                                <div class="aspect-[4/3] bg-rose-50/80 flex flex-col items-center justify-center text-rose-600 gap-1">
                                                    <i class="fa-solid fa-file-pdf text-2xl"></i>
                                                    <span class="text-[10px] font-bold uppercase tracking-wide">PDF</span>
                                                </div>
                                            </template>
                                            <div class="px-2.5 py-2 border-t border-slate-100 bg-white">
                                                <div class="text-[11px] font-semibold text-slate-800 truncate" :title="item.name" x-text="item.name"></div>
                                                <div class="text-[10px] text-slate-400 tabular-nums" x-text="item.sizeLabel"></div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3: Step 1 e-Signature -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">3</span>
                                <h2 class="text-sm font-semibold text-slate-900">ลงลายเซ็นดิจิทัลผู้ร้องขอ (ขั้นที่ 1/3)</h2>
                            </div>
                            <button type="button" @click="clearSignature()" class="text-xs text-slate-500 hover:text-rose-600 transition-colors">
                                <i class="fa-solid fa-eraser mr-1"></i>ล้างลายเซ็น
                            </button>
                        </div>
                        <div class="p-5 sm:p-6 space-y-4">
                            <div class="rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/50 overflow-hidden">
                                <canvas id="mediaSigCanvas" class="sig-canvas w-full h-36 block"></canvas>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="text-[11px] text-slate-500">
                                    ลงนามโดย: <strong class="text-slate-800" x-text="authUser?.full_name || 'กรุณาเข้าสู่ระบบ'"></strong>
                                </div>
                                <button type="button" @click="submitMediaRequest()" :disabled="isSubmitting || !authUser"
                                        class="px-6 py-3 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] disabled:bg-slate-300 disabled:text-slate-500 disabled:cursor-not-allowed disabled:shadow-none text-white text-xs sm:text-sm font-bold shadow-md transition-colors flex items-center justify-center gap-2">
                                    <i class="fa-solid" :class="isSubmitting ? 'fa-spinner fa-spin' : (authUser ? 'fa-paper-plane' : 'fa-lock')"></i>
                                    <span x-text="isSubmitting ? 'กำลังบันทึกคำขอ...' : (authUser ? 'ยืนยันและส่งคำขอจัดทำสื่อ' : 'กรุณาเข้าสู่ระบบก่อนส่งคำขอ')"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT 4 COLS: Live Summary & 3-Step Flow -->
                <aside class="lg:col-span-4 lg:sticky lg:top-20 space-y-5">
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h3 class="text-sm font-bold text-slate-900">สรุปคำขอจัดทำสื่อ</h3>
                            <span class="text-[10.5px] text-slate-400">อัปเดตอัตโนมัติ</span>
                        </div>
                        <dl class="space-y-2.5 text-xs">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">ประเภทสื่อ</dt>
                                <dd class="font-semibold text-slate-900 text-right" x-text="slaRules[form.mediaType]?.label || form.mediaType"></dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">รูปแบบ</dt>
                                <dd class="font-medium text-slate-800 text-right" x-text="form.mediaSubtype || '—'"></dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">SLA มาตรฐาน</dt>
                                <dd class="font-bold text-[#0B3D8D] tabular-nums" x-text="currentSlaDays + ' วันทำการ'"></dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">กำหนดส่ง</dt>
                                <dd class="font-semibold text-slate-900 tabular-nums" x-text="form.deadlineDate ? formatThaiDate(form.deadlineDate) : '—'"></dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">ช่องทาง</dt>
                                <dd class="font-medium text-slate-700 text-right" x-text="form.channels.length ? form.channels.join(', ') : 'ยังไม่ระบุ'"></dd>
                            </div>
                        </dl>

                        <div class="pt-3 border-t border-slate-100 space-y-1.5 text-[11px]">
                            <div class="flex items-center gap-2" :class="authUser ? 'text-emerald-700' : 'text-slate-400'">
                                <i class="fa-solid fa-circle-check text-[10px]"></i>
                                <span>เข้าสู่ระบบบัญชีพนักงานแล้ว</span>
                            </div>
                            <div class="flex items-center gap-2" :class="form.title.trim() ? 'text-emerald-700' : 'text-slate-400'">
                                <i class="fa-solid fa-circle-check text-[10px]"></i>
                                <span>ระบุชื่องานและรายละเอียดบรีฟ</span>
                            </div>
                            <div class="flex items-center gap-2" :class="hasSigned ? 'text-emerald-700' : 'text-slate-400'">
                                <i class="fa-solid fa-circle-check text-[10px]"></i>
                                <span>ลงลายเซ็นผู้ร้องขอ</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3-Step Approval Flow Card -->
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3.5">
                        <h3 class="text-sm font-bold text-slate-900">ขั้นตอนการอนุมัติ 3 ระดับ</h3>
                        <ol class="space-y-3 text-xs">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-[#0B3D8D] text-white text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <div>
                                    <div class="font-semibold text-slate-900">ผู้ร้องขอส่งบรีฟ &amp; ลงนาม</div>
                                    <div class="text-[11px] text-slate-500">กรอกบรีฟ แนบไฟล์อ้างอิง และเซ็นส่งคำขอ</div>
                                </div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <div>
                                    <div class="font-semibold text-slate-900">ผู้จัดการฝ่ายของผู้ร้องขอ</div>
                                    <div class="text-[11px] text-slate-500">พิจารณาอนุมัติความจำเป็นพร้อมหมายเหตุ</div>
                                </div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <div>
                                    <div class="font-semibold text-slate-900">ผู้จัดการฝ่าย CC อนุมัติ</div>
                                    <div class="text-[11px] text-slate-500">ตรวจสอบความครบถ้วนและมอบหมายผลิตสื่อ</div>
                                </div>
                            </li>
                        </ol>
                    </div>
                </aside>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 3: คำขอและสถานะ (TRACK & TRACE TABLE — Matches eStock Style)     -->
        <!-- ===================================================================== -->
        <div x-show="!isLoading && currentMode === 'requests'" x-cloak class="space-y-5">

            <!-- Header -->
            <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900">คำขอจัดทำสื่อและสถานะงาน</h1>
                        <p class="text-xs text-slate-500 mt-0.5">ติดตามสถานะการตรวจบรีฟ ลำดับอนุมัติ 3 ขั้น และกำหนดส่ง SLA</p>
                    </div>
                </div>
                <button type="button" @click="switchMode('form')"
                        class="px-4 py-2.5 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold transition-colors inline-flex items-center gap-2 self-start sm:self-auto">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>สร้างคำขอจัดทำสื่อใหม่</span>
                </button>
            </div>

            <!-- Login Required Gate (When not authenticated) -->
            <div x-show="!authUser" x-cloak class="bg-white rounded-2xl border border-slate-200/90 p-8 sm:p-12 text-center space-y-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-[#0B3D8D] flex items-center justify-center text-xl mx-auto">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div class="space-y-1">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">กรุณาเข้าสู่ระบบเพื่อดูคำขอจัดทำสื่อของคุณ</h2>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                        รายการคำขอจัดทำสื่อจะแสดงเฉพาะข้อมูลที่ผูกกับบัญชีพนักงานผู้กรอกแบบฟอร์ม เพื่อความปลอดภัยของข้อมูล
                    </p>
                </div>
                <div class="pt-1">
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs sm:text-sm font-bold shadow-sm transition-colors">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                        <span>เข้าสู่ระบบด้วยบัญชีพนักงาน</span>
                    </a>
                </div>
            </div>

            <!-- Authenticated User's Own Media Requests & Pending Approvals -->
            <div x-show="authUser" x-cloak class="space-y-5">

            <!-- Sub-Tab Switcher (Shown when user can approve Step 2 or Step 3) -->
            <div x-show="rbac.canApproveStep2 || rbac.canApproveStep3 || pendingApprovals.length > 0" x-cloak
                 class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="requestSubTab = 'mine'"
                        :class="requestSubTab === 'mine' ? 'bg-[#0B3D8D] text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                        class="px-4 py-2 rounded-lg text-xs transition-all inline-flex items-center gap-2">
                    <i class="fa-solid fa-folder-open text-[11px]"></i>
                    <span>คำขอจัดทำสื่อของคุณ</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold tabular-nums"
                          :class="requestSubTab === 'mine' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                          x-text="myMediaRequests.length"></span>
                </button>
                <button type="button" @click="requestSubTab = 'approvals'"
                        :class="requestSubTab === 'approvals' ? 'bg-[#0B3D8D] text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-slate-100 font-semibold'"
                        class="px-4 py-2 rounded-lg text-xs transition-all inline-flex items-center gap-2">
                    <i class="fa-solid fa-signature text-[11px]" :class="requestSubTab === 'approvals' ? 'text-[#FFB800]' : 'text-[#0B3D8D]'"></i>
                    <span>รอฉันอนุมัติ</span>
                    <span x-show="pendingApprovals.length > 0" x-cloak
                          class="px-1.5 py-0.2 rounded-full text-[10px] font-bold tabular-nums bg-rose-500 text-white"
                          x-text="pendingApprovals.length"></span>
                </button>
            </div>

            <!-- SUB-TAB 1: MY MEDIA REQUESTS -->
            <div x-show="requestSubTab === 'mine'" class="space-y-5">
            <!-- 3 KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="bg-white rounded-xl border border-indigo-200 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center"><i class="fa-solid fa-folder-open text-sm"></i></div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">คำขอของคุณทั้งหมด</div>
                            <div class="text-[11px] text-slate-500" x-text="authUser?.full_name || 'ผู้กรอกแบบฟอร์ม'"></div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-[#0B3D8D] tabular-nums" x-text="myMediaRequests.length"></div>
                </div>
                <div class="bg-white rounded-xl border border-amber-200 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center"><i class="fa-solid fa-clock text-sm"></i></div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">กำลังดำเนินการ / รอข้อมูล</div>
                            <div class="text-[11px] text-slate-500">งานที่ยังไม่ปิดจ๊อบ</div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-amber-600 tabular-nums" x-text="activeRequestsCount"></div>
                </div>
                <div class="bg-white rounded-xl border border-emerald-200 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center"><i class="fa-solid fa-circle-check text-sm"></i></div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">เสร็จสิ้นแล้ว</div>
                            <div class="text-[11px] text-slate-500">ผู้ร้องขอยืนยันรับงาน</div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-emerald-600 tabular-nums" x-text="myMediaRequests.filter(r => r.status === 'เสร็จสิ้น').length"></div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs font-bold text-slate-800">
                        รายการคำขอจัดทำสื่อ <span class="font-normal text-slate-400" x-text="'(' + filteredRequests.length + ' รายการ)'"></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select x-model="reqTypeFilter" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                            <option value="all">ทุกประเภทสื่อ</option>
                            <option value="graphic">งานกราฟิก</option>
                            <option value="video">งานวิดีโอ</option>
                            <option value="photo">งานถ่ายภาพ</option>
                        </select>
                        <select x-model="reqStatusFilter" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                            <option value="all">ทุกสถานะ</option>
                            <option value="รอยืนยันข้อมูล">รอยืนยันข้อมูล</option>
                            <option value="ข้อมูลไม่ครบ">ข้อมูลไม่ครบ</option>
                            <option value="ข้อมูลครบ พร้อมดำเนินงาน">ข้อมูลครบ พร้อมดำเนินงาน</option>
                            <option value="กำลังดำเนินงาน">กำลังดำเนินงาน</option>
                            <option value="เสร็จสิ้น">เสร็จสิ้น</option>
                            <option value="ยกเลิก">ยกเลิก</option>
                        </select>
                        <input type="text" x-model="reqSearch" placeholder="ค้นหาเลขที่ / ชื่องาน / ผู้ขอ..."
                               class="h-9 px-3 rounded-lg border border-slate-200 text-xs w-48 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="py-3 px-4">เลขที่ / กำหนดส่ง</th>
                                <th class="py-3 px-4">ชื่องาน &amp; ประเภทสื่อ</th>
                                <th class="py-3 px-4">ผู้ขอ / ฝ่าย</th>
                                <th class="py-3 px-4">สถานะ / ขั้นตอน</th>
                                <th class="py-3 px-4 text-right">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-if="filteredRequests.length === 0">
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400">ไม่พบรายการคำขอจัดทำสื่อ</td>
                                </tr>
                            </template>
                            <template x-for="r in paginatedRequests" :key="r.id">
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-bold text-[#0B3D8D] font-mono" x-text="r.code"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 tabular-nums" x-text="'ส่ง: ' + formatThaiDate(r.deadlineDate)"></div>
                                    </td>
                                    <td class="py-3.5 px-4 max-w-xs">
                                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                                                  :class="r.mediaType === 'graphic' ? 'bg-indigo-50 text-[#0B3D8D]' : (r.mediaType === 'video' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700')"
                                                  x-text="r.mediaSubtype"></span>
                                            <span x-show="r.isRetroactive" class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-[10px] font-bold">ย้อนหลัง</span>
                                            <span x-show="r.duplicatedFromCode" class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px]" x-text="'จาก ' + r.duplicatedFromCode"></span>
                                        </div>
                                        <div class="font-semibold text-slate-900 leading-snug" x-text="r.title"></div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-800" x-text="r.departmentName"></div>
                                        <div class="text-[11px] text-slate-500" x-text="r.requesterName + (r.requesterNickname ? ' (' + r.requesterNickname + ')' : '')"></div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                              :class="r.status === 'เสร็จสิ้น' ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : (r.status === 'กำลังดำเนินงาน' || r.status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-indigo-100 text-[#072457] border-indigo-300' : (r.status === 'ยกเลิก' ? 'bg-rose-100 text-rose-900 border-rose-300' : 'bg-amber-100 text-amber-900 border-amber-300'))">
                                            <span class="w-2 h-2 rounded-full"
                                                  :class="r.status === 'เสร็จสิ้น' ? 'bg-emerald-600' : (r.status === 'กำลังดำเนินงาน' || r.status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-[#0B3D8D]' : (r.status === 'ยกเลิก' ? 'bg-rose-600' : 'bg-amber-500'))"></span>
                                            <span x-text="r.completenessStatus === 'need_info' && r.infoRequestCount > 0 ? (r.status + ' (ขอข้อมูล ' + r.infoRequestCount + ' ครั้ง)') : r.status"></span>
                                        </span>
                                        <div class="flex items-center gap-1.5 mt-2">
                                            <template x-for="st in [1,2,3]" :key="st">
                                                <span class="h-1.5 w-6 rounded-full" :class="st <= r.approvalStep ? 'bg-[#0B3D8D]' : 'bg-slate-200'"></span>
                                            </template>
                                            <span class="text-[11px] text-slate-400 ml-1 tabular-nums font-medium" x-text="r.approvalStep + '/3'"></span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a :href="'/media/requests/' + r.id + '/form'"
                                               class="px-3 py-1.5 rounded-lg border border-slate-200 hover:border-indigo-400 bg-white hover:bg-indigo-50 text-slate-700 hover:text-[#0B3D8D] text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-file-lines text-[11px]"></i>
                                                <span>ดูแบบฟอร์ม</span>
                                            </a>
                                            <button type="button" @click="openDetailModal(r)"
                                                    class="px-3 py-1.5 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-comments text-[11px]"></i>
                                                <span>คอมเมนต์ / รับงาน</span>
                                                <span x-show="unreadCommentCount(r) > 0" x-cloak class="px-1.5 py-0.2 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold tabular-nums" x-text="unreadCommentCount(r)"></span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (10 items/page) -->
                <div x-show="filteredRequests.length > 0" class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div class="text-slate-500 tabular-nums">
                        แสดง <strong class="text-slate-800" x-text="((reqPage - 1) * reqPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(reqPage * reqPerPage, filteredRequests.length)"></strong>
                        จากทั้งหมด <strong class="text-slate-800" x-text="filteredRequests.length"></strong> รายการ (หน้า <span x-text="reqPage"></span> / <span x-text="reqTotalPages"></span>)
                    </div>
                    <div x-show="reqTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                        <button type="button" @click="if (reqPage > 1) reqPage--" :disabled="reqPage <= 1"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ← ก่อนหน้า
                        </button>
                        <template x-for="p in reqTotalPages" :key="'mrpage-' + p">
                            <button type="button" @click="reqPage = p"
                                    :class="reqPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                    class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                    x-text="p"></button>
                        </template>
                        <button type="button" @click="if (reqPage < reqTotalPages) reqPage++" :disabled="reqPage >= reqTotalPages"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ถัดไป →
                        </button>
                    </div>
                </div>
            </div>
            </div>

            <!-- SUB-TAB 2: PENDING APPROVALS (STEP 2 DEPT HEAD & STEP 3 MANAGER CC) -->
            <div x-show="requestSubTab === 'approvals'" x-cloak class="space-y-4">
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-sm shrink-0">
                            <i class="fa-solid fa-signature"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">รายการคำขอจัดทำสื่อที่รอคุณอนุมัติ</div>
                            <div class="text-[11px] text-slate-500">ลำดับอนุมัติ 3 ขั้นตอน: ผู้ร้องขอ (ขั้น 1) → ผู้จัดการฝ่าย (ขั้น 2) → ผู้จัดการฝ่าย CC (ขั้น 3)</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <span class="px-3 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-[#0B3D8D] text-xs font-bold"
                              x-text="rbac.roleName || 'ผู้อนุมัติ'"></span>
                        <span class="px-3 py-1 rounded-lg bg-amber-100 border border-amber-300 text-amber-900 text-xs font-bold tabular-nums"
                              x-text="'รออนุมัติ ' + pendingApprovals.length + ' รายการ'"></span>
                    </div>
                </div>

                <!-- Empty State -->
                <div x-show="pendingApprovals.length === 0" class="bg-white rounded-2xl border border-slate-200/90 p-10 text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mx-auto">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="text-sm font-bold text-slate-900">ไม่มีคำขอจัดทำสื่อที่รอคุณลงนามอนุมัติในขณะนี้</div>
                    <p class="text-xs text-slate-500">เมื่อมีคำขอใหม่ที่ถึงลำดับการอนุมัติของคุณ รายการจะแสดงที่นี่ทันที</p>
                </div>

                <!-- Pending Approval Cards -->
                <div x-show="pendingApprovals.length > 0" class="space-y-3.5">
                    <template x-for="r in pendingApprovals" :key="'appr-' + r.id">
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:border-indigo-300 transition-colors">
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-[#0B3D8D] bg-slate-100 border border-slate-200 px-2.5 py-0.5 rounded-md" x-text="r.code"></span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold border"
                                          :class="(r.approvalStep || 1) === 1 ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-indigo-100 text-[#072457] border-indigo-300'"
                                          x-text="(r.approvalStep || 1) === 1 ? 'รอผู้จัดการฝ่ายอนุมัติ (ขั้นที่ 2/3)' : 'รอผู้จัดการฝ่าย CC อนุมัติ (ขั้นที่ 3/3)'"></span>
                                    <span x-show="r.isRetroactive" class="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-bold">คำขอย้อนหลัง</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10.5px] font-semibold" x-text="r.mediaSubtype"></span>
                                </div>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug" x-text="r.title"></h3>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                    <span><i class="fa-regular fa-user mr-1 text-slate-400"></i><strong class="text-slate-700" x-text="r.requesterName"></strong> (<span x-text="r.departmentName"></span>)</span>
                                    <span><i class="fa-regular fa-calendar-check mr-1 text-[#0B3D8D]"></i>กำหนดส่ง SLA: <strong class="text-[#0B3D8D]" x-text="formatThaiDate(r.deadlineDate)"></strong></span>
                                    <span x-show="r.headSignedAt"><i class="fa-solid fa-check text-emerald-600 mr-1"></i>ขั้นที่ 2 ลงนามแล้วโดย <span x-text="r.headSignerName"></span></span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 self-start lg:self-center">
                                <a :href="'/media/requests/' + r.id + '/form'" target="_blank"
                                   class="px-3.5 py-2 rounded-xl border border-slate-200 hover:border-indigo-400 bg-white hover:bg-indigo-50 text-slate-700 hover:text-[#0B3D8D] text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-file-lines text-[11px]"></i>
                                    <span>ดูแบบฟอร์ม</span>
                                </a>
                                <button type="button" @click="openApproveModal(r)"
                                        class="px-4 py-2 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-signature text-[11px] text-[#FFB800]"></i>
                                    <span x-text="(r.approvalStep || 1) === 1 ? 'ลงนามอนุมัติขั้นที่ 2' : 'ลงนามอนุมัติขั้นที่ 3'"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            </div>
        </div>

        <!-- APPROVAL & e-SIGNATURE MODAL (Step 2 / Step 3) -->
        <div x-show="approveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/55 backdrop-blur-xs" @click.self="approveModal = null">
            <div x-show="approveModal" class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-xl w-full max-h-[90vh] overflow-y-auto no-scrollbar">
                <div class="px-6 py-4 bg-gradient-to-r from-[#0B3D8D] to-[#072457] text-white flex items-center justify-between sticky top-0 z-10">
                    <div class="min-w-0">
                        <div class="text-[11px] text-amber-300 font-mono font-bold"
                             x-text="(approveModal?.code || '') + ' • ' + ((approveModal?.approvalStep || 1) === 1 ? 'อนุมัติขั้นที่ 2/3 (ผู้จัดการฝ่าย)' : 'อนุมัติขั้นที่ 3/3 (ผู้จัดการฝ่าย CC)')"></div>
                        <div class="text-sm sm:text-base font-bold leading-snug truncate" x-text="approveModal?.title"></div>
                    </div>
                    <button type="button" @click="approveModal = null" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs">
                    <!-- Brief Summary -->
                    <div class="grid grid-cols-2 gap-3 bg-slate-50 rounded-xl p-3.5 border border-slate-200/80">
                        <div>
                            <div class="text-slate-400">ผู้ร้องขอ / ฝ่าย</div>
                            <div class="font-bold text-slate-900 mt-0.5" x-text="approveModal?.requesterName"></div>
                            <div class="text-[11px] text-slate-500" x-text="approveModal?.departmentName"></div>
                        </div>
                        <div>
                            <div class="text-slate-400">ประเภทสื่อ / กำหนดส่ง</div>
                            <div class="font-bold text-slate-900 mt-0.5" x-text="approveModal?.mediaSubtype"></div>
                            <div class="text-[11px] text-[#0B3D8D] font-semibold" x-text="'SLA: ' + formatThaiDate(approveModal?.deadlineDate)"></div>
                        </div>
                    </div>

                    <!-- Retroactive Alert -->
                    <div x-show="approveModal?.isRetroactive" class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 space-y-0.5">
                        <div class="font-bold"><i class="fa-solid fa-triangle-exclamation mr-1"></i>คำขอจัดทำสื่อย้อนหลัง (Retroactive)</div>
                        <div x-text="'วันที่ใช้งานจริง: ' + formatThaiDate(approveModal?.actualUsedDate) + ' • เหตุผล: ' + (approveModal?.retroactiveReason || '—')"></div>
                    </div>

                    <!-- Detail Preview -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-1">
                        <div class="font-semibold text-slate-500">รายละเอียดบรีฟ:</div>
                        <div class="text-slate-800 whitespace-pre-line" x-text="approveModal?.detail || approveModal?.purpose || '—'"></div>
                    </div>

                    <!-- Decision Toggle -->
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" @click="approveDecision = 'approve'; $nextTick(() => initApproveSigPad())"
                                :class="approveDecision === 'approve' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-400'"
                                class="py-2.5 px-3 rounded-xl border font-bold transition-colors flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>อนุมัติคำขอ</span>
                        </button>
                        <button type="button" @click="approveDecision = 'reject'"
                                :class="approveDecision === 'reject' ? 'bg-rose-600 text-white border-rose-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:border-rose-400'"
                                class="py-2.5 px-3 rounded-xl border font-bold transition-colors flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-circle-xmark"></i>
                            <span>ไม่อนุมัติ / ยกเลิก</span>
                        </button>
                    </div>

                    <!-- Note -->
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1"
                               x-text="approveDecision === 'reject' ? 'เหตุผลการไม่อนุมัติ *' : 'หมายเหตุผู้อนุมัติ (ถ้ามี)'"></label>
                        <textarea rows="2" x-model="approveNote"
                                  :placeholder="approveDecision === 'reject' ? 'ระบุเหตุผลที่ไม่อนุมัติคำขอนี้...' : 'บันทึกข้อเสนอแนะหรือหมายเหตุเพิ่มเติม...'"
                                  class="w-full p-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0B3D8D]"></textarea>
                    </div>

                    <!-- e-Signature Canvas (Required when approving) -->
                    <div x-show="approveDecision === 'approve'" class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="font-bold text-[#0B3D8D]">ลงลายเซ็นดิจิทัลผู้อนุมัติ *</label>
                            <button type="button" @click="clearApproveSigPad()" class="text-[11px] text-rose-600 hover:underline">ล้างลายเซ็น</button>
                        </div>
                        <div class="rounded-xl border-2 border-dashed border-indigo-300 bg-slate-50/60 overflow-hidden">
                            <canvas id="mediaApproveSigCanvas" class="sig-canvas w-full h-32 block"></canvas>
                        </div>
                        <div class="text-[11px] text-slate-500">ลงนามโดย: <strong class="text-slate-800" x-text="authUser?.full_name"></strong></div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" @click="approveModal = null" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold">ยกเลิก</button>
                        <button type="button" @click="submitApprovalDecision()" :disabled="isSubmittingApproval"
                                :class="approveDecision === 'reject' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-[#0B3D8D] hover:bg-[#072457]'"
                                class="px-5 py-2 rounded-xl disabled:bg-slate-300 text-white font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                            <i class="fa-solid" :class="isSubmittingApproval ? 'fa-spinner fa-spin' : (approveDecision === 'reject' ? 'fa-ban' : 'fa-signature')"></i>
                            <span x-text="isSubmittingApproval ? 'กำลังบันทึก...' : (approveDecision === 'reject' ? 'ยืนยันไม่อนุมัติ' : 'ยืนยันลงนามอนุมัติ')"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- DETAIL MODAL -->
        <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" @click.self="detailModal = null">
            <div x-show="detailModal" class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-2xl w-full max-h-[88vh] overflow-y-auto no-scrollbar">
                <div class="px-6 py-4 bg-gradient-to-r from-[#0B3D8D] to-[#072457] text-white flex items-center justify-between sticky top-0">
                    <div>
                        <div class="text-[11px] text-amber-300 font-mono font-bold" x-text="detailModal?.code"></div>
                        <div class="text-sm sm:text-base font-bold leading-snug" x-text="detailModal?.title"></div>
                    </div>
                    <button type="button" @click="detailModal = null" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 bg-slate-50 rounded-xl p-3.5 border border-slate-200/80">
                        <div>
                            <div class="text-slate-400">ประเภทสื่อ</div>
                            <div class="font-semibold text-slate-900 mt-0.5" x-text="detailModal?.mediaSubtype"></div>
                        </div>
                        <div>
                            <div class="text-slate-400">กำหนดส่ง (SLA)</div>
                            <div class="font-semibold text-[#0B3D8D] mt-0.5 tabular-nums" x-text="detailModal ? formatThaiDate(detailModal.deadlineDate) : ''"></div>
                        </div>
                        <div>
                            <div class="text-slate-400">สถานะงาน</div>
                            <div class="font-semibold text-slate-900 mt-0.5" x-text="detailModal?.status"></div>
                        </div>
                        <div>
                            <div class="text-slate-400">ผู้ขอจัดทำสื่อ</div>
                            <div class="font-semibold text-slate-900 mt-0.5" x-text="detailModal?.requesterName"></div>
                        </div>
                        <div>
                            <div class="text-slate-400">ฝ่าย / แผนก</div>
                            <div class="font-semibold text-slate-900 mt-0.5" x-text="detailModal?.departmentName"></div>
                        </div>
                        <div>
                            <div class="text-slate-400">ขนาดชิ้นงาน</div>
                            <div class="font-semibold text-slate-900 mt-0.5" x-text="detailModal?.dimensions || '—'"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="font-bold text-slate-900">บรีฟเนื้อหา</div>
                        <div class="p-3.5 rounded-xl border border-slate-200 space-y-1.5">
                            <div><span class="text-slate-500">Headline:</span> <strong class="text-slate-900" x-text="detailModal?.headline || '—'"></strong></div>
                            <div><span class="text-slate-500">Sub-headline:</span> <span class="text-slate-800" x-text="detailModal?.subHeadline || '—'"></span></div>
                            <div><span class="text-slate-500">รายละเอียด:</span> <span class="text-slate-700" x-text="detailModal?.detail || '—'"></span></div>
                            <div><span class="text-slate-500">หมายเหตุ:</span> <span class="text-slate-700" x-text="detailModal?.note || '—'"></span></div>
                        </div>
                    </div>

                    <div x-show="detailModal?.referenceFiles?.length" class="space-y-2">
                        <div class="font-bold text-slate-900">ไฟล์อ้างอิงที่แนบ</div>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="f in (detailModal?.referenceFiles || [])" :key="f.url">
                                <a :href="f.url" target="_blank" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-[#0B3D8D] border border-indigo-200 hover:bg-indigo-100 inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-paperclip text-[10px]"></i>
                                    <span x-text="f.name"></span>
                                </a>
                            </template>
                        </div>
                    </div>

                    <!-- Two-way Comments & Feedback (Memo Item 8) -->
                    <div class="space-y-2.5 pt-2 border-t border-slate-100">
                        <div class="font-bold text-slate-900 flex items-center justify-between">
                            <span>คอมเมนต์ / โต้ตอบกับฝ่ายผลิต CC</span>
                            <span class="text-[11px] font-normal text-slate-400" x-text="'(' + ((detailModal?.comments || []).length) + ' ข้อความ)'"></span>
                        </div>
                        <div class="space-y-2">
                            <template x-if="(detailModal?.comments || []).length === 0">
                                <div class="py-4 text-center text-slate-400 bg-slate-50 rounded-xl border border-slate-100">ยังไม่มีข้อความโต้ตอบ</div>
                            </template>
                            <template x-for="c in (detailModal?.comments || [])" :key="c.id">
                                <div class="p-3 rounded-xl border"
                                     :class="c.commentType === 'request_info' ? 'bg-amber-50/70 border-amber-200' : 'bg-slate-50 border-slate-200/80'">
                                    <div class="flex items-center justify-between text-[10.5px]">
                                        <span class="font-bold text-slate-900" x-text="c.authorName + (c.authorRole ? ' • ' + c.authorRole : '')"></span>
                                        <span class="text-slate-400 tabular-nums" x-text="c.createdAt"></span>
                                    </div>
                                    <div class="text-slate-700 mt-1 leading-relaxed" x-text="c.message"></div>
                                    <div x-show="(c.attachments || []).length > 0" class="mt-2 flex flex-wrap gap-2">
                                        <template x-for="att in (c.attachments || [])" :key="att.url">
                                            <a :href="att.url" target="_blank" class="group inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:border-indigo-400 p-1.5 transition-colors">
                                                <template x-if="att.isImage">
                                                    <img :src="att.url" :alt="att.name" class="w-12 h-12 rounded object-cover border border-slate-100">
                                                </template>
                                                <template x-if="!att.isImage">
                                                    <span class="w-7 h-7 rounded bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                                        <i class="fa-solid fa-file-pdf text-xs"></i>
                                                    </span>
                                                </template>
                                                <span class="text-[11px] font-semibold text-[#0B3D8D] max-w-[140px] truncate pr-1" x-text="att.name"></span>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <template x-if="authUser && detailModal && !['เสร็จสิ้น','ยกเลิก'].includes(detailModal.status)">
                            <div class="space-y-2 pt-1">
                                <div class="flex items-center gap-2">
                                    <label title="แนบไฟล์รูปภาพ หรือ PDF"
                                           class="h-9 px-3 rounded-lg border border-slate-300 hover:border-indigo-400 bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-[#0B3D8D] flex items-center gap-1.5 cursor-pointer transition-colors shrink-0">
                                        <i class="fa-solid fa-paperclip text-xs"></i>
                                        <span class="hidden sm:inline text-[11px] font-semibold">รูป/PDF</span>
                                        <input type="file" multiple accept=".png,.jpg,.jpeg,.webp,.pdf" @change="handleCommentFiles($event)" class="hidden">
                                    </label>
                                    <input type="text" x-model="commentInput" @keydown.enter.prevent="sendRequesterComment()"
                                           placeholder="พิมพ์ข้อมูลเพิ่มเติมหรือตอบกลับฝ่ายผลิต CC..."
                                           class="flex-1 h-9 px-3 rounded-lg border border-slate-300 text-xs focus:outline-none focus:border-indigo-500">
                                    <button type="button" @click="sendRequesterComment()" :disabled="isSendingComment || (!commentInput.trim() && commentFiles.length === 0)"
                                            class="h-9 px-4 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] disabled:bg-slate-300 text-white text-xs font-semibold transition-colors shrink-0">
                                        ส่งข้อความ
                                    </button>
                                </div>
                                <div x-show="commentFiles.length > 0" x-cloak class="flex flex-wrap gap-1.5">
                                    <template x-for="(cf, idx) in commentFiles" :key="'cf-' + idx">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-[11px] text-[#0B3D8D] font-medium">
                                            <i class="fa-solid" :class="cf.name.toLowerCase().endsWith('.pdf') ? 'fa-file-pdf text-rose-500' : 'fa-image text-indigo-500'"></i>
                                            <span class="max-w-[160px] truncate" x-text="cf.name"></span>
                                            <button type="button" @click="commentFiles.splice(idx, 1)" class="text-rose-500 hover:text-rose-700">
                                                <i class="fa-solid fa-xmark text-[10px]"></i>
                                            </button>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Requester Delivery Confirmation + 1-5 Star Satisfaction Rating (KPI >= 4.5) -->
                    <template x-if="authUser && detailModal && !['เสร็จสิ้น','ยกเลิก'].includes(detailModal.status)">
                        <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-bold text-emerald-900">ประเมินความพึงพอใจก่อนยืนยันรับงาน (1–5 ดาว)</div>
                                <div class="flex items-center gap-1">
                                    <template x-for="star in [1,2,3,4,5]" :key="'st-' + star">
                                        <button type="button" @click="confirmRating = star"
                                                class="text-lg transition-transform hover:scale-110"
                                                :class="star <= confirmRating ? 'text-amber-400' : 'text-slate-300'">
                                            <i class="fa-solid fa-star"></i>
                                        </button>
                                    </template>
                                    <span class="ml-1.5 text-xs font-bold text-emerald-800 tabular-nums" x-text="confirmRating + ' / 5'"></span>
                                </div>
                            </div>
                            <input type="text" x-model="confirmFeedback" placeholder="ข้อเสนอแนะเพิ่มเติมถึงทีมสื่อสารองค์กร (ถ้ามี)..."
                                   class="w-full h-9 px-3 rounded-lg border border-emerald-200 bg-white text-xs focus:outline-none focus:border-emerald-500">
                        </div>
                    </template>

                    <template x-if="detailModal?.satisfactionRating">
                        <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 flex items-center justify-between text-xs">
                            <span class="font-semibold text-amber-900">คะแนนความพึงพอใจที่ผู้ขอประเมินไว้</span>
                            <span class="font-bold text-amber-600 tabular-nums">
                                <i class="fa-solid fa-star mr-1"></i><span x-text="detailModal.satisfactionRating + ' / 5 ดาว'"></span>
                            </span>
                        </div>
                    </template>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100">
                        <div>
                            <template x-if="authUser && detailModal && !['เสร็จสิ้น','ยกเลิก'].includes(detailModal.status)">
                                <button type="button" @click="confirmRequesterDelivery()"
                                        class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>ยืนยันรับงาน (เสร็จสิ้น)</span>
                                </button>
                            </template>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" x-show="isMyRequest(detailModal)" x-cloak
                                    @click="duplicateFromRequest(detailModal.id); detailModal = null; switchMode('form')"
                                    class="px-3.5 py-2 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-[#0B3D8D] font-semibold transition-colors">
                                <i class="fa-regular fa-clone mr-1"></i>Duplicate
                            </button>
                            <button type="button" @click="detailModal = null"
                                    class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold">ปิด</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer', ['waveColor' => 'text-[#F8F9FC]'])

    <script>
        function mediaApp() {
            return {
                isLoading: true,
                isSubmitting: false,
                currentMode: 'catalog',
                requestSubTab: 'mine',
                authUser: null,
                rbac: { isAuthenticated: false, roleSlug: 'guest', roleName: 'ผู้เยี่ยมชม', permissions: [] },
                requests: [],
                notifications: [],
                slaRules: {
                    graphic: { label: 'งานกราฟิก (Graphic Design)', days: 7, revision_days: 3 },
                    video:   { label: 'งานวิดีโอ (Video Production)', days: 14, revision_days: 5 },
                    photo:   { label: 'งานถ่ายภาพ (Photography)', days: 5, revision_days: 0 },
                },
                serverDate: new Date().toISOString().slice(0, 10),

                showMobileNav: false,
                showNotifDropdown: false,
                notifTab: 'all',
                readNotifIds: (() => { try { return JSON.parse(localStorage.getItem('kumwell_estock_read_notifs') || '[]'); } catch (e) { return []; } })(),
                showUserDropdown: false,
                detailModal: null,
                approveModal: null,
                approveDecision: 'approve',
                approveNote: '',
                approveSigCtx: null,
                approveHasSigned: false,
                isSubmittingApproval: false,
                commentInput: '',
                commentFiles: [],
                confirmRating: 5,
                confirmFeedback: '',
                isSendingComment: false,
                toast: { show: false, type: 'success', message: '' },

                // Catalog filters & services
                catalogSearch: '',
                catalogTypeFilter: 'all',
                catalogViewMode: 'card',
                services: [
                    { id: 1, type: 'graphic', categoryLabel: 'งานกราฟิก', subtype: 'สื่อออนไลน์ (Social / Banner)', icon: 'fa-share-nodes', slaDays: 7, revisionNote: 'แก้ไข +3 วันทำการ', desc: 'ภาพโพสต์ Facebook, LINE OA, Banner เว็บไซต์ และ Infographic ประชาสัมพันธ์' },
                    { id: 2, type: 'graphic', categoryLabel: 'งานกราฟิก', subtype: 'สื่อสิ่งพิมพ์ (Brochure / Roll-up)', icon: 'fa-print', slaDays: 7, revisionNote: 'แก้ไข +3 วันทำการ', desc: 'โบรชัวร์ แคตตาล็อก ป้าย Roll-up แบ็กดรอปออกบูธ และโปสเตอร์องค์กร' },
                    { id: 3, type: 'graphic', categoryLabel: 'งานกราฟิก', subtype: 'สื่อนำเสนอ / ประกาศภายใน', icon: 'fa-display', slaDays: 7, revisionNote: 'แก้ไข +3 วันทำการ', desc: 'Template นำเสนอผู้บริหาร สื่อประกาศภายในองค์กร และป้ายกิจกรรม' },
                    { id: 4, type: 'video', categoryLabel: 'งานวิดีโอ', subtype: 'วิดีโอโปรโมตสินค้า / บริการ', icon: 'fa-film', slaDays: 14, revisionNote: 'แก้ไข +5 วันทำการ', desc: 'วิดีโอแนะนำผลิตภัณฑ์ Motion Graphic และคลิปสั้นสำหรับโซเชียลมีเดีย' },
                    { id: 5, type: 'video', categoryLabel: 'งานวิดีโอ', subtype: 'วิดีโอสัมภาษณ์ / ผู้บริหาร', icon: 'fa-microphone-lines', slaDays: 14, revisionNote: 'แก้ไข +5 วันทำการ', desc: 'ถ่ายทำและตัดต่อบทสัมภาษณ์ผู้บริหาร ทีมวิศวกร หรือรีวิวจากลูกค้า' },
                    { id: 6, type: 'video', categoryLabel: 'งานวิดีโอ', subtype: 'วิดีโอบันทึกงานอีเวนต์ / Highlight', icon: 'fa-video', slaDays: 14, revisionNote: 'แก้ไข +5 วันทำการ', desc: 'เก็บภาพวิดีโอบรรยากาศงานสัมมนา งานออกบูธ และตัดต่อ Highlight สรุปงาน' },
                    { id: 7, type: 'photo', categoryLabel: 'งานถ่ายภาพ', subtype: 'ถ่ายภาพอีเวนต์ / กิจกรรมองค์กร', icon: 'fa-camera', slaDays: 5, revisionNote: 'ส่งภาพไฮไลต์เร็วสุด', desc: 'บันทึกภาพพิธีเปิด งานสัมมนา MOU และกิจกรรมภายใน–ภายนอกองค์กร' },
                    { id: 8, type: 'photo', categoryLabel: 'งานถ่ายภาพ', subtype: 'ถ่ายภาพสินค้า / ผลิตภัณฑ์', icon: 'fa-box-open', slaDays: 5, revisionNote: 'ปรับแต่งสีและรีทัช', desc: 'ถ่ายภาพอุปกรณ์และผลิตภัณฑ์ Kumwell สำหรับแคตตาล็อกและเว็บไซต์' },
                    { id: 9, type: 'photo', categoryLabel: 'งานถ่ายภาพ', subtype: 'ถ่ายภาพบุคคล / ผู้บริหาร', icon: 'fa-user-tie', slaDays: 5, revisionNote: 'ปรับแต่งพร้อมใช้งาน', desc: 'ถ่ายภาพโปรไฟล์ผู้บริหาร พนักงาน และภาพหมู่ทีมงานตามมาตรฐาน CI' },
                ],

                // Request table filters
                reqSearch: '',
                reqTypeFilter: 'all',
                reqStatusFilter: 'all',
                reqPage: 1,
                reqPerPage: 10,

                // Form state
                duplicateSelectId: '',
                availableChannels: ['Facebook', 'LINE OA', 'Website', 'YouTube', 'จอ LED ออกบูธ', 'สื่อสิ่งพิมพ์', 'ข่าว PR ภายใน', 'Annual Report'],
                selectedFiles: [],
                hasSigned: false,
                sigCtx: null,
                sigDrawing: false,
                form: {
                    mediaType: 'graphic',
                    mediaSubtype: 'สื่อออนไลน์ (Social / Banner)',
                    title: '',
                    purpose: '',
                    urgency: 'ปกติ',
                    channels: ['Facebook'],
                    dimensions: '1080 × 1080 px (1:1)',
                    headline: '',
                    subHeadline: '',
                    detail: '',
                    note: '',
                    requesterNickname: '',
                    deadlineDate: '',
                    isRetroactive: false,
                    actualUsedDate: '',
                    retroactiveReason: '',
                    duplicatedFromCode: null,
                },

                async initApp() {
                    const start = Date.now();
                    const params = new URLSearchParams(window.location.search);
                    const v = params.get('view');
                    if (v === 'approvals') {
                        this.currentMode = 'requests';
                        this.requestSubTab = 'approvals';
                    } else if (['catalog', 'form', 'requests'].includes(v)) {
                        this.currentMode = v;
                    }
                    try {
                        const res = await fetch('/media/api/state', { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            this.authUser = data.authUser || null;
                            if (data.rbac) this.rbac = data.rbac;
                            this.requests = data.requests || [];
                            if (Array.isArray(data.services) && data.services.length > 0) {
                                this.services = data.services.filter(s => s.isActive);
                            }
                            this.notifications = data.notifications || [];
                            if (data.slaRules) this.slaRules = data.slaRules;
                            if (data.serverDate) this.serverDate = data.serverDate;
                        }
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.form.deadlineDate = this.calcMinDeadline(this.form.mediaType);
                        const elapsed = Date.now() - start;
                        setTimeout(() => {
                            this.isLoading = false;
                            if (this.currentMode === 'form') {
                                this.$nextTick(() => this.initSignaturePad());
                            }
                        }, Math.max(0, 350 - elapsed));
                    }
                },

                get userInitials() {
                    const name = (this.authUser?.full_name || '').trim();
                    if (!name) return 'CC';
                    const parts = name.split(/\s+/);
                    return parts.length >= 2 ? (parts[0][0] + parts[1][0]) : name.slice(0, 2);
                },

                get activeRequestsCount() {
                    return this.myMediaRequests.filter(r => !['เสร็จสิ้น', 'ยกเลิก'].includes(r.status)).length;
                },

                isNotifRead(id) {
                    return this.readNotifIds.includes(id);
                },

                get unreadNotifCount() {
                    return (this.notifications || []).filter(n => !this.isNotifRead(n.id)).length;
                },

                markAllNotifsRead() {
                    this.readNotifIds = Array.from(new Set([...this.readNotifIds, ...(this.notifications || []).map(n => n.id)]));
                    try { localStorage.setItem('kumwell_estock_read_notifs', JSON.stringify(this.readNotifIds)); } catch (e) {}
                },

                get filteredNotifications() {
                    const list = this.notifications || [];
                    if (this.notifTab === 'all') return list;
                    if (this.notifTab === 'approval') return list.filter(n => n.category === 'approval');
                    if (this.notifTab === 'stock') return list.filter(n => n.category === 'stock' || n.category === 'return');
                    return list;
                },

                openFromNotification(n) {
                    if (n && n.id && !this.isNotifRead(n.id)) {
                        this.readNotifIds.push(n.id);
                        try { localStorage.setItem('kumwell_estock_read_notifs', JSON.stringify(this.readNotifIds)); } catch (e) {}
                    }
                    this.showNotifDropdown = false;
                    if (n && String(n.id || '').startsWith('media-')) {
                        this.reqSubTab = (n.url && n.url.includes('tab=approvals')) ? 'approvals' : 'mine';
                        this.switchMode('requests');
                        return;
                    }
                    if (n && n.url) {
                        window.location.href = n.url;
                    }
                },

                async refreshMediaStateSilent() {
                    try {
                        const res = await fetch('/media/api/state', { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            this.requests = data.requests || this.requests;
                            this.notifications = data.notifications || [];
                        }
                    } catch (e) {}
                },

                get currentSlaDays() {
                    return this.slaRules[this.form.mediaType]?.days || 7;
                },

                get minDeadlineDate() {
                    return this.calcMinDeadline(this.form.mediaType);
                },

                get subtypesForCurrentType() {
                    return this.services.filter(s => s.type === this.form.mediaType).map(s => s.subtype);
                },

                get filteredServices() {
                    const q = this.catalogSearch.trim().toLowerCase();
                    return this.services.filter(s => {
                        if (this.catalogTypeFilter !== 'all' && s.type !== this.catalogTypeFilter) return false;
                        if (q && !(s.subtype.toLowerCase().includes(q) || s.desc.toLowerCase().includes(q) || s.categoryLabel.toLowerCase().includes(q))) return false;
                        return true;
                    });
                },

                get filteredRequests() {
                    const q = this.reqSearch.trim().toLowerCase();
                    return this.myMediaRequests.filter(r => {
                        if (this.reqTypeFilter !== 'all' && r.mediaType !== this.reqTypeFilter) return false;
                        if (this.reqStatusFilter !== 'all' && r.status !== this.reqStatusFilter) return false;
                        if (q && !(r.code.toLowerCase().includes(q) || r.title.toLowerCase().includes(q) || r.requesterName.toLowerCase().includes(q) || r.departmentName.toLowerCase().includes(q))) return false;
                        return true;
                    });
                },

                get reqTotalPages() {
                    return Math.max(1, Math.ceil((this.filteredRequests || []).length / this.reqPerPage));
                },

                get paginatedRequests() {
                    const list = this.filteredRequests || [];
                    if (this.reqPage > this.reqTotalPages) {
                        this.reqPage = this.reqTotalPages;
                    }
                    const start = (this.reqPage - 1) * this.reqPerPage;
                    return list.slice(start, start + this.reqPerPage);
                },

                isMyRequest(r) {
                    if (!this.authUser || !r) return false;
                    if (this.authUser.id && r.requesterId && String(this.authUser.id) === String(r.requesterId)) {
                        return true;
                    }
                    const myName = (this.authUser.full_name || '').trim();
                    const reqName = (r.requesterName || '').trim();
                    return myName !== '' && reqName === myName;
                },

                get myMediaRequests() {
                    if (!this.authUser) return [];
                    return this.requests.filter(r => this.isMyRequest(r));
                },

                canApproveRequest(r) {
                    if (!this.authUser || !r) return false;
                    if (['เสร็จสิ้น', 'ยกเลิก'].includes(r.status)) return false;
                    const step = Number(r.approvalStep || 1);
                    if (step >= 3) return false;
                    const slug = this.rbac?.roleSlug || 'staff';
                    const isSuper = ['super_admin', 'system_admin'].includes(slug);
                    if (isSuper) return true;
                    const myName = (this.authUser.full_name || '').trim();
                    const myDept = (this.authUser.dept_name || '').trim();
                    if (step === 1) {
                        const isNamedHead = myName !== '' && (r.headApproverName || '').trim() === myName;
                        const isDeptHead = (slug === 'dept_head' || this.rbac?.isDeptHead) && myDept !== '' && (r.departmentName || '').trim() === myDept;
                        return isNamedHead || isDeptHead;
                    }
                    if (step === 2) {
                        return slug === 'manager_cc' || !!this.rbac?.isManagerCc;
                    }
                    return false;
                },

                get pendingApprovals() {
                    if (!this.authUser) return [];
                    return this.requests.filter(r => this.canApproveRequest(r));
                },

                openApproveModal(r) {
                    this.approveModal = r;
                    this.approveDecision = 'approve';
                    this.approveNote = '';
                    this.approveHasSigned = false;
                    this.$nextTick(() => this.initApproveSigPad());
                },

                initApproveSigPad() {
                    const canvas = document.getElementById('mediaApproveSigCanvas');
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0) return;
                    const ratio = window.devicePixelRatio || 1;
                    canvas.width = rect.width * ratio;
                    canvas.height = rect.height * ratio;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(ratio, ratio);
                    ctx.lineWidth = 2.2;
                    ctx.lineCap = 'round';
                    ctx.strokeStyle = '#072457';
                    this.approveSigCtx = ctx;
                    this.approveHasSigned = false;
                    if (canvas.dataset.bound) return;
                    canvas.dataset.bound = '1';
                    let drawing = false;
                    const pos = (ev) => {
                        const r = canvas.getBoundingClientRect();
                        const pt = ev.touches ? ev.touches[0] : ev;
                        return { x: pt.clientX - r.left, y: pt.clientY - r.top };
                    };
                    const start = (ev) => { ev.preventDefault(); drawing = true; const p = pos(ev); this.approveSigCtx.beginPath(); this.approveSigCtx.moveTo(p.x, p.y); };
                    const move = (ev) => { if (!drawing) return; ev.preventDefault(); const p = pos(ev); this.approveSigCtx.lineTo(p.x, p.y); this.approveSigCtx.stroke(); this.approveHasSigned = true; };
                    const end = () => { drawing = false; };
                    canvas.addEventListener('mousedown', start);
                    canvas.addEventListener('mousemove', move);
                    window.addEventListener('mouseup', end);
                    canvas.addEventListener('touchstart', start, { passive: false });
                    canvas.addEventListener('touchmove', move, { passive: false });
                    window.addEventListener('touchend', end);
                },

                clearApproveSigPad() {
                    const canvas = document.getElementById('mediaApproveSigCanvas');
                    if (!canvas || !this.approveSigCtx) return;
                    this.approveSigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.approveHasSigned = false;
                },

                async submitApprovalDecision() {
                    if (!this.approveModal || this.isSubmittingApproval) return;
                    if (this.approveDecision === 'approve' && !this.approveHasSigned) {
                        this.showToast('กรุณาวาดลายเซ็นดิจิทัลก่อนยืนยันการอนุมัติ', 'error');
                        return;
                    }
                    if (this.approveDecision === 'reject' && !this.approveNote.trim()) {
                        this.showToast('กรุณาระบุเหตุผลประกอบการไม่อนุมัติ', 'error');
                        return;
                    }
                    this.isSubmittingApproval = true;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const canvas = document.getElementById('mediaApproveSigCanvas');
                        const payload = {
                            decision: this.approveDecision,
                            note: this.approveNote.trim(),
                            signature: (this.approveDecision === 'approve' && canvas) ? canvas.toDataURL('image/png') : null,
                        };
                        const res = await fetch(`/media/api/requests/${this.approveModal.id}/approve`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify(payload),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.showToast(data.message || 'ไม่สามารถบันทึกการอนุมัติได้', 'error');
                            return;
                        }
                        const idx = this.requests.findIndex(x => x.id === data.request.id);
                        if (idx >= 0) this.requests.splice(idx, 1, data.request);
                        this.approveModal = null;
                        this.showToast(data.message || 'บันทึกการอนุมัติเรียบร้อยแล้ว');
                        this.refreshMediaStateSilent();
                    } catch (e) {
                        this.showToast('เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
                    } finally {
                        this.isSubmittingApproval = false;
                    }
                },

                switchMode(mode) {
                    this.currentMode = mode;
                    const url = new URL(window.location);
                    url.searchParams.set('view', mode);
                    window.history.replaceState({}, '', url);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    if (mode === 'form') {
                        this.$nextTick(() => this.initSignaturePad());
                    }
                },

                calcMinDeadline(type) {
                    const days = this.slaRules[type]?.days || 7;
                    const d = new Date(this.serverDate + 'T00:00:00');
                    let added = 0;
                    while (added < days) {
                        d.setDate(d.getDate() + 1);
                        const day = d.getDay();
                        if (day !== 0 && day !== 6) added++;
                    }
                    const y = d.getFullYear();
                    const m = String(d.getMonth() + 1).padStart(2, '0');
                    const dd = String(d.getDate()).padStart(2, '0');
                    return `${y}-${m}-${dd}`;
                },

                formatThaiDate(iso) {
                    if (!iso) return '—';
                    const p = iso.split('-');
                    if (p.length !== 3) return iso;
                    const months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                    return `${parseInt(p[2], 10)} ${months[parseInt(p[1], 10) - 1]} ${parseInt(p[0], 10) + 543}`;
                },

                startRequestWithService(svc) {
                    this.form.mediaType = svc.type;
                    this.form.mediaSubtype = svc.subtype;
                    this.form.deadlineDate = this.calcMinDeadline(svc.type);
                    this.switchMode('form');
                },

                onMediaTypeChange() {
                    const subs = this.subtypesForCurrentType;
                    if (subs.length && !subs.includes(this.form.mediaSubtype)) {
                        this.form.mediaSubtype = subs[0];
                    }
                    if (!this.form.isRetroactive) {
                        this.form.deadlineDate = this.calcMinDeadline(this.form.mediaType);
                    }
                },

                toggleChannel(ch) {
                    const i = this.form.channels.indexOf(ch);
                    if (i >= 0) this.form.channels.splice(i, 1);
                    else this.form.channels.push(ch);
                },

                handleFileSelect(e) {
                    const files = Array.from(e.target.files || []);
                    const mapped = files.map(file => {
                        const isImage = (file.type || '').startsWith('image/') || /\.(png|jpe?g|webp|gif)$/i.test(file.name || '');
                        const kb = file.size / 1024;
                        const sizeLabel = kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : Math.max(1, Math.round(kb)) + ' KB';
                        return {
                            file,
                            name: file.name,
                            sizeLabel,
                            isImage,
                            previewUrl: isImage ? URL.createObjectURL(file) : null,
                        };
                    });
                    this.selectedFiles = [...this.selectedFiles, ...mapped];
                    e.target.value = '';
                },

                removeSelectedFile(idx) {
                    const item = this.selectedFiles[idx];
                    if (item?.previewUrl) URL.revokeObjectURL(item.previewUrl);
                    this.selectedFiles.splice(idx, 1);
                },

                duplicateFromRequest(id) {
                    if (!id) return;
                    const src = this.myMediaRequests.find(r => String(r.id) === String(id));
                    if (!src) return;
                    this.duplicateSelectId = String(src.id);
                    this.form.mediaType = src.mediaType;
                    this.form.mediaSubtype = src.mediaSubtype;
                    this.form.title = src.title + ' (เวอร์ชันใหม่)';
                    this.form.purpose = src.purpose || '';
                    this.form.channels = Array.isArray(src.channels) ? [...src.channels] : [];
                    this.form.dimensions = src.dimensions || '';
                    this.form.headline = src.headline || '';
                    this.form.subHeadline = src.subHeadline || '';
                    this.form.detail = src.detail || '';
                    this.form.note = src.note || '';
                    this.form.duplicatedFromCode = src.code;
                    this.form.deadlineDate = this.calcMinDeadline(src.mediaType);
                    this.showToast(`คัดลอกบรีฟจาก ${src.code} เรียบร้อยแล้ว`);
                },

                clearDuplicate() {
                    this.duplicateSelectId = '';
                    this.form.duplicatedFromCode = null;
                },

                openDetailModal(r) {
                    this.detailModal = r;
                    this.commentInput = '';
                    this.commentFiles = [];
                    this.confirmRating = r.satisfactionRating || 5;
                    this.confirmFeedback = '';
                },

                unreadCommentCount(r) {
                    const me = (this.authUser?.full_name || '').trim();
                    const list = r?.comments || [];
                    if (!me || list.length === 0) return 0;
                    let count = 0;
                    for (let i = list.length - 1; i >= 0; i--) {
                        if ((list[i].authorName || '').trim() === me) break;
                        count++;
                    }
                    return count;
                },

                handleCommentFiles(e) {
                    const files = Array.from(e.target.files || []);
                    this.commentFiles = [...this.commentFiles, ...files];
                    e.target.value = '';
                },

                async sendRequesterComment() {
                    if (!this.detailModal || (!this.commentInput.trim() && this.commentFiles.length === 0)) return;
                    this.isSendingComment = true;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const fd = new FormData();
                        fd.append('message', this.commentInput.trim());
                        this.commentFiles.forEach(f => fd.append('files[]', f));
                        const res = await fetch(`/media/api/requests/${this.detailModal.id}/comment`, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: fd,
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.showToast(data.message || 'ส่งข้อความไม่สำเร็จ', 'error');
                            return;
                        }
                        const idx = this.requests.findIndex(x => x.id === data.request.id);
                        if (idx >= 0) this.requests.splice(idx, 1, data.request);
                        this.detailModal = data.request;
                        this.commentInput = '';
                        this.commentFiles = [];
                        this.refreshMediaStateSilent();
                        this.showToast('ส่งข้อความและไฟล์แนบถึงฝ่าย CC เรียบร้อยแล้ว');
                    } catch (e) {
                        this.showToast('เกิดข้อผิดพลาดในการส่งข้อความ', 'error');
                    } finally {
                        this.isSendingComment = false;
                    }
                },

                async confirmRequesterDelivery() {
                    if (!this.detailModal) return;
                    if (!confirm(`ยืนยันตรวจรับงานสื่อ ${this.detailModal.code} พร้อมให้คะแนน ${this.confirmRating}/5 ดาว และปิดสถานะเป็น "เสร็จสิ้น" ?`)) return;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const res = await fetch(`/media/api/requests/${this.detailModal.id}/confirm`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify({
                                satisfaction_rating: this.confirmRating,
                                satisfaction_comment: this.confirmFeedback.trim(),
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.showToast(data.message || 'ไม่สามารถยืนยันรับงานได้', 'error');
                            return;
                        }
                        const idx = this.requests.findIndex(x => x.id === data.request.id);
                        if (idx >= 0) this.requests.splice(idx, 1, data.request);
                        this.detailModal = data.request;
                        this.confirmFeedback = '';
                        this.showToast(data.message || 'ยืนยันรับงานเสร็จสิ้นแล้ว');
                    } catch (e) {
                        this.showToast('เกิดข้อผิดพลาดในการยืนยันรับงาน', 'error');
                    }
                },

                initSignaturePad() {
                    const canvas = document.getElementById('mediaSigCanvas');
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width === 0) return;
                    const ratio = window.devicePixelRatio || 1;
                    canvas.width = rect.width * ratio;
                    canvas.height = rect.height * ratio;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(ratio, ratio);
                    ctx.lineWidth = 2.2;
                    ctx.lineCap = 'round';
                    ctx.strokeStyle = '#072457';
                    this.sigCtx = ctx;
                    this.hasSigned = false;

                    if (canvas.dataset.bound) return;
                    canvas.dataset.bound = '1';

                    const getPos = (ev) => {
                        const r = canvas.getBoundingClientRect();
                        const pt = ev.touches ? ev.touches[0] : ev;
                        return { x: pt.clientX - r.left, y: pt.clientY - r.top };
                    };
                    const start = (ev) => {
                        ev.preventDefault();
                        this.sigDrawing = true;
                        const p = getPos(ev);
                        this.sigCtx.beginPath();
                        this.sigCtx.moveTo(p.x, p.y);
                    };
                    const move = (ev) => {
                        if (!this.sigDrawing) return;
                        ev.preventDefault();
                        const p = getPos(ev);
                        this.sigCtx.lineTo(p.x, p.y);
                        this.sigCtx.stroke();
                        this.hasSigned = true;
                    };
                    const end = () => { this.sigDrawing = false; };

                    canvas.addEventListener('mousedown', start);
                    canvas.addEventListener('mousemove', move);
                    window.addEventListener('mouseup', end);
                    canvas.addEventListener('touchstart', start, { passive: false });
                    canvas.addEventListener('touchmove', move, { passive: false });
                    window.addEventListener('touchend', end);
                },

                clearSignature() {
                    const canvas = document.getElementById('mediaSigCanvas');
                    if (!canvas || !this.sigCtx) return;
                    this.sigCtx.clearRect(0, 0, canvas.width, canvas.height);
                    this.hasSigned = false;
                },

                async submitMediaRequest() {
                    if (!this.authUser) {
                        this.showToast('กรุณาเข้าสู่ระบบก่อนส่งคำขอ', 'error');
                        return;
                    }
                    if (!this.form.title.trim()) {
                        this.showToast('กรุณาระบุชื่องาน / โปรเจกต์', 'error');
                        return;
                    }
                    if (!this.hasSigned) {
                        this.showToast('กรุณาลงลายเซ็นดิจิทัลผู้ร้องขอก่อนส่งคำขอ', 'error');
                        return;
                    }
                    const canvas = document.getElementById('mediaSigCanvas');
                    const sigData = canvas ? canvas.toDataURL('image/png') : '';

                    const fd = new FormData();
                    fd.append('media_type', this.form.mediaType);
                    fd.append('media_subtype', this.form.mediaSubtype);
                    fd.append('title', this.form.title.trim());
                    fd.append('purpose', this.form.purpose.trim());
                    fd.append('urgency', this.form.urgency);
                    fd.append('channels', JSON.stringify(this.form.channels));
                    fd.append('dimensions', this.form.dimensions.trim());
                    fd.append('headline', this.form.headline.trim());
                    fd.append('sub_headline', this.form.subHeadline.trim());
                    fd.append('detail', this.form.detail.trim());
                    fd.append('note', this.form.note.trim());
                    fd.append('requester_nickname', this.form.requesterNickname.trim());
                    fd.append('deadline_date', this.form.deadlineDate);
                    fd.append('is_retroactive', this.form.isRetroactive ? '1' : '0');
                    if (this.form.isRetroactive) {
                        fd.append('actual_used_date', this.form.actualUsedDate);
                        fd.append('retroactive_reason', this.form.retroactiveReason.trim());
                    }
                    if (this.form.duplicatedFromCode) {
                        fd.append('duplicated_from_code', this.form.duplicatedFromCode);
                    }
                    fd.append('requester_signature', sigData);
                    this.selectedFiles.forEach(item => fd.append('files[]', item.file || item));

                    this.isSubmitting = true;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const res = await fetch('/media/api/requests', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                            body: fd,
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.showToast(data.message || 'ไม่สามารถบันทึกคำขอได้', 'error');
                            return;
                        }
                        this.requests.unshift(data.request);
                        this.showToast(data.message || 'ส่งคำขอจัดทำสื่อเรียบร้อยแล้ว');
                        this.form.title = '';
                        this.form.purpose = '';
                        this.form.headline = '';
                        this.form.subHeadline = '';
                        this.form.detail = '';
                        this.form.note = '';
                        this.form.isRetroactive = false;
                        this.form.actualUsedDate = '';
                        this.form.retroactiveReason = '';
                        this.form.duplicatedFromCode = null;
                        this.duplicateSelectId = '';
                        this.selectedFiles = [];
                        this.clearSignature();
                        this.switchMode('requests');
                    } catch (err) {
                        this.showToast('เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, type, message };
                    setTimeout(() => { this.toast.show = false; }, 3500);
                }
            };
        }
    </script>
</body>
</html>
