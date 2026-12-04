<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CC Stock • ระบบบริหารจัดการและขอเบิกวัสดุฝ่ายสื่อสารองค์กร</title>

    <!-- Google Fonts: Anuphan (Cadson Demak) & Plus Jakarta Sans -->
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
                        // Map primary indigo scale to Kumwell Corporate Navy so all buttons/badges match Kumwell CC theme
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
<body class="bg-[#F8F9FC] text-slate-800 antialiased font-sans min-h-screen flex flex-col" x-data="estockApp()" x-init="initApp()">

    <!-- ======================================================== -->
    <!-- TOP NAVIGATION BAR (Matches Kumwell CC Navy & Gold Theme)-->
    <!-- ======================================================== -->
    <header class="bg-gradient-to-r from-[#0B3D8D] via-[#093275] to-[#072457] text-white border-b border-[#051B42] shadow-md sticky top-0 z-40" @click.away="showMobileNav = false">
        <div class="w-full px-5 sm:px-8 lg:px-10 h-16 flex items-center justify-between gap-2 sm:gap-4">
            
            <!-- Left: Brand Logo (+ Quick System Icon Shortcuts when in Management Mode) -->
            <div class="flex items-center gap-3 sm:gap-5 shrink-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                        <i class="fa-solid text-xs sm:text-sm" :class="isManagementMode ? 'fa-sliders' : 'fa-cube'"></i>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-sm sm:text-[16px] tracking-tight text-white"
                             x-text="isManagementMode ? 'Kumwell CC Admin' : 'Kumwell eStock'"></div>
                        <div class="text-[9.5px] sm:text-[10px] font-medium text-amber-300/90 tracking-wide"
                             x-text="isManagementMode ? 'ระบบจัดการข้อมูลกลาง' : 'CC Digital Systems'"></div>
                    </div>
                </a>

                <!-- Clean Quick-Icon Shortcuts (Shown ONLY in Management Mode, matching Admin Topbar reference) -->
                <div x-show="isManagementMode" x-cloak class="hidden sm:flex items-center gap-1 pl-3 border-l border-white/15">
                    <a href="{{ url('/') }}" title="กลับหน้าหลัก Kumwell CC"
                       class="w-8 h-8 rounded-lg text-slate-200 hover:bg-white/10 hover:text-amber-300 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-house text-xs"></i>
                    </a>
                    <button type="button" @click="switchMode('catalog')" title="เปิดหน้า eStock"
                            class="w-8 h-8 rounded-lg text-slate-200 hover:bg-white/10 hover:text-amber-300 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-boxes-stacked text-xs"></i>
                    </button>
                    <a href="{{ url('/media') }}" title="เปิดหน้า CC Media"
                       class="w-8 h-8 rounded-lg text-slate-200 hover:bg-white/10 hover:text-amber-300 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-clapperboard text-xs"></i>
                    </a>
                    <a href="{{ url('/ecard') }}" title="เปิดหน้า e-Card"
                       class="w-8 h-8 rounded-lg text-slate-200 hover:bg-white/10 hover:text-amber-300 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-address-card text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Center: Clean 4-Item eStock Pill Navigation (Hidden completely in Management Mode) -->
            <nav x-show="!isManagementMode" x-cloak class="hidden lg:flex items-center gap-0.5 xl:gap-1 bg-[#061D47]/75 backdrop-blur-md border border-white/15 px-1.5 py-1.5 rounded-full text-xs xl:text-[13px] font-medium text-slate-200 shadow-inner">
                <a href="{{ url('/') }}"
                   class="px-2.5 xl:px-3.5 py-1.5 rounded-full text-slate-200 hover:bg-white/10 hover:text-amber-300 transition-colors whitespace-nowrap">
                    หน้าหลัก
                </a>
                <button type="button" @click="switchMode('catalog')"
                        :class="currentMode === 'catalog' ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-amber-300'"
                        class="px-2.5 xl:px-3.5 py-1.5 rounded-full transition-colors whitespace-nowrap">
                    อุปกรณ์/วัสดุ
                </button>
                <button type="button" @click="switchMode('frontend')"
                        :class="currentMode === 'frontend' ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-amber-300'"
                        class="px-2.5 xl:px-3.5 py-1.5 rounded-full transition-colors whitespace-nowrap">
                    ฟอร์มขอเบิก
                </button>
                <button type="button" @click="switchMode('requests')"
                        :class="currentMode === 'requests' ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-amber-300'"
                        class="px-2.5 xl:px-3.5 py-1.5 rounded-full transition-colors inline-flex items-center gap-1.5 whitespace-nowrap">
                    <span>คำขอเบิกและสถานะ</span>
                    <span x-show="authUser && myPendingRequestsCount > 0" x-cloak
                          class="px-1.5 py-0.2 rounded-full text-[10px] font-bold tabular-nums bg-[#FFB800] text-[#072457]"
                          x-text="myPendingRequestsCount"></span>
                </button>
            </nav>

            <!-- Right: Notification Bell + Cart Icon Popover + User Profile -->
            <div class="flex items-center gap-2.5 shrink-0">

                <!-- Automated Notification Bell + Dropdown (Shown ONLY after login, synced to relevant employee/role) -->
                <div x-show="authUser" x-cloak class="relative" @click.away="showNotifDropdown = false">
                    <button type="button" @click="showNotifDropdown = !showNotifDropdown; showCartDropdown = false" title="การแจ้งเตือนอัตโนมัติ"
                            :class="unreadNotifCount > 0 ? 'border-amber-300/60 bg-[#061D47]/85 text-amber-300 hover:bg-[#061D47]' : 'border-white/20 bg-[#061D47]/70 text-slate-200 hover:bg-[#061D47] hover:text-amber-300'"
                            class="relative w-9 h-9 rounded-full border flex items-center justify-center transition-colors shadow-sm">
                        <i class="fa-regular fa-bell text-sm"></i>
                        <span x-show="unreadNotifCount > 0" x-cloak
                              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center tabular-nums shadow-sm ring-2 ring-[#072457]"
                              x-text="unreadNotifCount"></span>
                    </button>

                    <!-- Notification Center Dropdown -->
                    <div x-show="showNotifDropdown" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="fixed left-3 right-3 top-[68px] sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80 bg-white rounded-xl border border-slate-200 shadow-xl z-50 overflow-hidden">
                        
                        <!-- Header -->
                        <div class="px-3.5 py-2.5 border-b border-slate-100 flex items-center justify-between">
                            <div class="text-[11.5px] font-semibold text-slate-900 flex items-center gap-1.5">
                                <span>การแจ้งเตือนอัตโนมัติ</span>
                                <span x-show="unreadNotifCount > 0" class="px-1.5 py-0.2 rounded-full bg-rose-100 text-rose-700 text-[9.5px] font-bold tabular-nums"
                                      x-text="unreadNotifCount + ' ใหม่'"></span>
                            </div>
                            <button type="button" x-show="unreadNotifCount > 0" @click="markAllNotifsRead()"
                                    class="text-[10.5px] text-indigo-600 hover:underline">
                                อ่านทั้งหมดแล้ว
                            </button>
                        </div>

                        <!-- Category Tabs -->
                        <div class="px-2.5 py-1.5 bg-slate-50 border-b border-slate-100 flex items-center gap-1 text-[10.5px]">
                            <button type="button" @click="notifTab = 'all'"
                                    :class="notifTab === 'all' ? 'bg-white text-slate-900 font-semibold shadow-xs border border-slate-200' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2 py-0.5 rounded-md transition-colors">
                                ทั้งหมด (<span x-text="notifications.length"></span>)
                            </button>
                            <button type="button" @click="notifTab = 'approval'"
                                    :class="notifTab === 'approval' ? 'bg-white text-slate-900 font-semibold shadow-xs border border-slate-200' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2 py-0.5 rounded-md transition-colors">
                                รออนุมัติ
                            </button>
                            <button type="button" @click="notifTab = 'stock'"
                                    :class="notifTab === 'stock' ? 'bg-white text-slate-900 font-semibold shadow-xs border border-slate-200' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2 py-0.5 rounded-md transition-colors">
                                สต็อก / หมดอายุ
                            </button>
                        </div>

                        <!-- Notification List -->
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            <template x-if="filteredNotifications.length === 0">
                                <div class="py-6 px-4 text-center text-[11px] text-slate-400">
                                    ไม่มีการแจ้งเตือนในหมวดนี้
                                </div>
                            </template>

                            <template x-for="n in filteredNotifications" :key="n.id">
                                <button type="button" @click="handleNotifClick(n)"
                                        :class="!isNotifRead(n.id) ? 'bg-indigo-50/30 hover:bg-indigo-50/60' : 'hover:bg-slate-50'"
                                        class="w-full text-left px-3 py-2 flex items-start gap-2.5 transition-colors">
                                    <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 mt-0.5 text-[11px]"
                                         :class="n.severity === 'danger' ? 'bg-rose-100 text-rose-600' : (n.severity === 'warning' ? 'bg-amber-100 text-amber-700' : 'bg-indigo-100 text-indigo-600')">
                                        <i class="fa-solid"
                                           :class="n.category === 'approval' ? 'fa-file-signature' : (n.severity === 'danger' ? 'fa-calendar-xmark' : 'fa-triangle-exclamation')"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="text-[11.5px] font-semibold text-slate-900 leading-snug" x-text="n.title"></div>
                                            <span x-show="!isNotifRead(n.id)" class="w-1.5 h-1.5 rounded-full bg-indigo-600 shrink-0 mt-1"></span>
                                        </div>
                                        <div class="text-[10.5px] text-slate-500 mt-0.5 leading-snug" x-text="n.message"></div>
                                        <div class="text-[9.5px] text-slate-400 mt-0.5 font-mono tabular-nums" x-text="n.time"></div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Cart Icon + Dropdown (Hidden in Management Mode) -->
                <div x-show="!isManagementMode" x-cloak class="relative" @click.away="showCartDropdown = false">
                    <button type="button" @click="showCartDropdown = !showCartDropdown; showNotifDropdown = false" title="ตะกร้าขอเบิกวัสดุ"
                            :class="cart.length > 0 ? 'border-amber-300/60 bg-[#061D47]/85 text-amber-300 hover:bg-[#061D47]' : 'border-white/20 bg-[#061D47]/70 text-slate-200 hover:bg-[#061D47] hover:text-amber-300'"
                            class="relative w-9 h-9 rounded-full border flex items-center justify-center transition-colors shadow-sm">
                        <i class="fa-solid fa-cart-shopping text-sm"></i>
                        <span x-show="cart.length > 0" x-cloak
                              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold flex items-center justify-center tabular-nums shadow-sm ring-2 ring-[#072457]"
                              x-text="cart.length"></span>
                    </button>

                    <!-- Cart Dropdown Popover -->
                    <div x-show="showCartDropdown" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="fixed left-3 right-3 top-[68px] sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 bg-white rounded-xl border border-slate-200 shadow-xl z-50 overflow-hidden">
                        
                        <!-- Popover Header -->
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <div class="text-xs font-semibold text-slate-900 flex items-center gap-1.5">
                                <span>ตะกร้าขอเบิกวัสดุ</span>
                                <span x-show="cart.length > 0" class="text-[11px] font-normal text-slate-500 tabular-nums"
                                      x-text="'(' + cart.length + ' รายการ)'"></span>
                            </div>
                            <button type="button" x-show="cart.length > 0" @click="cart = []"
                                    class="text-[11px] text-slate-400 hover:text-rose-600 transition-colors">
                                ล้างทั้งหมด
                            </button>
                        </div>

                        <!-- Popover Body -->
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            <template x-if="cart.length === 0">
                                <div class="py-8 px-4 text-center space-y-2">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                                        <i class="fa-solid fa-cart-shopping text-sm"></i>
                                    </div>
                                    <div class="text-xs text-slate-500">ยังไม่มีรายการวัสดุในตะกร้า</div>
                                    <button type="button" @click="showCartDropdown = false; switchMode('catalog')"
                                            class="text-xs font-medium text-indigo-600 hover:underline">
                                        เลือกอุปกรณ์/วัสดุ →
                                    </button>
                                </div>
                            </template>

                            <template x-for="c in cart" :key="c.itemId">
                                <div class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/70">
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-medium text-slate-900 truncate" x-text="c.name"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 tabular-nums">
                                            จำนวน: <strong class="text-indigo-600 font-semibold" x-text="c.qty + ' ' + c.unit"></strong>
                                        </div>
                                    </div>
                                    <button type="button" @click="removeFromCart(c.itemId)" title="นำออก"
                                            class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center shrink-0 transition-colors">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Popover Footer -->
                        <div x-show="cart.length > 0" class="p-3 bg-slate-50 border-t border-slate-100">
                            <button type="button" @click="showCartDropdown = false; proceedToFormWithCart()"
                                    class="w-full py-2.5 px-4 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                                <span>ไปหน้าฟอร์มขอเบิก</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="h-5 w-px bg-white/15 hidden sm:block"></div>

                <!-- Authenticated User Profile OR Guest Login Button -->
                <div class="relative" @click.away="showUserDropdown = false">
                    <template x-if="authUser">
                        <button type="button" @click="showUserDropdown = !showUserDropdown; showCartDropdown = false; showNotifDropdown = false"
                                class="flex items-center gap-2.5 pl-2.5 pr-1.5 py-1 rounded-full bg-[#061D47]/70 hover:bg-[#061D47] border border-white/15 hover:border-amber-300/50 transition-all text-left">
                            <div class="hidden xl:block text-right leading-tight pl-1">
                                <div class="text-xs font-semibold text-white" x-text="currentUser.name"></div>
                                <div class="text-[10.5px] text-amber-300/85 truncate max-w-[150px]" x-text="currentUser.deptName"></div>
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

                    <!-- Authenticated User Account Popover (No impersonation switcher) -->
                    <div x-show="showUserDropdown" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-64 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden text-slate-800">
                        <template x-if="authUser">
                            <div>
                                <div class="p-4 bg-slate-50/80 border-b border-slate-100">
                                    <div class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-emerald-700 mb-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>เข้าสู่ระบบแล้ว</span>
                                    </div>
                                    <div class="text-sm font-bold text-slate-900 truncate" x-text="authUser.full_name"></div>
                                    <div x-show="authUser.dept_name" class="mt-2 text-[11px] text-slate-600 bg-white border border-slate-200/80 rounded-lg px-2.5 py-1.5 truncate">
                                        <i class="fa-regular fa-building text-slate-400 mr-1"></i>
                                        <span x-text="authUser.dept_name"></span>
                                    </div>
                                    <div class="mt-1.5 text-[10.5px] font-semibold text-[#0B3D8D] bg-indigo-50 border border-indigo-200/80 rounded-lg px-2.5 py-1 flex items-center gap-1.5 truncate">
                                        <i class="fa-solid fa-user-shield text-[10px]"></i>
                                        <span class="truncate" x-text="rbac.current.roleName"></span>
                                    </div>
                                </div>
                                <div class="p-2 space-y-1">
                                    <a href="{{ url('/') }}"
                                       class="w-full px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100 flex items-center gap-2.5 transition-colors">
                                        <i class="fa-solid fa-house text-indigo-600 w-4 text-center"></i>
                                        <span>กลับหน้าหลัก Kumwell CC</span>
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
                        </template>
                        <template x-if="!authUser">
                            <div class="p-4 space-y-3">
                                <div class="text-xs text-slate-500">ยังไม่ได้เข้าสู่ระบบด้วยบัญชีพนักงาน</div>
                                <a href="{{ route('login') }}"
                                   class="w-full py-2.5 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                                    <i class="fa-regular fa-user text-[11px]"></i>
                                    <span>เข้าสู่ระบบด้วยรหัสพนักงาน</span>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile & iPad Portrait Sub-Bar with 3-Bar Hamburger Button (< lg, hidden in Management Mode) -->
        <div x-show="!isManagementMode" x-cloak class="lg:hidden bg-white text-slate-800 border-t border-slate-200/80 border-b border-slate-200 px-5 sm:px-8 py-2.5 flex items-center justify-between">
            <button type="button"
                    @click="showMobileNav = !showMobileNav; showCartDropdown = false; showNotifDropdown = false; showUserDropdown = false"
                    aria-label="เปิดเมนูนำทาง"
                    class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200/80 text-slate-800 text-xs font-semibold transition-colors">
                <i class="fa-solid text-sm text-[#0B3D8D]" :class="showMobileNav ? 'fa-xmark' : 'fa-bars'"></i>
                <span>เมนู</span>
            </button>
            <div class="text-xs font-semibold text-[#0B3D8D] flex items-center gap-1.5">
                <span x-text="currentMode === 'catalog' ? 'อุปกรณ์/วัสดุ' : (currentMode === 'frontend' ? 'ฟอร์มขอเบิก' : (currentMode === 'requests' ? 'คำขอเบิกและสถานะ' : (currentMode === 'admin_requests' ? 'รายการขอเบิก (Admin)' : (currentMode === 'budget' ? 'งบประมาณ' : (currentMode === 'reports' ? 'รายงาน / Export' : (currentMode === 'permissions' ? 'ตั้งค่าสิทธิ์' : 'สต็อกวัสดุ'))))))"></span>
                <span x-show="(currentMode === 'requests' || currentMode === 'admin_requests') && pendingRequestsCount > 0" x-cloak
                      class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-[#FFB800] text-[#072457]"
                      x-text="pendingRequestsCount"></span>
            </div>
        </div>

        <!-- Mobile & iPad Portrait Collapsible Nav List (< lg) -->
        <div x-show="showMobileNav" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden bg-white text-slate-800 border-b border-slate-200 px-5 sm:px-8 py-3 shadow-lg">
            <nav class="flex flex-col sm:grid sm:grid-cols-2 gap-1 text-sm font-medium">
                <a href="{{ url('/') }}"
                   class="px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100 flex items-center gap-3 transition-colors">
                    <i class="fa-solid fa-house text-xs w-4 text-center text-slate-400"></i>
                    <span>หน้าหลัก</span>
                </a>
                <button type="button" @click="switchMode('catalog'); showMobileNav = false"
                        :class="currentMode === 'catalog' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100'"
                        class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center gap-3 transition-colors">
                    <i class="fa-solid fa-boxes-stacked text-xs w-4 text-center" :class="currentMode === 'catalog' ? 'text-indigo-600' : 'text-slate-400'"></i>
                    <span>อุปกรณ์/วัสดุ</span>
                </button>
                <button type="button" @click="switchMode('frontend'); showMobileNav = false"
                        :class="currentMode === 'frontend' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100'"
                        class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center gap-3 transition-colors">
                    <i class="fa-solid fa-file-pen text-xs w-4 text-center" :class="currentMode === 'frontend' ? 'text-indigo-600' : 'text-slate-400'"></i>
                    <span>ฟอร์มขอเบิก</span>
                </button>
                <button type="button" @click="switchMode('requests'); showMobileNav = false"
                        :class="currentMode === 'requests' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100'"
                        class="w-full text-left px-3.5 py-2.5 rounded-xl flex items-center justify-between transition-colors">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-list-check text-xs w-4 text-center" :class="currentMode === 'requests' ? 'text-indigo-600' : 'text-slate-400'"></i>
                        <span>คำขอเบิกและสถานะ</span>
                    </span>
                    <span x-show="pendingRequestsCount > 0" x-cloak
                          class="px-2 py-0.5 rounded-full text-[11px] font-bold tabular-nums bg-[#FFB800] text-[#072457]"
                          x-text="pendingRequestsCount"></span>
                </button>
            </nav>
        </div>
    </header>

    <!-- TOP-RIGHT FLOATING TOAST NOTIFICATION -->
    <div x-show="toast.show" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2 sm:translate-x-4"
         x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-20 right-5 z-[60] max-w-sm w-[calc(100vw-2.5rem)] rounded-2xl border shadow-xl px-4 py-3.5 flex items-start gap-3 text-xs"
         :class="toast.type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-white border-emerald-200 text-slate-800'">
        <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
             :class="toast.type === 'error' ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white'">
            <i class="fa-solid text-xs" :class="toast.type === 'error' ? 'fa-triangle-exclamation' : 'fa-circle-check'"></i>
        </div>
        <div class="flex-1 min-w-0 pt-0.5">
            <div class="font-bold text-slate-900" x-text="toast.type === 'error' ? 'แจ้งเตือนข้อผิดพลาด' : 'ดำเนินการสำเร็จ'"></div>
            <div class="text-slate-600 mt-0.5 leading-snug" x-text="toast.message"></div>
        </div>
        <button type="button" @click="toast.show = false" class="text-slate-400 hover:text-slate-600 p-1 shrink-0">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>

    <!-- ======================================================== -->
    <!-- MAIN CONTENT                                             -->
    <!-- ======================================================== -->
    <main :class="isManagementMode ? 'max-w-[1440px]' : 'max-w-7xl'" class="mx-auto px-5 sm:px-8 lg:px-12 py-6 sm:py-8 flex-1 w-full transition-all">

        <!-- ===================================================================== -->
        <!-- SHIMMER SKELETON LOADERS (Shown smoothly while fetching state)        -->
        <!-- ===================================================================== -->
        <div x-show="isLoading" class="space-y-6" aria-busy="true" aria-label="กำลังโหลดข้อมูล">
            <!-- Header Card Shimmer -->
            <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl skeleton-shimmer shrink-0"></div>
                    <div class="space-y-2">
                        <div class="h-4 w-56 rounded-md skeleton-shimmer"></div>
                        <div class="h-3 w-80 max-w-[65vw] rounded-md skeleton-shimmer"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="h-10 w-52 rounded-lg skeleton-shimmer"></div>
                    <div class="h-10 w-32 rounded-lg skeleton-shimmer"></div>
                </div>
            </div>

            <!-- Catalog 5-Column Card Grid Shimmer -->
            <div x-show="currentMode === 'catalog'" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <template x-for="n in 10" :key="'sk-cat-' + n">
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-44 w-full skeleton-shimmer"></div>
                            <div class="p-3.5 pb-2 space-y-2">
                                <div class="h-3 w-20 rounded skeleton-shimmer"></div>
                                <div class="h-3.5 w-full rounded skeleton-shimmer"></div>
                                <div class="h-3.5 w-3/4 rounded skeleton-shimmer"></div>
                            </div>
                        </div>
                        <div class="p-3.5 pt-2 space-y-3">
                            <div class="rounded-lg border border-slate-100 p-2.5 space-y-2">
                                <div class="flex justify-between">
                                    <div class="h-2.5 w-16 rounded skeleton-shimmer"></div>
                                    <div class="h-2.5 w-14 rounded skeleton-shimmer"></div>
                                </div>
                                <div class="flex justify-between">
                                    <div class="h-2.5 w-14 rounded skeleton-shimmer"></div>
                                    <div class="h-2.5 w-20 rounded skeleton-shimmer"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-14 h-9 rounded-lg skeleton-shimmer"></div>
                                <div class="flex-1 h-9 rounded-lg skeleton-shimmer"></div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Form 2-Column Shimmer -->
            <div x-show="currentMode === 'frontend'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-xl border border-slate-200/90 p-6 space-y-4">
                        <div class="h-4 w-48 rounded skeleton-shimmer"></div>
                        <div class="h-14 w-full rounded-lg skeleton-shimmer"></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="h-10 rounded-lg skeleton-shimmer"></div>
                            <div class="h-10 rounded-lg skeleton-shimmer"></div>
                        </div>
                        <div class="h-10 w-full rounded-lg skeleton-shimmer"></div>
                        <div class="h-20 w-full rounded-lg skeleton-shimmer"></div>
                    </div>
                </div>
                <div class="lg:col-span-4 space-y-5">
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3">
                        <div class="h-4 w-32 rounded skeleton-shimmer"></div>
                        <div class="h-3 w-full rounded skeleton-shimmer"></div>
                        <div class="h-3 w-5/6 rounded skeleton-shimmer"></div>
                        <div class="h-16 w-full rounded-lg skeleton-shimmer"></div>
                    </div>
                </div>
            </div>

            <!-- KPI + Table Shimmer (Requests / Stock / Budget / Reports / Permissions) -->
            <div x-show="currentMode !== 'catalog' && currentMode !== 'frontend'" x-cloak class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <template x-for="k in 3" :key="'sk-kpi-' + k">
                        <div class="bg-white rounded-xl border border-slate-200/90 p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl skeleton-shimmer"></div>
                                <div class="space-y-1.5">
                                    <div class="h-3 w-28 rounded skeleton-shimmer"></div>
                                    <div class="h-2.5 w-20 rounded skeleton-shimmer"></div>
                                </div>
                            </div>
                            <div class="h-6 w-12 rounded skeleton-shimmer"></div>
                        </div>
                    </template>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3.5">
                    <div class="flex justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="h-8 w-64 rounded-lg skeleton-shimmer"></div>
                        <div class="flex gap-2">
                            <div class="h-8 w-28 rounded-lg skeleton-shimmer"></div>
                            <div class="h-8 w-28 rounded-lg skeleton-shimmer"></div>
                        </div>
                    </div>
                    <template x-for="r in 5" :key="'sk-row-' + r">
                        <div class="grid grid-cols-12 gap-3 py-2 items-center">
                            <div class="col-span-2 h-4 rounded skeleton-shimmer"></div>
                            <div class="col-span-3 h-4 rounded skeleton-shimmer"></div>
                            <div class="col-span-4 h-4 rounded skeleton-shimmer"></div>
                            <div class="col-span-1 h-5 rounded-full skeleton-shimmer"></div>
                            <div class="col-span-2 h-7 rounded-lg skeleton-shimmer"></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 0: อุปกรณ์/วัสดุ (CATALOG — เลือกวัสดุและส่งต่อไปหน้าฟอร์มขอเบิก) -->
        <!-- ===================================================================== -->
        <div x-show="!isLoading && currentMode === 'catalog'" x-cloak class="space-y-6">

            <!-- Catalog Top Filter Bar (Matches HAMS Catalog Reference) -->
            <div class="bg-white rounded-xl border border-slate-200/90 kw-card-shadow p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Icon + Title -->
                <div class="flex items-center gap-3.5 shrink-0">
                    <div class="w-11 h-11 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            ระบบเบิกอุปกรณ์และวัสดุ (Kumwell eStock)
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ค้นหาอุปกรณ์ที่ต้องการ กำหนดจำนวน และกดเพิ่มลงตะกร้าเพื่อนำไปกรอกฟอร์มขอเบิก
                        </p>
                    </div>
                </div>

                <!-- Center & Right: Search Input + Category Dropdown -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1 lg:max-w-xl lg:justify-end">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="catalogSearch" placeholder="ระบุรหัสวัสดุ หรือชื่อที่ต้องการค้นหา..."
                               class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15">
                    </div>

                    <select x-model="catalogCategory"
                            class="clean-select h-10 px-3.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-medium focus:outline-none cursor-pointer transition-colors"
                            style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%23FFFFFF' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E&quot;);">
                        <option value="all" class="bg-white text-slate-800">ทุกหมวดหมู่วัสดุ</option>
                        <template x-for="(cat, idx) in categories" :key="'ccat-' + cat.id">
                            <option :value="cat.name" class="bg-white text-slate-800" x-text="(idx + 1) + '. ' + cat.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <!-- Product Card Grid (5 cols on XL like reference) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                <template x-for="item in filteredCatalog" :key="item.id">
                    <div class="bg-white rounded-xl border kw-card-shadow-hover flex flex-col justify-between overflow-hidden"
                         :class="getCartQty(item.id) > 0 ? 'border-indigo-400 ring-1 ring-indigo-500/15' : (item.isExpired ? 'border-slate-200 opacity-65' : 'border-slate-200/90 hover:border-indigo-300/80')">

                        <div>
                            <!-- Product Image Area + Top Badges -->
                            <div class="relative aspect-[4/3] bg-slate-50 border-b border-slate-100 overflow-hidden">
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!item.image">
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-1">
                                        <i class="fa-regular fa-image text-2xl"></i>
                                        <span class="text-[11px]">ไม่มีภาพวัสดุ</span>
                                    </div>
                                </template>

                                <!-- Top-left status badge -->
                                <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1">
                                    <template x-if="item.isExpired">
                                        <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-semibold">
                                            หมดอายุ (งดเบิก)
                                        </span>
                                    </template>
                                    <template x-if="!item.isExpired && item.stock <= 5">
                                        <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold">
                                            สต็อกต่ำ
                                        </span>
                                    </template>
                                </div>

                                <!-- Top-right selected badge -->
                                <div x-show="getCartQty(item.id) > 0" x-cloak class="absolute top-2.5 right-2.5">
                                    <span class="px-2 py-0.5 rounded-md bg-indigo-600 text-white text-[10px] font-semibold tabular-nums shadow-sm">
                                        เลือกแล้ว <span x-text="getCartQty(item.id)"></span>
                                    </span>
                                </div>
                            </div>

                            <!-- Item Code & Title -->
                            <div class="p-3.5 pb-2 space-y-1">
                                <div class="font-mono text-[11px] text-slate-400" x-text="item.code"></div>
                                <h3 class="text-xs sm:text-sm font-semibold text-slate-900 leading-snug line-clamp-2 min-h-[2.5rem]" x-text="item.name"></h3>
                            </div>
                        </div>

                        <!-- Info Box + Qty & Add-to-Cart Row -->
                        <div class="p-3.5 pt-2 space-y-3">
                            <!-- Clean 2-Row Info Table -->
                            <div class="rounded-lg border border-slate-200/80 divide-y divide-slate-100 text-[11px]">
                                <div class="px-2.5 py-1.5 flex items-center justify-between">
                                    <span class="text-slate-500">สต็อกคงเหลือ</span>
                                    <span class="font-semibold tabular-nums"
                                          :class="item.isExpired || item.stock === 0 ? 'text-rose-600' : (item.stock <= 5 ? 'text-amber-600' : 'text-emerald-600')"
                                          x-text="item.stock.toLocaleString() + ' ' + item.unit"></span>
                                </div>
                                <div class="px-2.5 py-1.5 flex items-center justify-between gap-2">
                                    <span class="text-slate-500 shrink-0">หมวดหมู่</span>
                                    <span class="font-medium text-slate-700 truncate" x-text="item.category"></span>
                                </div>
                            </div>

                            <!-- Qty Input + Add Button -->
                            <div class="flex items-center gap-2">
                                <input type="number" x-model.number="cardQtys[item.id]" min="1" :max="item.stock"
                                       :disabled="item.isExpired || item.stock <= 0"
                                       class="w-14 h-9 px-2 rounded-lg border border-slate-300 bg-white text-center text-xs font-semibold tabular-nums disabled:bg-slate-100 disabled:text-slate-400 focus:outline-none focus:border-indigo-500">
                                <button type="button" @click="addToCart(item)"
                                        :disabled="item.isExpired || item.stock <= 0"
                                        class="flex-1 h-9 px-2.5 rounded-lg text-xs font-medium transition-colors flex items-center justify-center gap-1 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed"
                                        :class="getCartQty(item.id) > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-indigo-600 hover:bg-indigo-700 text-white'">
                                    <i class="fa-solid text-[10px]" :class="getCartQty(item.id) > 0 ? 'fa-check' : 'fa-plus'"></i>
                                    <span x-text="item.isExpired ? 'งดเบิก' : (getCartQty(item.id) > 0 ? 'เพิ่มอีก' : 'เพิ่มลงตะกร้า')"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty state -->
            <div x-show="filteredCatalog.length === 0" x-cloak class="bg-white rounded-xl border border-slate-200 py-14 text-center text-xs text-slate-400">
                ไม่พบอุปกรณ์/วัสดุที่ค้นหา
            </div>
        </div>


        <!-- ===================================================================== -->
        <!-- VIEW 1: คำขอเบิก (FRONTEND — แบบฟอร์มขอเบิกวัสดุ)                     -->
        <!-- ===================================================================== -->
        <div x-show="!isLoading && currentMode === 'frontend'" x-cloak class="space-y-8">

            <!-- Page Header Card (Framed with Clear Brand Accent) -->
            <div id="requisition-form" class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            แบบฟอร์มขอเบิกวัสดุ
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ต้องขอล่วงหน้าอย่างน้อย 2 วันทำการ (ไม่นับเสาร์–อาทิตย์) — รับของได้เร็วสุด
                            <span class="font-semibold text-indigo-600" x-text="earliestValidDateThai"></span>
                        </p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-2 text-xs font-medium text-emerald-700 bg-emerald-50 px-3.5 py-2 rounded-lg border border-emerald-200/80 self-start sm:self-auto shrink-0">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>ตัดสต็อกอัตโนมัติเมื่ออนุมัติครบ 4 ขั้น</span>
                </div>
            </div>

            <!-- Balanced 2-Column Workspace Grid -->
            <form @submit.prevent="submitRequest()" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- LEFT 8 COLS: 3 Clean Form Cards -->
                <div class="lg:col-span-8 space-y-5">

                    <!-- CARD 1: ข้อมูลผู้ขอเบิก -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">1</span>
                                <h2 class="text-sm font-semibold text-slate-900">ข้อมูลผู้ขอเบิกและกำหนดรับของ</h2>
                            </div>
                            <span class="text-[11px] text-slate-400">กรอกข้อมูลให้ครบถ้วน</span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-4">
                            <!-- Requester Profile Strip (Shown ONLY when authenticated) -->
                            <template x-if="authUser">
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50/80 border border-slate-100">
                                    <div class="w-9 h-9 rounded-full bg-indigo-600 text-white text-xs font-semibold flex items-center justify-center shrink-0"
                                         x-text="userInitials"></div>
                                    <div class="min-w-0">
                                        <div class="text-xs sm:text-sm font-semibold text-slate-900" x-text="currentUser.name"></div>
                                        <div class="text-[11px] text-slate-500" x-text="currentUser.deptName"></div>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!authUser">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-lg bg-amber-50 border border-amber-200">
                                    <div class="flex items-center gap-2.5 text-xs text-amber-900">
                                        <i class="fa-solid fa-lock text-amber-600 shrink-0"></i>
                                        <span>กรุณาเข้าสู่ระบบด้วยบัญชีพนักงานก่อนกรอกคำขอเบิกวัสดุ</span>
                                    </div>
                                    <a href="{{ route('login') }}"
                                       class="px-3.5 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold text-center shrink-0 transition-colors">
                                        เข้าสู่ระบบ →
                                    </a>
                                </div>
                            </template>

                            <!-- โหมดเบิกเร่งด่วน / ย้อนหลัง (Retroactive Request Mode — Memo ข้อ 10) -->
                            <div class="rounded-xl border p-3.5 transition-all"
                                 :class="reqForm.isRetroactive ? 'bg-rose-50/70 border-rose-300' : 'bg-slate-50/70 border-slate-200/80'">
                                <label class="flex items-center justify-between gap-3 cursor-pointer">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                                             :class="reqForm.isRetroactive ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600'">
                                            <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold" :class="reqForm.isRetroactive ? 'text-rose-800' : 'text-slate-800'">
                                                โหมดเบิกเร่งด่วน / เบิกย้อนหลัง (Retroactive Mode)
                                            </div>
                                            <div class="text-[11px]" :class="reqForm.isRetroactive ? 'text-rose-700/90' : 'text-slate-500'">
                                                กรณีจำเป็นเร่งด่วนที่นำวัสดุไปใช้งานแล้วก่อนส่งคำขอ ต้องระบุวันที่ใช้จริงและเหตุผลเพื่อขออนุมัติพิเศษผ่าน e-Signature
                                            </div>
                                        </div>
                                    </div>
                                    <input type="checkbox" x-model="reqForm.isRetroactive" @change="onToggleRetroactive()"
                                           class="w-4 h-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500 shrink-0">
                                </label>

                                <!-- Mandatory Retroactive Reason (Shown when Retroactive Mode is ON) -->
                                <div x-show="reqForm.isRetroactive" x-cloak class="mt-3 pt-3 border-t border-rose-200/80 space-y-2">
                                    <label class="block text-xs font-semibold text-rose-800">
                                        เหตุผลความจำเป็นที่ต้องเบิกย้อนหลัง <span class="text-rose-600">*</span>
                                    </label>
                                    <textarea x-model="reqForm.retroactiveReason" :required="reqForm.isRetroactive" rows="2"
                                              placeholder="ระบุสาเหตุความจำเป็นเร่งด่วนที่ไม่สามารถส่งคำขอล่วงหน้า 2 วันทำการได้..."
                                              class="w-full p-2.5 rounded-lg border border-rose-300 bg-white text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/15"></textarea>
                                    <p class="text-[10.5px] text-rose-700 flex items-center gap-1.5">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                        <span>คำขอนี้จะถูกติดป้ายกำกับ <strong>เบิกย้อนหลัง (Retroactive)</strong> ในระบบและรายงานเพื่อการตรวจสอบย้อนหลัง</span>
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- ฝ่าย/แผนก (ดึงอัตโนมัติจากข้อมูลพนักงานใน appkum_user — ล็อกไม่ให้แก้ไข) -->
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">
                                        ฝ่าย/แผนก <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text" :value="reqForm.dept || currentUser.deptName || 'ไม่ระบุฝ่าย'" readonly tabindex="-1"
                                               class="w-full h-10 pl-3 pr-9 rounded-lg border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-700 font-medium cursor-not-allowed select-none focus:outline-none">
                                        <i class="fa-solid fa-lock text-slate-400 text-[11px] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" title="ดึงจากข้อมูลพนักงานอัตโนมัติ"></i>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-1.5">
                                        หัวหน้าผู้อนุมัติ: <strong class="text-indigo-700 font-medium" x-text="selectedDeptManagerName"></strong>
                                    </p>
                                </div>

                                <!-- วันที่ต้องการรับของ (ปกติ) หรือ วันที่ใช้งานจริง (เบิกย้อนหลัง) -->
                                <div x-show="!reqForm.isRetroactive">
                                    <label class="block text-xs font-medium text-slate-700 mb-1.5">
                                        วันที่ต้องการรับของ <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" x-model="reqForm.neededDate" @change="validateWorkingDays()" :required="!reqForm.isRetroactive"
                                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm text-slate-800 tabular-nums focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 transition-colors">
                                    <p x-show="!dateWarning" class="text-[11px] text-slate-400 mt-1.5">ล่วงหน้าอย่างน้อย 2 วันทำการ (ไม่รวมเสาร์–อาทิตย์)</p>
                                    <p x-show="dateWarning" x-cloak class="text-[11px] text-rose-600 mt-1.5 font-medium" x-text="dateWarning"></p>
                                </div>

                                <div x-show="reqForm.isRetroactive" x-cloak>
                                    <label class="block text-xs font-semibold text-rose-800 mb-1.5">
                                        วันที่ใช้งานจริง (ย้อนหลัง) <span class="text-rose-600">*</span>
                                    </label>
                                    <input type="date" x-model="reqForm.actualUsedDate" :max="todayIsoDate" :required="reqForm.isRetroactive"
                                           class="w-full h-10 px-3 rounded-lg border border-rose-300 bg-white text-xs sm:text-sm text-slate-800 tabular-nums focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/15 transition-colors">
                                    <p class="text-[11px] text-rose-600 mt-1.5">เลือกวันที่ที่นำวัสดุไปใช้งานจริง (ไม่เกินวันที่ปัจจุบัน)</p>
                                </div>
                            </div>

                            <!-- เหตุผล / กิจกรรม -->
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">
                                    เหตุผล / กิจกรรม <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" x-model="reqForm.reason" required
                                       placeholder="เช่น ออกบูธงานแสดงสินค้า หรือ มอบให้ลูกค้าโครงการ"
                                       class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 transition-colors">
                            </div>

                            <!-- หมายเหตุเพิ่มเติม -->
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">
                                    หมายเหตุเพิ่มเติม <span class="text-slate-400 font-normal">(ถ้ามี)</span>
                                </label>
                                <textarea x-model="reqForm.note" rows="2" placeholder="ระบุรายละเอียดเพิ่มเติม เช่น สถานที่จัดส่ง หรือช่วงเวลารับของ"
                                          class="w-full p-3 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 transition-colors"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: รายการวัสดุ (Dynamic Select Rows) -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">2</span>
                                <h2 class="text-sm font-semibold text-slate-900">รายการวัสดุ</h2>
                            </div>
                            <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 tabular-nums"
                                  x-text="'เลือกแล้ว ' + validSelectedRows.length + ' รายการ'"></span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-3">
                            <!-- Header Row -->
                            <div class="grid grid-cols-12 gap-3 text-[11px] font-medium text-slate-500 pb-2 border-b border-slate-100">
                                <div class="col-span-7">วัสดุ (4 หมวดหมู่)</div>
                                <div class="col-span-2 text-right">คงเหลือ</div>
                                <div class="col-span-3">จำนวนเบิก</div>
                            </div>

                            <!-- Dynamic Rows (แยกวันคืนเฉพาะแถวที่เป็นอุปกรณ์ออกบูธ) -->
                            <div class="space-y-3">
                                <template x-for="(row, idx) in reqRows" :key="row.uid">
                                    <div class="space-y-2">
                                        <div class="grid grid-cols-12 gap-3 items-center">
                                            <!-- Dropdown เลือกวัสดุ (ไม่แสดงสินค้าหมดอายุ) -->
                                            <div class="col-span-7">
                                                <select x-model="row.itemId"
                                                        x-effect="$nextTick(() => { $el.value = String(row.itemId || ''); })"
                                                        @change="onRowItemChange(row)" required
                                                        class="clean-select w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 transition-colors">
                                                    <option value="">— เลือกวัสดุ —</option>
                                                    <template x-for="item in availableInventory" :key="item.id">
                                                        <option :value="String(item.id)"
                                                                :selected="String(row.itemId) === String(item.id)"
                                                                x-text="`[${item.category}] ${item.name} (${item.code})`"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <!-- คงเหลือ -->
                                            <div class="col-span-2 text-right text-xs tabular-nums">
                                                <template x-if="getItemById(row.itemId)">
                                                    <span class="font-medium text-slate-700"
                                                          x-text="getItemById(row.itemId).stock.toLocaleString() + ' ' + getItemById(row.itemId).unit"></span>
                                                </template>
                                                <template x-if="!getItemById(row.itemId)">
                                                    <span class="text-slate-300">—</span>
                                                </template>
                                            </div>

                                            <!-- จำนวนเบิก + ลบแถว -->
                                            <div class="col-span-3 flex items-center gap-1.5">
                                                <input type="number" x-model.number="row.qty" min="1"
                                                       :max="getItemById(row.itemId) ? getItemById(row.itemId).stock : 9999"
                                                       required
                                                       class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 font-medium tabular-nums focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 transition-colors">
                                                <button type="button" x-show="reqRows.length > 1" @click="removeReqRow(idx)" title="ลบรายการ"
                                                        class="w-9 h-10 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center shrink-0 transition-colors">
                                                    <i class="fa-solid fa-xmark text-xs"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- ช่องกำหนดวันคืนเฉพาะชิ้นนี้ (แสดงเมื่อชิ้นนี้เป็นหมวดอุปกรณ์ออกบูธ) -->
                                        <div x-show="getItemById(row.itemId)?.category === 'อุปกรณ์ออกบูธ'" x-cloak
                                             class="ml-0 sm:ml-2 px-3.5 py-2.5 rounded-lg bg-purple-50/75 border border-purple-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                            <div class="text-[11px] text-purple-900 flex items-center gap-1.5">
                                                <i class="fa-solid fa-tent-arrow-turn-left text-purple-600 text-[10px]"></i>
                                                <span>กำหนดวันคืนสำหรับ <strong x-text="getItemById(row.itemId)?.name"></strong> <span class="text-rose-500">*</span></span>
                                            </div>
                                            <input type="date" x-model="row.returnDate" :min="reqForm.neededDate"
                                                   :required="getItemById(row.itemId)?.category === 'อุปกรณ์ออกบูธ'"
                                                   class="h-8 px-2.5 rounded-md border border-purple-300 bg-white text-xs text-slate-800 font-medium tabular-nums focus:outline-none focus:border-purple-600 shrink-0">
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Add Row Button + Helper Note -->
                            <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-t border-slate-100">
                                <button type="button" @click="addReqRow()"
                                        class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-xs font-medium inline-flex items-center gap-1.5 self-start transition-colors">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                    <span>เพิ่มรายการวัสดุ</span>
                                </button>
                                <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                    <i class="fa-regular fa-circle-question text-slate-300"></i>
                                    <span>วัสดุที่หมดอายุแล้วจะไม่แสดง • อุปกรณ์ออกบูธกำหนดวันคืนและเซ็นรับคืนแยกทีละชิ้น</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3: ขั้นที่ 1: ผู้ขอเบิกเซ็นรับทราบ -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold flex items-center justify-center">3</span>
                                <h2 class="text-sm font-semibold text-slate-900">ขั้นที่ 1: ผู้ขอเบิกเซ็นรับทราบ</h2>
                            </div>
                            <span x-show="hasSigned" x-cloak class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 flex items-center gap-1">
                                <i class="fa-solid fa-check text-[10px]"></i> เซ็นชื่อแล้ว
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-4">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <label class="text-xs font-medium text-slate-700">
                                        ลายเซ็นผู้ขอเบิก <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                        <button type="button" x-show="savedUserSignature" x-cloak
                                                @click="setReqSigMode('saved')"
                                                :class="reqSigMode === 'saved' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                                class="px-2.5 py-1 rounded-lg transition-colors inline-flex items-center gap-1">
                                            <i class="fa-solid fa-bookmark text-[10px]"></i> ใช้ลายเซ็นเดิม
                                        </button>
                                        <button type="button" @click="setReqSigMode('draw')"
                                                :class="reqSigMode === 'draw' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                                class="px-2.5 py-1 rounded-lg transition-colors inline-flex items-center gap-1">
                                            <i class="fa-solid fa-pen-nib text-[10px]"></i> เซ็นใหม่
                                        </button>
                                        <button type="button" @click="setReqSigMode('upload')"
                                                :class="reqSigMode === 'upload' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                                class="px-2.5 py-1 rounded-lg transition-colors inline-flex items-center gap-1">
                                            <i class="fa-solid fa-upload text-[10px]"></i> แนบไฟล์ลายเซ็น
                                        </button>
                                        <button type="button" x-show="reqSigMode === 'draw'" @click="clearSignature()"
                                                class="px-2 py-1 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors inline-flex items-center gap-1">
                                            <i class="fa-solid fa-eraser text-[10px]"></i> ล้าง
                                        </button>
                                    </div>
                                </div>

                                <!-- Saved Signature Preview -->
                                <div x-show="reqSigMode === 'saved' && savedUserSignature" x-cloak
                                     class="rounded-xl border-2 border-emerald-300 bg-emerald-50/30 h-40 flex flex-col items-center justify-center p-4 gap-2">
                                    <img :src="savedUserSignature" alt="ลายเซ็นที่บันทึกไว้" class="max-h-24 max-w-full object-contain">
                                    <span class="text-[11px] font-medium text-emerald-700 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i> ใช้ลายเซ็นที่เคยบันทึกไว้ในระบบอัตโนมัติ
                                    </span>
                                </div>

                                <!-- Upload Signature File -->
                                <div x-show="reqSigMode === 'upload'" x-cloak
                                     class="rounded-xl border-2 border-dashed h-40 flex flex-col items-center justify-center p-4 transition-colors"
                                     :class="reqUploadedSig ? 'border-emerald-300 bg-white' : 'border-slate-200 bg-slate-50/60 hover:border-indigo-300'">
                                    <template x-if="reqUploadedSig">
                                        <div class="flex flex-col items-center gap-2">
                                            <img :src="reqUploadedSig" alt="ลายเซ็นที่อัปโหลด" class="max-h-24 max-w-full object-contain">
                                            <div class="flex items-center gap-3 text-[11px]">
                                                <label class="cursor-pointer font-semibold text-[#0B3D8D] hover:underline">
                                                    เปลี่ยนไฟล์
                                                    <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="handleReqSigUpload($event)">
                                                </label>
                                                <button type="button" @click="reqUploadedSig = null; hasSigned = false" class="text-rose-600 hover:underline">ลบออก</button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!reqUploadedSig">
                                        <label class="cursor-pointer flex flex-col items-center justify-center gap-1.5 text-slate-500 hover:text-[#0B3D8D] transition-colors">
                                            <i class="fa-solid fa-cloud-arrow-up text-xl text-slate-400"></i>
                                            <span class="text-xs font-semibold">คลิกเพื่อเลือกไฟล์รูปลายเซ็น (PNG, JPG, WebP)</span>
                                            <span class="text-[10.5px] text-slate-400">ขนาดไม่เกิน 2MB • ระบบจะบันทึกไว้ใช้ครั้งถัดไปอัตโนมัติ</span>
                                            <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="handleReqSigUpload($event)">
                                        </label>
                                    </template>
                                </div>

                                <!-- Interactive Signature Canvas -->
                                <div x-show="reqSigMode === 'draw'"
                                     class="relative rounded-xl border-2 border-dashed overflow-hidden h-40 transition-colors"
                                     :class="hasSigned ? 'border-emerald-300 bg-white' : 'border-slate-200 bg-slate-50/50 hover:border-indigo-300'">
                                    <canvas x-ref="sigCanvas"
                                            @mousedown="startDraw($event)"
                                            @mousemove="draw($event)"
                                            @mouseup="endDraw()"
                                            @mouseleave="endDraw()"
                                            @touchstart.prevent="startDraw($event)"
                                            @touchmove.prevent="draw($event)"
                                            @touchend.prevent="endDraw()"
                                            class="sig-canvas w-full h-full block"></canvas>
                                    <!-- Subtle baseline guide -->
                                    <div class="pointer-events-none absolute bottom-8 left-8 right-8 border-b border-slate-200/70"></div>
                                    <div x-show="!hasSigned"
                                         class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-slate-300 select-none gap-1">
                                        <i class="fa-solid fa-signature text-lg"></i>
                                        <span class="text-xs">ลากเมาส์หรือใช้นิ้วเซ็นชื่อที่นี่</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmation Checkbox -->
                            <label class="flex items-start gap-2.5 p-3 rounded-lg bg-slate-50/80 border border-slate-100 text-xs text-slate-600 cursor-pointer select-none hover:bg-slate-50 transition-colors">
                                <input type="checkbox" x-model="reqForm.confirmed" required
                                       class="mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="leading-relaxed">ข้าพเจ้ายืนยันว่าข้อมูลถูกต้อง และรับทราบว่าคำขอต้องผ่านการอนุมัติจากหัวหน้า, Admin ฝ่าย CC และผู้จัดการฝ่าย CC ก่อนตัดสต็อก</span>
                            </label>

                            <!-- Submit Action Row -->
                            <div class="pt-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <span class="text-[11px] text-slate-400">ระบบจะบันทึก Timestamp วันที่และเวลาส่งคำขอโดยอัตโนมัติ</span>
                                <button type="submit" :disabled="!authUser"
                                        class="px-6 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 disabled:text-slate-500 disabled:cursor-not-allowed text-white text-xs sm:text-sm font-medium transition-colors inline-flex items-center justify-center gap-2">
                                    <i class="fa-solid text-xs" :class="authUser ? 'fa-paper-plane' : 'fa-lock'"></i>
                                    <span x-text="authUser ? 'ส่งคำขอเบิก' : 'กรุณาเข้าสู่ระบบก่อนส่งคำขอ'"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT 4 COLS (Sticky): Live Request Summary + 4-Step Approval Timeline -->
                <aside class="lg:col-span-4 lg:sticky lg:top-20 space-y-5">

                    <!-- Live Summary Card -->
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-slate-900">สรุปใบคำขอเบิก</h3>
                            <span class="text-[11px] text-slate-400">อัปเดตอัตโนมัติ</span>
                        </div>
                        <div class="p-5 space-y-4 text-xs">
                            <div class="space-y-2 pb-3 border-b border-slate-100">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">ฝ่าย/แผนก</span>
                                    <span class="font-medium text-slate-900 text-right truncate" x-text="reqForm.dept || '—'"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">วันที่ต้องการรับของ</span>
                                    <span class="font-medium text-slate-900 tabular-nums" x-text="reqForm.neededDate || '—'"></span>
                                </div>
                            </div>

                            <!-- Selected items list -->
                            <div class="space-y-2 pb-3 border-b border-slate-100">
                                <div class="text-[11px] font-medium text-slate-500">รายการที่เลือก (<span x-text="validSelectedRows.length"></span>)</div>
                                <template x-if="validSelectedRows.length === 0">
                                    <div class="text-slate-400 text-[11px] py-2 text-center bg-slate-50 rounded-lg border border-dashed border-slate-200">
                                        ยังไม่ได้เลือกรายการวัสดุ
                                    </div>
                                </template>
                                <template x-for="r in validSelectedRows" :key="r.item.id + '-' + r.qty">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-slate-700 truncate" x-text="r.item.name"></span>
                                        <div class="text-right shrink-0 tabular-nums">
                                            <span class="font-semibold text-slate-900" x-text="r.qty + ' ' + r.item.unit"></span>
                                            <span class="text-[10.5px] text-slate-400 ml-1" x-show="r.item.unitCost > 0"
                                                  x-text="'(' + formatBaht(r.qty * r.item.unitCost) + ')'"></span>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="validSelectedRows.length > 0" class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-600">มูลค่าเบิกโดยประมาณ</span>
                                    <span class="font-bold text-indigo-700 tabular-nums" x-text="formatBaht(estimatedReqCost)"></span>
                                </div>
                            </div>

                            <!-- Readiness Checklist -->
                            <div class="space-y-1.5 text-[11px]">
                                <div class="flex items-center gap-2" :class="reqForm.reason.trim() && !dateWarning ? 'text-emerald-700' : 'text-slate-400'">
                                    <i class="fa-solid" :class="reqForm.reason.trim() && !dateWarning ? 'fa-circle-check text-emerald-500' : 'fa-circle text-[8px] text-slate-300'"></i>
                                    <span>กรอกข้อมูลและวันรับของถูกต้อง</span>
                                </div>
                                <div class="flex items-center gap-2" :class="validSelectedRows.length > 0 ? 'text-emerald-700' : 'text-slate-400'">
                                    <i class="fa-solid" :class="validSelectedRows.length > 0 ? 'fa-circle-check text-emerald-500' : 'fa-circle text-[8px] text-slate-300'"></i>
                                    <span>เลือกรายการวัสดุอย่างน้อย 1 รายการ</span>
                                </div>
                                <div class="flex items-center gap-2" :class="hasSigned ? 'text-emerald-700' : 'text-slate-400'">
                                    <i class="fa-solid" :class="hasSigned ? 'fa-circle-check text-emerald-500' : 'fa-circle text-[8px] text-slate-300'"></i>
                                    <span>ลงลายเซ็นผู้ขอเบิก</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4-Step Approval Workflow Card -->
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-4">
                        <h3 class="text-sm font-semibold text-slate-900">ขั้นตอนการอนุมัติ 4 ระดับ</h3>
                        <ol class="relative border-l border-slate-200 ml-2.5 space-y-4 text-xs">
                            <li class="pl-5 relative">
                                <span class="w-4 h-4 rounded-full bg-indigo-600 text-white text-[9px] font-bold flex items-center justify-center absolute -left-2 top-0.5 ring-4 ring-white">1</span>
                                <div class="font-semibold text-indigo-700">ผู้ขอเบิกเซ็นรับทราบ</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">กรอกแบบฟอร์มและลงลายเซ็นในหน้านี้</div>
                            </li>
                            <li class="pl-5 relative">
                                <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-600 text-[9px] font-bold flex items-center justify-center absolute -left-2 top-0.5 ring-4 ring-white">2</span>
                                <div class="font-medium text-slate-800">หัวหน้าฝ่ายพิจารณาอนุมัติ</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">อนุมัติความจำเป็นพร้อมหมายเหตุ</div>
                            </li>
                            <li class="pl-5 relative">
                                <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-600 text-[9px] font-bold flex items-center justify-center absolute -left-2 top-0.5 ring-4 ring-white">3</span>
                                <div class="font-medium text-slate-800">Admin ฝ่าย CC จัดเตรียมของ</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">ตรวจเช็กสต็อกและจัดเตรียมวัสดุ</div>
                            </li>
                            <li class="pl-5 relative">
                                <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-600 text-[9px] font-bold flex items-center justify-center absolute -left-2 top-0.5 ring-4 ring-white">4</span>
                                <div class="font-medium text-slate-800">ผู้จัดการฝ่าย CC อนุมัติขั้นสุดท้าย</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">ระบบตัดสต็อกอัตโนมัติและพร้อมรับของ</div>
                            </li>
                        </ol>
                    </div>
                </aside>
            </form>
        </div>


        <!-- ===================================================================== -->
        <!-- MANAGEMENT WORKSPACE (จัดการข้อมูล — Left Sidebar + Active View)      -->
        <!-- ===================================================================== -->
        <div x-show="!isLoading && (isManagementMode || currentMode === 'requests')" x-cloak class="flex flex-col lg:flex-row gap-6 items-start">

            <!-- Left Sidebar Menu (Shown only in จัดการข้อมูล modes) -->
            <aside x-show="isManagementMode" x-cloak class="w-full lg:w-60 shrink-0 lg:sticky lg:top-20">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="px-4 py-3.5 bg-gradient-to-r from-[#0B3D8D] to-[#072457] text-white flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-[#FFB800] text-[#072457] flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-sliders text-xs"></i>
                        </div>
                        <div class="leading-tight min-w-0">
                            <div class="text-xs font-bold">จัดการข้อมูล</div>
                            <div class="text-[10px] text-amber-300/90 truncate" x-text="rbac.current.roleName"></div>
                        </div>
                    </div>

                    <nav class="p-2.5 flex lg:flex-col gap-1 overflow-x-auto text-xs font-medium">
                        <div class="hidden lg:block px-3 pt-1 pb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">ระบบ eStock</div>
                        <button type="button" @click="switchMode('admin_requests')"
                                :class="currentMode === 'admin_requests' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center justify-between gap-2 whitespace-nowrap shrink-0 lg:w-full">
                            <span class="flex items-center gap-2.5">
                                <i class="fa-solid fa-list-check text-xs w-4 text-center" :class="currentMode === 'admin_requests' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                                <span>รายการขอเบิก</span>
                            </span>
                            <span x-show="pendingRequestsCount > 0" x-cloak
                                  :class="currentMode === 'admin_requests' ? 'bg-[#FFB800] text-[#072457]' : 'bg-amber-100 text-amber-700'"
                                  class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                                  x-text="pendingRequestsCount"></span>
                        </button>

                        <button type="button" x-show="can('view_budget')" x-cloak @click="switchMode('budget')"
                                :class="currentMode === 'budget' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-coins text-xs w-4 text-center" :class="currentMode === 'budget' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>งบประมาณ</span>
                        </button>

                        <button type="button" x-show="can('export_report')" x-cloak @click="switchMode('reports')"
                                :class="currentMode === 'reports' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-file-export text-xs w-4 text-center" :class="currentMode === 'reports' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>รายงาน / Export</span>
                        </button>

                        <button type="button" x-show="can('manage_stock')" x-cloak @click="switchMode('backend')"
                                :class="currentMode === 'backend' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-warehouse text-xs w-4 text-center" :class="currentMode === 'backend' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>สต็อกวัสดุ</span>
                        </button>

                        <button type="button" x-show="can('manage_stock')" x-cloak @click="switchMode('stock_categories')"
                                :class="currentMode === 'stock_categories' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-tags text-xs w-4 text-center" :class="currentMode === 'stock_categories' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>ประเภทวัสดุ/อุปกรณ์</span>
                        </button>

                        <!-- CC Media Management Section -->
                        <div class="hidden lg:block my-1.5 border-t border-slate-100"></div>
                        <div class="hidden lg:block px-3 pt-0.5 pb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">ระบบขอจัดทำสื่อ</div>

                        <button type="button" @click="switchMode('media_requests')"
                                :class="currentMode === 'media_requests' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center justify-between gap-2 whitespace-nowrap shrink-0 lg:w-full">
                            <span class="flex items-center gap-2.5">
                                <i class="fa-solid fa-clapperboard text-xs w-4 text-center" :class="currentMode === 'media_requests' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                                <span>คำขอจัดทำสื่อ</span>
                            </span>
                            <span x-show="mediaActiveCount > 0" x-cloak
                                  :class="currentMode === 'media_requests' ? 'bg-[#FFB800] text-[#072457]' : 'bg-indigo-100 text-[#0B3D8D]'"
                                  class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                                  x-text="mediaActiveCount"></span>
                        </button>

                        <button type="button" @click="switchMode('media_types')"
                                :class="currentMode === 'media_types' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-layer-group text-xs w-4 text-center" :class="currentMode === 'media_types' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>ประเภทสื่อ &amp; SLA</span>
                        </button>

                        <button type="button" @click="switchMode('media_reports')"
                                :class="currentMode === 'media_reports' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-chart-column text-xs w-4 text-center" :class="currentMode === 'media_reports' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>รายงาน &amp; สถิติสื่อ</span>
                        </button>

                        <div x-show="can('manage_permissions')" x-cloak class="hidden lg:block my-1.5 border-t border-slate-100"></div>
                        <div x-show="can('manage_permissions')" x-cloak class="hidden lg:block px-3 pt-0.5 pb-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">ตั้งค่าระบบ</div>

                        <button type="button" x-show="can('manage_permissions')" x-cloak @click="switchMode('permissions')"
                                :class="currentMode === 'permissions' ? 'bg-[#0B3D8D] text-white font-semibold shadow-xs' : 'text-slate-700 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 rounded-xl transition-colors flex items-center gap-2.5 whitespace-nowrap shrink-0 lg:w-full text-left">
                            <i class="fa-solid fa-user-shield text-xs w-4 text-center" :class="currentMode === 'permissions' ? 'text-[#FFB800]' : 'text-slate-400'"></i>
                            <span>ตั้งค่าสิทธิ์</span>
                        </button>
                    </nav>
                </div>
            </aside>

            <!-- Right Content Area -->
            <div class="flex-1 min-w-0 w-full">

        <!-- ===================================================================== -->
        <!-- ADMIN VIEW: รายการขอเบิกทั้งหมด (สำหรับผู้ดูแลระบบ / ฝ่าย CC)           -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'admin_requests'" x-cloak class="space-y-5">
            <!-- Header Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-table-list"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            รายการคำขอเบิกทั้งหมด (ระบบจัดการข้อมูล)
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ตารางรวมคำขอเบิกวัสดุจากทุกฝ่าย พร้อมตัวกรองค้นหาตามฝ่าย สถานะ ประเภทคำขอ และช่วงวันที่
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs shrink-0">
                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-semibold tabular-nums"
                          x-text="'ทั้งหมด ' + requests.length + ' รายการ'"></span>
                    <span class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 font-semibold tabular-nums"
                          x-text="'รอดำเนินการ ' + pendingRequestsCount"></span>
                </div>
            </div>

            <!-- Multi-Filter & Search Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-200 bg-slate-50/50 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-2.5 text-xs">
                        <div class="relative xl:col-span-2">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" x-model="adminReqSearch" placeholder="ค้นหาเลขที่ใบเบิก, ชื่อผู้ขอ, วัสดุ, กิจกรรม..."
                                   class="w-full h-9 pl-8 pr-3 rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500">
                        </div>
                        <select x-model="adminReqDeptFilter"
                                class="clean-select h-9 px-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-indigo-500">
                            <option value="all">ทุกฝ่าย / แผนก</option>
                            <template x-for="d in departments" :key="d.id">
                                <option :value="d.name" x-text="d.name"></option>
                            </template>
                        </select>
                        <select x-model="adminReqStatusFilter"
                                class="clean-select h-9 px-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-indigo-500">
                            <option value="all">ทุกสถานะ</option>
                            <option value="pending">รอดำเนินการ (ขั้น 1–3)</option>
                            <option value="รอหัวหน้าอนุมัติ">รอหัวหน้าอนุมัติ (ขั้น 2)</option>
                            <option value="หัวหน้าอนุมัติแล้ว">หัวหน้าอนุมัติแล้ว (ขั้น 3)</option>
                            <option value="เตรียมของเสร็จแล้ว">เตรียมของเสร็จแล้ว (ขั้น 4)</option>
                            <option value="อนุมัติเรียบร้อย">อนุมัติเรียบร้อย (ตัดสต็อกแล้ว)</option>
                        </select>
                        <select x-model="adminReqTypeFilter"
                                class="clean-select h-9 px-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-indigo-500">
                            <option value="all">ทุกประเภทคำขอ</option>
                            <option value="normal">เบิกปกติ</option>
                            <option value="retroactive">เบิกย้อนหลัง (Retroactive)</option>
                        </select>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] text-slate-500">ช่วงวันที่ขอเบิก:</span>
                            <input type="date" x-model="adminReqDateFrom"
                                   class="h-8 px-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 tabular-nums focus:outline-none focus:border-indigo-500">
                            <span class="text-slate-400">–</span>
                            <input type="date" x-model="adminReqDateTo"
                                   class="h-8 px-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 tabular-nums focus:outline-none focus:border-indigo-500">
                            <button type="button" x-show="adminReqSearch || adminReqDeptFilter !== 'all' || adminReqStatusFilter !== 'all' || adminReqTypeFilter !== 'all' || adminReqDateFrom || adminReqDateTo" x-cloak
                                    @click="adminReqSearch=''; adminReqDeptFilter='all'; adminReqStatusFilter='all'; adminReqTypeFilter='all'; adminReqDateFrom=''; adminReqDateTo=''"
                                    class="h-8 px-2.5 rounded-lg text-rose-600 hover:bg-rose-50 font-medium inline-flex items-center gap-1">
                                <i class="fa-solid fa-rotate-left text-[10px]"></i> ล้างตัวกรอง
                            </button>
                        </div>
                        <div class="text-[11px] text-slate-500 tabular-nums">
                            แสดง <strong class="text-slate-900" x-text="adminFilteredRequests.length"></strong> จาก <span x-text="requests.length"></span> รายการ
                        </div>
                    </div>
                </div>

                <!-- Master Requests Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">เลขที่คำขอ / วันที่</th>
                                <th class="py-3 px-4">ฝ่าย / ผู้ขอเบิก</th>
                                <th class="py-3 px-4">รายการวัสดุและกิจกรรม</th>
                                <th class="py-3 px-4 text-right">มูลค่า (บาท)</th>
                                <th class="py-3 px-4">สถานะ / ขั้นตอน</th>
                                <th class="py-3 px-4 text-right">จัดการ / ลงนาม</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="req in paginatedAdminEstockRequests" :key="'adm-' + req.id">
                                <tr class="hover:bg-slate-50/70 transition-colors align-top">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-mono font-bold text-indigo-600" x-text="req.code"></div>
                                        <div x-show="req.isRetroactive" class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-semibold">
                                                <i class="fa-solid fa-clock-rotate-left text-[9px]"></i> เบิกย้อนหลัง
                                            </span>
                                        </div>
                                        <div class="text-[10.5px] text-slate-400 mt-1 tabular-nums" x-text="formatThaiDateTime(req.timestamps.requestedAt)"></div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-900" x-text="req.dept"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="req.requesterName"></div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-medium text-slate-800 leading-snug" x-text="req.itemsSummary"></div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 line-clamp-1" x-text="req.reason"></div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold text-slate-900 tabular-nums" x-text="formatBaht(req.totalCost)"></td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium"
                                              :class="getStatusBadgeClass(req.status)">
                                            <span class="w-1.5 h-1.5 rounded-full" :class="req.approvalStep >= 4 ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                                            <span x-text="req.status"></span>
                                        </span>
                                        <div class="text-[10.5px] text-slate-400 mt-1 tabular-nums" x-text="'ผ่านแล้ว ' + req.approvalStep + '/4 ขั้น'"></div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a :href="'{{ url('/estock/requests') }}/' + req.id + '/form'" target="_blank" title="ดูแบบฟอร์มใบขอเบิก (A4)"
                                               class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-medium transition-colors inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-file-lines text-[11px] text-[#0B3D8D]"></i>
                                                <span>ดูแบบฟอร์ม</span>
                                            </a>
                                            <button type="button" @click="openSignModal(req)"
                                                    :class="req.approvalStep >= 4 ? 'border border-slate-300 bg-white hover:bg-slate-50 text-slate-700' : 'bg-[#0B3D8D] hover:bg-[#082E6B] text-white shadow-xs'"
                                                    class="px-3 py-1.5 rounded-lg text-[11px] font-medium transition-colors inline-flex items-center gap-1.5">
                                                <i class="fa-solid text-[10px]" :class="req.approvalStep >= 4 ? 'fa-eye' : 'fa-signature'"></i>
                                                <span x-text="getNextActionLabel(req)"></span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="adminFilteredRequests.length === 0">
                                <td colspan="6" class="py-10 text-center text-slate-400">ไม่พบรายการคำขอเบิกที่ตรงกับเงื่อนไขการค้นหา</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (10 items/page) -->
                <div x-show="adminFilteredRequests.length > 0" class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div class="text-slate-500 tabular-nums">
                        แสดง <strong class="text-slate-800" x-text="((adminEstockReqPage - 1) * adminEstockReqPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(adminEstockReqPage * adminEstockReqPerPage, adminFilteredRequests.length)"></strong>
                        จากทั้งหมด <strong class="text-slate-800" x-text="adminFilteredRequests.length"></strong> รายการ (หน้า <span x-text="adminEstockReqPage"></span> / <span x-text="adminEstockReqTotalPages"></span>)
                    </div>
                    <div x-show="adminEstockReqTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                        <button type="button" @click="if (adminEstockReqPage > 1) adminEstockReqPage--" :disabled="adminEstockReqPage <= 1"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ← ก่อนหน้า
                        </button>
                        <template x-for="p in adminEstockReqTotalPages" :key="'aerpage-' + p">
                            <button type="button" @click="adminEstockReqPage = p"
                                    :class="adminEstockReqPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                    class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                    x-text="p"></button>
                        </template>
                        <button type="button" @click="if (adminEstockReqPage < adminEstockReqTotalPages) adminEstockReqPage++" :disabled="adminEstockReqPage >= adminEstockReqTotalPages"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ถัดไป →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 2: คำขอเบิกและสถานะการอนุมัติ (Top Navbar — สำหรับผู้ใช้งานทั่วไป) -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'requests'" x-cloak class="space-y-6">

            <!-- Page Header Card (Framed with Clear Brand Accent) -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            คำขอเบิกและสถานะการอนุมัติ
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ติดตามสถานะคำขอเบิกวัสดุและบันทึกเวลา (Timestamp) ครบทุกขั้นตอน ตั้งแต่วันขอเบิก วันอนุมัติ จนถึงเวลาตัดสต็อก
                        </p>
                    </div>
                </div>
                <button type="button" @click="switchMode('frontend')"
                        class="px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 shadow-xs shrink-0">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>สร้างคำขอเบิกใหม่</span>
                </button>
            </div>

            <!-- Login Required Gate (When not authenticated) -->
            <div x-show="!authUser" x-cloak class="bg-white rounded-2xl border border-slate-200/90 p-8 sm:p-12 text-center space-y-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-[#0B3D8D] flex items-center justify-center text-xl mx-auto">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div class="space-y-1">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">กรุณาเข้าสู่ระบบเพื่อดูคำขอเบิกของคุณ</h2>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                        รายการคำขอเบิกวัสดุจะแสดงเฉพาะข้อมูลที่ผูกกับบัญชีพนักงานผู้กรอกแบบฟอร์ม เพื่อความปลอดภัยของข้อมูล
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

            <!-- Authenticated User's Own Requests & Pending Approvals -->
            <div x-show="authUser" x-cloak class="space-y-6">

            <!-- Sub-tab Switcher (Shown when user has approval permissions or pending approvals) -->
            <div x-show="canApproveAnyEstock || pendingMyApprovalRequests.length > 0" x-cloak
                 class="flex flex-wrap items-center gap-2 bg-white p-1.5 rounded-xl border border-slate-200/90 shadow-xs w-fit">
                <button type="button" @click="reqSubTab = 'mine'; myEstockReqPage = 1"
                        :class="reqSubTab === 'mine' ? 'bg-[#0B3D8D] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-lg text-xs font-semibold transition-all flex items-center gap-2">
                    <i class="fa-solid fa-file-lines text-[11px]"></i>
                    <span>คำขอเบิกของคุณ</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                          :class="reqSubTab === 'mine' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                          x-text="myEstockRequests.length"></span>
                </button>
                <button type="button" @click="reqSubTab = 'approvals'; myEstockReqPage = 1"
                        :class="reqSubTab === 'approvals' ? 'bg-[#0B3D8D] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-lg text-xs font-semibold transition-all flex items-center gap-2">
                    <i class="fa-solid fa-stamp text-[11px]"></i>
                    <span>รอฉันอนุมัติ</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                          :class="pendingMyApprovalRequests.length > 0 ? (reqSubTab === 'approvals' ? 'bg-[#FFB800] text-[#072457]' : 'bg-amber-100 text-amber-800') : (reqSubTab === 'approvals' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500')"
                          x-text="pendingMyApprovalRequests.length"></span>
                </button>
            </div>

            <!-- Semantic Color-Coded Status Summary Strip (Own Requests) -->
            <div x-show="reqSubTab === 'mine'" class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <button type="button" @click="reqHistoryStatusFilter = 'all'"
                        :class="reqHistoryStatusFilter === 'all' ? 'ring-2 ring-indigo-600/25 border-indigo-300 bg-indigo-50/40' : 'border-slate-200/90 hover:border-indigo-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-[#0B3D8D] px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-file-lines text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">คำขอเบิกของคุณทั้งหมด</div>
                            <div class="text-[10.5px] text-slate-400" x-text="authUser?.full_name || 'ผู้กรอกแบบฟอร์ม'"></div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-[#0B3D8D] tabular-nums shrink-0" x-text="myEstockRequests.length"></div>
                </button>
                <button type="button" @click="reqHistoryStatusFilter = (reqHistoryStatusFilter === 'pending' ? 'all' : 'pending')"
                        :class="reqHistoryStatusFilter === 'pending' ? 'ring-2 ring-amber-500/30 border-amber-300 bg-amber-50/60' : 'border-slate-200/90 hover:border-amber-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-amber-500 px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">กำลังดำเนินการ (ขั้น 1–3)</div>
                            <div class="text-[10.5px] text-amber-600/90">รอพิจารณา / จัดเตรียมของ</div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-amber-600 tabular-nums shrink-0" x-text="myPendingRequestsCount"></div>
                </button>
                <button type="button" @click="reqHistoryStatusFilter = (reqHistoryStatusFilter === 'อนุมัติเรียบร้อย' ? 'all' : 'อนุมัติเรียบร้อย')"
                        :class="reqHistoryStatusFilter === 'อนุมัติเรียบร้อย' ? 'ring-2 ring-emerald-500/30 border-emerald-300 bg-emerald-50/60' : 'border-slate-200/90 hover:border-emerald-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-emerald-500 px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">อนุมัติครบ 4 ขั้น</div>
                            <div class="text-[10.5px] text-emerald-600/90">ตัดสต็อกเรียบร้อยแล้ว</div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-emerald-600 tabular-nums shrink-0" x-text="myCompletedRequestsCount"></div>
                </button>
            </div>

            <!-- REQUEST HISTORY & TIMESTAMP TRACKING TABLE (With Filters) -->
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900" x-text="reqSubTab === 'approvals' ? 'รายการคำขอเบิกวัสดุที่รอคุณอนุมัติ' : 'รายการคำขอเบิกวัสดุของคุณ'"></h2>
                        <p class="text-xs text-slate-500 mt-0.5">แสดง <strong class="text-slate-800 tabular-nums" x-text="filteredMyRequests.length"></strong> จาก <span x-text="activeUserRequestsBase.length"></span> รายการ</p>
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <select x-model="reqHistoryStatusFilter"
                                class="clean-select h-8 px-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:bg-white focus:border-indigo-500">
                            <option value="all">ทุกสถานะ</option>
                            <option value="pending">กำลังดำเนินการ (ยังไม่ครบ 4 ขั้น)</option>
                            <option value="รอหัวหน้าอนุมัติ">รอหัวหน้าอนุมัติ (ขั้น 2)</option>
                            <option value="หัวหน้าอนุมัติแล้ว">หัวหน้าอนุมัติแล้ว (ขั้น 3)</option>
                            <option value="เตรียมของเสร็จแล้ว">เตรียมของเสร็จแล้ว (ขั้น 4)</option>
                            <option value="อนุมัติเรียบร้อย">อนุมัติเรียบร้อย (ตัดสต็อกแล้ว)</option>
                        </select>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-2.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" x-model="reqHistorySearch" placeholder="ค้นหาเลขที่ / รายการวัสดุ..."
                                   class="h-8 pl-7 pr-3 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder:text-slate-400 w-44 focus:outline-none focus:bg-white focus:border-indigo-500">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4 w-[14%]">เลขที่คำขอ / วันรับของ</th>
                                <th class="py-3 px-4 w-[17%]">ฝ่าย / ผู้ขอเบิก</th>
                                <th class="py-3 px-4 w-[24%]">รายการที่ขอเบิก</th>
                                <th class="py-3 px-4 w-[21%]">บันทึกเวลา (Timestamp)</th>
                                <th class="py-3 px-4 w-[12%]">สถานะ / ขั้นตอน</th>
                                <th class="py-3 px-4 w-[12%] text-right">e-Signature</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="req in paginatedMyRequests" :key="req.id">
                                <tr class="hover:bg-slate-50/70 transition-colors align-top">
                                    <!-- เลขที่คำขอ + วันรับของ / Flag เบิกย้อนหลัง -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-mono font-semibold text-indigo-600" x-text="req.code"></div>
                                        <div x-show="req.isRetroactive" class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-semibold">
                                                <i class="fa-solid fa-clock-rotate-left text-[9px]"></i>
                                                <span>เบิกย้อนหลัง</span>
                                            </span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-1 tabular-nums">
                                            <span x-text="req.isRetroactive ? 'ใช้จริง:' : 'รับของ:'"></span>
                                            <span class="font-medium text-slate-700" x-text="formatThaiDateTime(req.actualUsedDate || req.neededDate)"></span>
                                        </div>
                                    </td>

                                    <!-- ฝ่าย / ผู้ขอเบิก -->
                                    <td class="py-3.5 px-4">
                                        <div class="font-medium text-slate-900 leading-snug" x-text="req.dept"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="req.requesterName"></div>
                                    </td>

                                    <!-- รายการที่ขอเบิก -->
                                    <td class="py-3.5 px-4">
                                        <div class="text-slate-800 font-medium leading-snug" x-text="req.itemsSummary"></div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 line-clamp-1" x-text="req.reason"></div>
                                    </td>

                                    <!-- บันทึกเวลา (Timestamp) แสดงเฉพาะรายการที่มีจริง ลดความรก -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="space-y-1 text-[11px] tabular-nums">
                                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                                <span class="text-slate-400">ขอเบิก</span>
                                                <span x-text="formatThaiDateTime(req.timestamps.requestedAt)"></span>
                                            </div>
                                            <template x-if="req.timestamps.stockCutAt">
                                                <div class="flex items-center justify-between gap-2 text-emerald-700 font-medium">
                                                    <span class="text-emerald-600/80">ตัดสต็อก</span>
                                                    <span x-text="formatThaiDateTime(req.timestamps.stockCutAt)"></span>
                                                </div>
                                            </template>
                                            <template x-if="!req.timestamps.stockCutAt && req.timestamps.approvedAt">
                                                <div class="flex items-center justify-between gap-2 text-slate-700">
                                                    <span class="text-slate-400">อนุมัติ</span>
                                                    <span x-text="formatThaiDateTime(req.timestamps.approvedAt)"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </td>

                                    <!-- สถานะ + ความคืบหน้า 4 ขั้น -->
                                    <td class="py-3.5 px-4 whitespace-nowrap space-y-1.5">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium"
                                              :class="getStatusBadgeClass(req.status)">
                                            <span class="w-1.5 h-1.5 rounded-full"
                                                  :class="req.approvalStep >= 4 ? 'bg-emerald-500' : (req.approvalStep >= 2 ? 'bg-blue-500' : 'bg-amber-500')"></span>
                                            <span x-text="req.status"></span>
                                        </span>
                                        <!-- 4-step mini progress dots -->
                                        <div class="flex items-center gap-1 pl-1">
                                            <template x-for="s in [1,2,3,4]" :key="s">
                                                <span class="h-1.5 w-4 rounded-full transition-colors"
                                                      :class="s <= req.approvalStep ? 'bg-indigo-600' : 'bg-slate-200'"></span>
                                            </template>
                                            <span class="text-[10px] text-slate-400 ml-1 tabular-nums" x-text="req.approvalStep + '/4'"></span>
                                        </div>

                                        <!-- Booth Return Status Badge (Memo ข้อ 6: แสดงสถานะคืนแยกทีละชิ้น) -->
                                        <template x-if="req.hasBoothItems">
                                            <div class="pt-0.5">
                                                <span x-show="req.returnStatus === 'คืนแล้ว'"
                                                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-medium">
                                                    <i class="fa-solid fa-check-double text-[9px]"></i>
                                                    <span x-text="'คืนครบแล้ว (' + req.boothReturnedCount + '/' + req.boothTotalCount + ')'"></span>
                                                </span>
                                                <span x-show="req.returnStatus !== 'คืนแล้ว'"
                                                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-medium tabular-nums">
                                                    <i class="fa-solid fa-rotate-left text-[9px]"></i>
                                                    <span x-text="'รอคืน (' + req.boothReturnedCount + '/' + req.boothTotalCount + ' ชิ้น)'"></span>
                                                </span>
                                            </div>
                                        </template>
                                    </td>

                                    <!-- ดำเนินการ: ปุ่มดูแบบฟอร์ม + เปิด Modal ลงนามขั้นถัดไป + ปุ่มเซ็นรับคืนอุปกรณ์ออกบูธ -->
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="flex flex-col items-end gap-1.5">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a :href="'{{ url('/estock/requests') }}/' + req.id + '/form'" target="_blank" title="ดูแบบฟอร์มใบขอเบิก (A4)"
                                                   class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-medium transition-colors inline-flex items-center gap-1">
                                                    <i class="fa-regular fa-file-lines text-[10px] text-[#0B3D8D]"></i>
                                                    <span>ดูแบบฟอร์ม</span>
                                                </a>
                                                <button type="button" @click="openSignModal(req)"
                                                        :class="req.approvalStep >= 4 ? 'border border-slate-300 bg-white hover:bg-slate-50 text-slate-700' : 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs'"
                                                        class="px-3 py-1.5 rounded-lg text-[11px] font-medium transition-colors inline-flex items-center gap-1.5">
                                                    <i class="fa-solid text-[10px]" :class="req.approvalStep >= 4 ? 'fa-eye' : 'fa-signature'"></i>
                                                    <span x-text="getNextActionLabel(req)"></span>
                                                </button>
                                            </div>

                                            <!-- ปุ่มเซ็นรับคืนออนไลน์ (แสดงเมื่ออนุมัติครบ 4 ขั้นแล้วและยังไม่ได้เซ็นคืน) -->
                                            <template x-if="req.hasBoothItems && req.approvalStep >= 4 && req.returnStatus !== 'คืนแล้ว'">
                                                <button type="button" @click="openReturnModal(req)"
                                                        class="px-3 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-[11px] font-medium transition-colors inline-flex items-center gap-1.5 shadow-xs">
                                                    <i class="fa-solid fa-tent-arrow-turn-left text-[10px]"></i>
                                                    <span>เซ็นรับคืนออนไลน์</span>
                                                </button>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredMyRequests.length === 0">
                                <td colspan="6" class="py-10 text-center text-slate-400 text-xs">
                                    ยังไม่มีรายการคำขอเบิกวัสดุของคุณในระบบ
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (10 items/page) -->
                <div x-show="filteredMyRequests.length > 0" class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div class="text-slate-500 tabular-nums">
                        แสดง <strong class="text-slate-800" x-text="((myEstockReqPage - 1) * myEstockReqPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(myEstockReqPage * myEstockReqPerPage, filteredMyRequests.length)"></strong>
                        จากทั้งหมด <strong class="text-slate-800" x-text="filteredMyRequests.length"></strong> รายการ (หน้า <span x-text="myEstockReqPage"></span> / <span x-text="myEstockReqTotalPages"></span>)
                    </div>
                    <div x-show="myEstockReqTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                        <button type="button" @click="if (myEstockReqPage > 1) myEstockReqPage--" :disabled="myEstockReqPage <= 1"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ← ก่อนหน้า
                        </button>
                        <template x-for="p in myEstockReqTotalPages" :key="'myerpage-' + p">
                            <button type="button" @click="myEstockReqPage = p"
                                    :class="myEstockReqPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                    class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                    x-text="p"></button>
                        </template>
                        <button type="button" @click="if (myEstockReqPage < myEstockReqTotalPages) myEstockReqPage++" :disabled="myEstockReqPage >= myEstockReqTotalPages"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ถัดไป →
                        </button>
                    </div>
                </div>
            </div>
            </div>
        </div>


        <!-- ===================================================================== -->
        <!-- VIEW 2: สต็อกวัสดุ (BACKEND — การจัดการสต็อกวัสดุ)                     -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'backend'" x-cloak class="space-y-6">

            <!-- Page Header Card (Framed with Clear Brand Accent) -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            สต็อกวัสดุฝ่ายสื่อสารองค์กร
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            เพิ่ม ลบ แก้ไข รายการวัสดุ ปรับยอดสต็อก แนบรูปภาพ และติดตามสินค้ามีวันหมดอายุแบบเรียลไทม์
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" @click="switchMode('stock_categories')"
                            class="px-3.5 py-2.5 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-[#0B3D8D] text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-tags text-[11px]"></i>
                        <span>จัดการประเภทวัสดุ</span>
                    </button>
                    <button type="button" @click="openAddModal()"
                            class="px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>เพิ่มรายการวัสดุใหม่</span>
                    </button>
                </div>
            </div>

            <!-- Semantic Color-Coded Summary Metrics Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                <button type="button" @click="resetBackendFilters()"
                        :class="!hasActiveBackendFilters ? 'ring-2 ring-indigo-600/25 border-indigo-300 bg-indigo-50/40' : 'border-slate-200/90 hover:border-indigo-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-[#0B3D8D] px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-boxes-stacked text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">รายการทั้งหมด</div>
                            <div class="text-[10px] text-slate-400">ทุกหมวดหมู่</div>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-[#0B3D8D] tabular-nums shrink-0" x-text="inventory.length"></span>
                </button>
                <div class="bg-white rounded-xl border border-slate-200/90 border-l-4 border-l-sky-500 px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-sky-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-layer-group text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">ยอดคงเหลือรวม</div>
                            <div class="text-[10px] text-sky-600/90">พร้อมเบิกในคลัง</div>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-sky-700 tabular-nums shrink-0" x-text="totalStockCount.toLocaleString()"></span>
                </div>
                <button type="button" @click="stockStatusFilter = (stockStatusFilter === 'low' ? 'all' : 'low'); expiryFilter = 'all'"
                        :class="stockStatusFilter === 'low' ? 'ring-2 ring-amber-500/30 border-amber-300 bg-amber-50/60' : 'border-slate-200/90 hover:border-amber-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-amber-500 px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">คงเหลือน้อย (≤ 5)</div>
                            <div class="text-[10px] text-amber-600/90">ควรเติมสต็อก</div>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-amber-600 tabular-nums shrink-0" x-text="lowStockCount"></span>
                </button>
                <button type="button" @click="expiryFilter = (expiryFilter === 'expired' ? 'all' : 'expired'); stockStatusFilter = 'all'"
                        :class="expiryFilter === 'expired' ? 'ring-2 ring-rose-500/30 border-rose-300 bg-rose-50/60' : 'border-slate-200/90 hover:border-rose-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-rose-500 px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-regular fa-calendar-xmark text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">หมดอายุ</div>
                            <div class="text-[10px] text-rose-600/90">งดเบิกจ่าย</div>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-rose-600 tabular-nums shrink-0" x-text="expiredStockCount"></span>
                </button>
            </div>

            <!-- Inventory Table Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                <!-- Clean Consolidated Filter Toolbar -->
                <div class="px-4 py-3.5 border-b border-slate-200 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                    <!-- Left: Category Pills -->
                    <div class="flex flex-wrap items-center gap-1 text-xs">
                        <button @click="selectedCategory = 'all'"
                                :class="selectedCategory === 'all' ? 'bg-indigo-600 text-white font-medium' : 'text-slate-600 hover:bg-slate-100'"
                                class="px-3 py-1.5 rounded-lg transition-colors">
                            ทั้งหมด (<span x-text="inventory.length"></span>)
                        </button>
                        <template x-for="cat in categories" :key="'pill-' + cat.id">
                            <button type="button" @click="selectedCategory = cat.name"
                                    :class="selectedCategory === cat.name ? 'bg-indigo-600 text-white font-medium' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-3 py-1.5 rounded-lg transition-colors"
                                    x-text="cat.name"></button>
                        </template>
                    </div>

                    <!-- Right: Compact Search + Sort + Clear -->
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <div class="relative flex-1 sm:flex-none">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" x-model="searchQuery" placeholder="ค้นหาชื่อหรือรหัส..."
                                   class="h-8.5 py-1.5 pl-8 pr-3 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder:text-slate-400 w-full sm:w-52 focus:outline-none focus:bg-white focus:border-indigo-500">
                        </div>

                        <select x-model="sortBy"
                                class="clean-select h-8.5 py-1.5 pl-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:bg-white focus:border-indigo-500">
                            <option value="newest">เรียง: ล่าสุด</option>
                            <option value="stock_asc">สต็อก: น้อย → มาก</option>
                            <option value="stock_desc">สต็อก: มาก → น้อย</option>
                            <option value="name_asc">ชื่อ: ก–ฮ / A–Z</option>
                        </select>

                        <!-- View Mode Toggle: Table / Card -->
                        <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200/80" role="group" aria-label="รูปแบบการแสดงผล">
                            <button type="button" @click="setStockViewMode('table')" title="มุมมองตาราง"
                                    :class="stockViewMode === 'table' ? 'bg-white text-indigo-700 shadow-xs font-semibold' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-1 rounded-md text-xs inline-flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-table-list text-[11px]"></i>
                                <span class="hidden sm:inline">ตาราง</span>
                            </button>
                            <button type="button" @click="setStockViewMode('card')" title="มุมมองการ์ด"
                                    :class="stockViewMode === 'card' ? 'bg-white text-indigo-700 shadow-xs font-semibold' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-1 rounded-md text-xs inline-flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-grip text-[11px]"></i>
                                <span class="hidden sm:inline">การ์ด</span>
                            </button>
                        </div>

                        <button type="button" x-show="hasActiveBackendFilters" x-cloak @click="resetBackendFilters()"
                                class="h-8 px-2.5 rounded-lg text-rose-600 hover:bg-rose-50 font-medium transition-colors inline-flex items-center gap-1">
                            <i class="fa-solid fa-rotate-left text-[10px]"></i> ล้างตัวกรอง
                        </button>
                    </div>
                </div>

                <!-- Table View -->
                <div x-show="stockViewMode === 'table'" class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">รายการวัสดุ</th>
                                <th class="py-3 px-4">หมวดหมู่</th>
                                <th class="py-3 px-4">อายุการใช้งาน</th>
                                <th class="py-3 px-4 text-right">ต้นทุน/ชิ้น</th>
                                <th class="py-3 px-4 text-right">คงเหลือเรียลไทม์</th>
                                <th class="py-3 px-4">วันที่เพิ่มเข้าคลัง</th>
                                <th class="py-3 px-4 text-right">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="item in filteredInventory" :key="item.id">
                                <tr class="hover:bg-slate-50/70 transition-colors" :class="item.isExpired ? 'bg-rose-50/20' : ''">
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            <img :src="item.image" class="w-11 h-11 rounded-lg object-cover border border-slate-200 bg-slate-100 shrink-0" alt="">
                                            <div class="min-w-0 max-w-sm">
                                                <div class="font-medium text-slate-900 text-xs sm:text-sm" x-text="item.name"></div>
                                                <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-1.5">
                                                    <span class="font-mono text-slate-400 whitespace-nowrap shrink-0" x-text="item.code"></span>
                                                    <span class="shrink-0">•</span>
                                                    <span class="truncate" x-text="item.desc"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-medium border"
                                              :class="getCategoryBadgeClass(item.category)" x-text="item.category"></span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <template x-if="item.isExpired">
                                            <div>
                                                <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-medium">หมดอายุแล้ว</span>
                                                <div class="text-[10px] text-rose-600 mt-0.5 tabular-nums" x-text="item.expiryDate"></div>
                                            </div>
                                        </template>
                                        <template x-if="!item.isExpired && item.expiryDate">
                                            <span class="text-slate-600 tabular-nums" x-text="'ถึง ' + item.expiryDate"></span>
                                        </template>
                                        <template x-if="!item.expiryDate">
                                            <span class="text-slate-400">ไม่มีวันหมดอายุ</span>
                                        </template>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap tabular-nums">
                                        <div class="font-medium text-slate-800" x-text="formatBaht(item.unitCost)"></div>
                                        <div class="text-[10px] text-slate-400" x-text="'รวม ' + formatBaht(item.stock * item.unitCost)"></div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap tabular-nums">
                                        <span class="text-sm font-semibold" :class="item.stock <= 5 ? 'text-amber-600' : 'text-slate-900'" x-text="item.stock.toLocaleString()"></span>
                                        <span class="text-slate-500 ml-0.5" x-text="item.unit"></span>
                                    </td>
                                    <td class="py-3.5 px-4 text-[11px] text-slate-500 tabular-nums whitespace-nowrap" x-text="formatThaiDateTime(item.addedAt)"></td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                        <button @click="openAdjustModal(item)"
                                                class="px-2.5 py-1.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-medium transition-colors">
                                            เพิ่ม/ลดสต็อก
                                        </button>
                                        <button @click="openEditModal(item)" title="แก้ไข"
                                                class="p-1.5 rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <button @click="deleteItem(item.id)" title="ลบ"
                                                class="p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredInventory.length === 0">
                                <td colspan="7" class="py-10 text-center text-slate-400 text-xs">
                                    ไม่พบรายการวัสดุที่ตรงกับตัวกรอง —
                                    <button type="button" @click="resetBackendFilters()" class="text-indigo-600 hover:underline font-medium">ล้างตัวกรองทั้งหมด</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Card Grid View -->
                <div x-show="stockViewMode === 'card'" x-cloak class="p-4 sm:p-5">
                    <div x-show="filteredInventory.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <template x-for="item in filteredInventory" :key="item.id">
                            <div class="group rounded-xl border border-slate-200/90 bg-white overflow-hidden flex flex-col hover:border-indigo-300 hover:shadow-md transition-all"
                                 :class="item.isExpired ? 'bg-rose-50/20 border-rose-200/80' : ''">
                                <!-- Image & Top Badges -->
                                <div class="relative h-40 bg-slate-100 overflow-hidden">
                                    <img :src="item.image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="">
                                    <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                                        <span x-show="item.isExpired" class="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-semibold shadow-sm">
                                            หมดอายุแล้ว
                                        </span>
                                        <span x-show="!item.isExpired && item.stock <= 5" class="px-2 py-0.5 rounded-md bg-amber-500 text-white text-[10px] font-semibold shadow-sm">
                                            สต็อกต่ำ
                                        </span>
                                    </div>
                                    <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md text-[10px] font-medium border bg-white/95 backdrop-blur-xs shadow-xs"
                                          :class="getCategoryBadgeClass(item.category)" x-text="item.category"></span>
                                </div>

                                <!-- Card Body -->
                                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                    <div>
                                        <div class="font-mono text-[11px] text-slate-400" x-text="item.code"></div>
                                        <div class="font-semibold text-sm text-slate-900 mt-0.5 line-clamp-2 leading-snug" x-text="item.name"></div>
                                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2" x-text="item.desc || '—'"></p>
                                    </div>

                                    <div class="space-y-2.5 pt-2.5 border-t border-slate-100 text-xs">
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500 text-[11px]">คงเหลือเรียลไทม์</span>
                                            <span class="tabular-nums font-bold text-sm" :class="item.stock <= 5 ? 'text-amber-600' : 'text-slate-900'">
                                                <span x-text="item.stock.toLocaleString()"></span>
                                                <span class="text-xs font-medium text-slate-500 ml-0.5" x-text="item.unit"></span>
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between text-[11px]">
                                            <span class="text-slate-500">อายุการใช้งาน</span>
                                            <span :class="item.isExpired ? 'text-rose-600 font-semibold' : 'text-slate-600'" class="tabular-nums"
                                                  x-text="item.expiryDate ? (item.isExpired ? 'หมดอายุ ' + item.expiryDate : 'ถึง ' + item.expiryDate) : 'ไม่มีวันหมดอายุ'"></span>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-1.5 pt-1">
                                            <button type="button" @click="openAdjustModal(item)"
                                                    class="flex-1 py-1.5 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-medium transition-colors">
                                                เพิ่ม/ลดสต็อก
                                            </button>
                                            <button type="button" @click="openEditModal(item)" title="แก้ไข"
                                                    class="w-8 h-8 rounded-lg border border-slate-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50 flex items-center justify-center transition-colors shrink-0">
                                                <i class="fa-regular fa-pen-to-square text-xs"></i>
                                            </button>
                                            <button type="button" @click="deleteItem(item.id)" title="ลบ"
                                                    class="w-8 h-8 rounded-lg border border-slate-200 text-slate-400 hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200 flex items-center justify-center transition-colors shrink-0">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="filteredInventory.length === 0" class="py-10 text-center text-slate-400 text-xs">
                        ไม่พบรายการวัสดุที่ตรงกับตัวกรอง —
                        <button type="button" @click="resetBackendFilters()" class="text-indigo-600 hover:underline font-medium">ล้างตัวกรองทั้งหมด</button>
                    </div>
                </div>
            </div>

            <!-- STOCK MOVEMENT LOG -->
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">ประวัติการเคลื่อนไหวสต็อก (Stock Movement Log)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">บันทึกวันและเวลา (Timestamp) ทุกครั้งที่มีการเพิ่มสต็อกและตัดสต็อก</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <select x-model="logTypeFilter"
                                class="h-8 px-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:bg-white focus:border-indigo-500">
                            <option value="all">ทุกประเภท</option>
                            <option value="IN">เฉพาะเพิ่มสต็อก (+)</option>
                            <option value="OUT">เฉพาะตัดสต็อก (-)</option>
                        </select>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-2.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" x-model="logSearchQuery" placeholder="ค้นหารายการ / หมายเหตุ..."
                                   class="h-8 pl-7 pr-3 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder:text-slate-400 w-44 focus:outline-none focus:bg-white focus:border-indigo-500">
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">วันและเวลา (Timestamp)</th>
                                <th class="py-3 px-4">รายการวัสดุ</th>
                                <th class="py-3 px-4">ประเภท</th>
                                <th class="py-3 px-4 text-right">จำนวน</th>
                                <th class="py-3 px-4 text-right">คงเหลือหลังปรับ</th>
                                <th class="py-3 px-4">หมายเหตุ</th>
                                <th class="py-3 px-4">ผู้บันทึก</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="log in paginatedStockLogs" :key="log.id">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4 text-[11px] text-slate-600 tabular-nums whitespace-nowrap" x-text="formatThaiDateTime(log.timestamp)"></td>
                                    <td class="py-3 px-4 font-medium text-slate-900" x-text="log.itemName"></td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-medium"
                                              :class="log.type === 'IN' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                              x-text="log.type === 'IN' ? 'เพิ่มสต็อก' : 'ตัดสต็อก'"></span>
                                    </td>
                                    <td class="py-3 px-4 text-right font-semibold tabular-nums whitespace-nowrap"
                                        :class="log.type === 'IN' ? 'text-emerald-700' : 'text-rose-700'"
                                        x-text="(log.type === 'IN' ? '+' : '-') + log.qty.toLocaleString() + ' ' + log.unit"></td>
                                    <td class="py-3 px-4 text-right font-medium text-slate-800 tabular-nums whitespace-nowrap"
                                        x-text="log.balance.toLocaleString() + ' ' + log.unit"></td>
                                    <td class="py-3 px-4 text-slate-600" x-text="log.note"></td>
                                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap" x-text="log.recordedBy"></td>
                                </tr>
                            </template>
                            <tr x-show="filteredStockLogs.length === 0">
                                <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                    ไม่พบประวัติการเคลื่อนไหวที่ตรงกับตัวกรอง
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (10 items/page) -->
                <div x-show="filteredStockLogs.length > 0" class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div class="text-slate-500 tabular-nums">
                        แสดง <strong class="text-slate-800" x-text="((stockLogPage - 1) * stockLogPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(stockLogPage * stockLogPerPage, filteredStockLogs.length)"></strong>
                        จากทั้งหมด <strong class="text-slate-800" x-text="filteredStockLogs.length"></strong> รายการ (หน้า <span x-text="stockLogPage"></span> / <span x-text="stockLogTotalPages"></span>)
                    </div>
                    <div x-show="stockLogTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                        <button type="button" @click="if (stockLogPage > 1) stockLogPage--" :disabled="stockLogPage <= 1"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ← ก่อนหน้า
                        </button>
                        <template x-for="p in stockLogTotalPages" :key="'slpage-' + p">
                            <button type="button" @click="stockLogPage = p"
                                    :class="stockLogPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                    class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                    x-text="p"></button>
                        </template>
                        <button type="button" @click="if (stockLogPage < stockLogTotalPages) stockLogPage++" :disabled="stockLogPage >= stockLogTotalPages"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ถัดไป →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 3: งบประมาณและต้นทุน (BUDGET & COST TRACKING — Memo ข้อ 7)       -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'budget'" x-cloak class="space-y-6">

            <!-- Page Header Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            งบประมาณและต้นทุนวัสดุ (Budget &amp; Cost Tracking)
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            ติดตามต้นทุนต่อชิ้น มูลค่าคงคลัง และสรุปค่าใช้จ่ายจริงแยกตามฝ่าย/แผนกและกิจกรรม สำหรับส่งฝ่ายบัญชีและผู้บริหาร
                        </p>
                    </div>
                </div>
                <a :href="'{{ route('estock.budget.report') }}?dept=' + encodeURIComponent(budgetDeptFilter) + '&status=' + encodeURIComponent(budgetStatusFilter)"
                   target="_blank"
                   class="px-4 py-2.5 rounded-lg bg-[#0B3D8D] hover:bg-[#082E6B] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center gap-2 shadow-xs shrink-0">
                    <i class="fa-solid fa-file-invoice text-xs"></i>
                    <span>ออกเอกสารรายงานมาตรฐาน (PDF / พิมพ์)</span>
                </a>
            </div>

            <!-- 4 Semantic Color-Coded Budget KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="bg-white rounded-xl border border-slate-200/90 border-l-4 border-l-[#0B3D8D] px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-vault text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">มูลค่าสต็อกคงคลัง</div>
                            <div class="text-[10px] text-slate-400">เฉพาะวัสดุพร้อมใช้</div>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-[#0B3D8D] tabular-nums shrink-0" x-text="formatBaht(budgetSummary.inventoryTotalValue)"></div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/90 border-l-4 border-l-emerald-500 px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">ค่าใช้จ่ายจริง</div>
                            <div class="text-[10px] text-emerald-600/90">อนุมัติครบ 4 ขั้นแล้ว</div>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-emerald-600 tabular-nums shrink-0" x-text="formatBaht(budgetSummary.approvedSpentTotal)"></div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/90 border-l-4 border-l-amber-500 px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">งบรอพิจารณาอนุมัติ</div>
                            <div class="text-[10px] text-amber-600/90">อยู่ระหว่างขั้น 1–3</div>
                        </div>
                    </div>
                    <div class="text-lg font-bold text-amber-600 tabular-nums shrink-0" x-text="formatBaht(budgetSummary.pendingEstimatedTotal)"></div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/90 border-l-4 border-l-sky-500 px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-sky-500 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-building text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">ฝ่ายที่เบิกใช้งาน</div>
                            <div class="text-[10px] text-sky-600/90">แยกตามศูนย์ต้นทุน</div>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-sky-700 tabular-nums shrink-0" x-text="budgetSummary.activeDeptCount + ' ฝ่าย'"></div>
                </div>
            </div>

            <!-- 2-Column Breakdown: Department Cost + Category Stock Value -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Left 7 cols: Cost by Department -->
                <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">สรุปงบประมาณแยกตามฝ่าย / แผนก</h2>
                            <p class="text-[11px] text-slate-500 mt-0.5">เปรียบเทียบค่าใช้จ่ายจริง (ตัดสต็อกแล้ว) และงบที่อยู่ระหว่างรออนุมัติ</p>
                        </div>
                        <span class="text-xs font-bold text-[#0B3D8D] tabular-nums" x-text="'รวม ' + formatBaht(budgetSummary.grandRequestTotal)"></span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">ฝ่าย / แผนก</th>
                                    <th class="py-3 px-3 text-center">ใบเบิก</th>
                                    <th class="py-3 px-4 text-right">ใช้จ่ายจริง</th>
                                    <th class="py-3 px-4 text-right">รออนุมัติ</th>
                                    <th class="py-3 px-4 text-right">สัดส่วน</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="d in budgetSummary.byDepartment" :key="d.dept">
                                    <tr class="hover:bg-slate-50/70 cursor-pointer" @click="budgetDeptFilter = (budgetDeptFilter === d.dept ? 'all' : d.dept)">
                                        <td class="py-3 px-4">
                                            <div class="font-semibold text-slate-900" x-text="d.dept"></div>
                                            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-1.5 overflow-hidden">
                                                <div class="bg-[#0B3D8D] h-1.5 rounded-full" :style="'width: ' + d.sharePct + '%'"></div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center tabular-nums text-slate-600" x-text="d.requestCount"></td>
                                        <td class="py-3 px-4 text-right font-semibold text-emerald-700 tabular-nums whitespace-nowrap" x-text="formatBaht(d.approvedCost)"></td>
                                        <td class="py-3 px-4 text-right font-medium text-amber-600 tabular-nums whitespace-nowrap" x-text="formatBaht(d.pendingCost)"></td>
                                        <td class="py-3 px-4 text-right font-semibold text-slate-700 tabular-nums whitespace-nowrap" x-text="d.sharePct + '%'"></td>
                                    </tr>
                                </template>
                                <tr x-show="budgetSummary.byDepartment.length === 0">
                                    <td colspan="5" class="py-8 text-center text-slate-400">ยังไม่มีข้อมูลการเบิกงบประมาณ</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right 5 cols: Value by 4 Categories -->
                <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                    <div class="px-5 py-4 border-b border-slate-200">
                        <h2 class="text-sm font-semibold text-slate-900">มูลค่าตามหมวดหมู่วัสดุ (4 หมวด)</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">มูลค่าสต็อกคงคลังเทียบกับยอดเบิกจ่ายจริง</p>
                    </div>
                    <div class="p-4 space-y-3">
                        <template x-for="cat in budgetSummary.byCategory" :key="cat.category">
                            <div class="p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border"
                                          :class="getCategoryBadgeClass(cat.category)" x-text="cat.category"></span>
                                    <span class="text-[11px] text-slate-500 tabular-nums" x-text="cat.itemCount + ' รายการ • ' + cat.stockQty.toLocaleString() + ' ชิ้น'"></span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 pt-1 text-xs">
                                    <div class="bg-white rounded-lg p-2.5 border border-slate-200/70">
                                        <div class="text-[10px] text-slate-400">มูลค่าคงคลัง</div>
                                        <div class="font-bold text-[#0B3D8D] tabular-nums mt-0.5" x-text="formatBaht(cat.inventoryValue)"></div>
                                    </div>
                                    <div class="bg-white rounded-lg p-2.5 border border-slate-200/70">
                                        <div class="text-[10px] text-slate-400">เบิกใช้จริงแล้ว</div>
                                        <div class="font-bold text-emerald-600 tabular-nums mt-0.5" x-text="formatBaht(cat.approvedSpentCost)"></div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Detailed Activity Cost Table (For Accounting & Management) -->
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">รายละเอียดค่าใช้จ่ายแยกตามกิจกรรม / ใบคำขอเบิก</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            แสดง <strong class="text-slate-800" x-text="filteredBudgetActivities.length"></strong> รายการ •
                            รวมมูลค่า <strong class="text-[#0B3D8D] tabular-nums" x-text="formatBaht(filteredBudgetActivitiesTotal)"></strong>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <select x-model="budgetDeptFilter"
                                class="clean-select h-8.5 py-1.5 pl-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:bg-white focus:border-indigo-500 max-w-[200px]">
                            <option value="all">ทุกฝ่าย / แผนก</option>
                            <template x-for="d in budgetSummary.byDepartment" :key="d.dept">
                                <option :value="d.dept" x-text="d.dept"></option>
                            </template>
                        </select>
                        <select x-model="budgetStatusFilter"
                                class="clean-select h-8.5 py-1.5 pl-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 focus:outline-none focus:bg-white focus:border-indigo-500">
                            <option value="all">ทุกสถานะ</option>
                            <option value="approved">อนุมัติแล้ว (ตัดสต็อก)</option>
                            <option value="pending">กำลังดำเนินการ</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">เลขที่ใบเบิก</th>
                                <th class="py-3 px-4">ฝ่าย / ผู้ขอเบิก</th>
                                <th class="py-3 px-4">กิจกรรม / เหตุผลและรายการวัสดุ</th>
                                <th class="py-3 px-4">ผู้อนุมัติ / วันและเวลาอนุมัติ</th>
                                <th class="py-3 px-4">สถานะ</th>
                                <th class="py-3 px-4 text-right">มูลค่ารวม (บาท)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="act in filteredBudgetActivities" :key="act.id">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-mono font-semibold text-indigo-600" x-text="act.code"></div>
                                        <div class="text-[10.5px] text-slate-400 mt-0.5 tabular-nums" x-text="'ขอเบิก: ' + formatThaiDateTime(act.requestedAt)"></div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-900" x-text="act.dept"></div>
                                        <div class="text-[11px] text-slate-500" x-text="act.requesterName"></div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-medium text-slate-900" x-text="act.reason"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="act.itemsSummary"></div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <template x-if="act.approverName">
                                            <div>
                                                <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                                                    <i class="fa-solid fa-user-check text-emerald-500 text-[10px]"></i>
                                                    <span x-text="act.approverName"></span>
                                                </div>
                                                <div class="text-[10.5px] text-slate-500 mt-0.5" x-text="act.approverRole"></div>
                                                <div class="text-[10.5px] text-emerald-700 font-medium tabular-nums mt-0.5" x-text="formatThaiDateTime(act.approvedAt)"></div>
                                            </div>
                                        </template>
                                        <template x-if="!act.approverName">
                                            <div class="text-[11px] text-slate-400">
                                                <div>ยังไม่มีผู้อนุมัติ</div>
                                                <div class="text-[10px] text-amber-600 mt-0.5">รอหัวหน้าฝ่ายพิจารณา (ขั้น 2)</div>
                                            </div>
                                        </template>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-medium"
                                              :class="getStatusBadgeClass(act.status)" x-text="act.status"></span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <span class="text-sm font-bold tabular-nums"
                                              :class="act.approvalStep >= 4 ? 'text-emerald-700' : 'text-amber-600'"
                                              x-text="formatBaht(act.totalCost)"></span>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredBudgetActivities.length === 0">
                                <td colspan="6" class="py-10 text-center text-slate-400">ไม่พบรายการที่ตรงกับตัวกรอง</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 4: ออกรายงานและส่งออกข้อมูล (REPORT & EXPORT — Memo ข้อ 8)         -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'reports'" x-cloak class="space-y-6">

            <!-- Framed Page Header Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-file-export"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            ออกรายงานและส่งออกข้อมูล (Report &amp; Export)
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            เลือกฟิลด์ที่จะแสดงด้วยตนเอง กำหนดช่วงวันที่ และส่งออกเป็น .xlsx, .pdf หรือ .csv พร้อมตั้งชื่อไฟล์ภาษาไทยอัตโนมัติ
                        </p>
                    </div>
                </div>

                <!-- Live Auto-Filename Preview Pill -->
                <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/90 text-xs self-start lg:self-auto shrink-0">
                    <i class="fa-regular fa-file-lines text-[#0B3D8D]"></i>
                    <span class="text-slate-500">ชื่อไฟล์อัตโนมัติ:</span>
                    <strong class="text-[#0B3D8D] font-semibold" x-text="autoReportFilename + '.xlsx'"></strong>
                </div>
            </div>

            <!-- 1. Select Report Dataset (3 Semantic Cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <button type="button" @click="reportType = 'requests'"
                        :class="reportType === 'requests' ? 'ring-2 ring-indigo-600/25 border-indigo-400 bg-indigo-50/40' : 'border-slate-200/90 hover:border-indigo-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-[#0B3D8D] px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-file-signature text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-900 truncate">รายงานคำขอเบิกวัสดุ</div>
                            <div class="text-[10.5px] text-slate-500 truncate">ใบเบิก • ผู้อนุมัติ • ต้นทุน</div>
                        </div>
                    </div>
                    <i x-show="reportType === 'requests'" class="fa-solid fa-circle-check text-[#0B3D8D] text-sm shrink-0"></i>
                </button>

                <button type="button" @click="reportType = 'inventory'"
                        :class="reportType === 'inventory' ? 'ring-2 ring-emerald-600/25 border-emerald-400 bg-emerald-50/40' : 'border-slate-200/90 hover:border-emerald-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-emerald-500 px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-boxes-stacked text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-900 truncate">รายงานสต็อกวัสดุคงคลัง</div>
                            <div class="text-[10.5px] text-slate-500 truncate">ยอดคงเหลือ • มูลค่า • วันหมดอายุ</div>
                        </div>
                    </div>
                    <i x-show="reportType === 'inventory'" class="fa-solid fa-circle-check text-emerald-600 text-sm shrink-0"></i>
                </button>

                <button type="button" @click="reportType = 'logs'"
                        :class="reportType === 'logs' ? 'ring-2 ring-amber-500/25 border-amber-400 bg-amber-50/40' : 'border-slate-200/90 hover:border-amber-300 bg-white'"
                        class="rounded-xl border border-l-4 border-l-amber-500 px-4 py-3.5 text-left transition-all flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-900 truncate">รายงานความเคลื่อนไหวสต็อก</div>
                            <div class="text-[10.5px] text-slate-500 truncate">เพิ่ม/ตัดสต็อก • ผู้บันทึก • เวลา</div>
                        </div>
                    </div>
                    <i x-show="reportType === 'logs'" class="fa-solid fa-circle-check text-amber-600 text-sm shrink-0"></i>
                </button>
            </div>

            <!-- 2. Report Configuration Card: Date Range + Filters + Custom Field Selector -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="p-5 space-y-5">

                    <!-- Date Range & Contextual Filters -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
                        <div class="lg:col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">ตั้งแต่วันที่</label>
                            <input type="date" x-model="reportDateFrom"
                                   class="w-full h-9.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 tabular-nums focus:outline-none focus:border-indigo-500">
                        </div>
                        <div class="lg:col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">ถึงวันที่</label>
                            <input type="date" x-model="reportDateTo"
                                   class="w-full h-9.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 tabular-nums focus:outline-none focus:border-indigo-500">
                        </div>

                        <!-- Quick Date Presets -->
                        <div class="lg:col-span-6 flex flex-wrap items-center gap-1.5 text-xs">
                            <span class="text-[11px] text-slate-400 mr-1">ช่วงเวลาด่วน:</span>
                            <button type="button" @click="applyDatePreset('this_month')"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-medium transition-colors">
                                เดือนนี้
                            </button>
                            <button type="button" @click="applyDatePreset('q4')"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-medium transition-colors">
                                ต.ค.–ธ.ค. (ไตรมาส 4)
                            </button>
                            <button type="button" @click="applyDatePreset('this_year')"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-medium transition-colors">
                                ทั้งปีนี้
                            </button>
                            <button type="button" @click="applyDatePreset('all')"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-rose-50 text-slate-500 hover:text-rose-600 font-medium transition-colors">
                                ล้างวันที่ (ทั้งหมด)
                            </button>
                        </div>
                    </div>

                    <!-- Extra Filters for Requests / Inventory -->
                    <div x-show="reportType === 'requests'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">กรองตามฝ่าย / แผนก</label>
                            <select x-model="reportDeptFilter"
                                    class="clean-select w-full h-9.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-indigo-500">
                                <option value="all">ทุกฝ่าย / แผนก</option>
                                <template x-for="d in departments" :key="d.id">
                                    <option :value="d.name" x-text="d.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">กรองตามสถานะคำขอ</label>
                            <select x-model="reportStatusFilter"
                                    class="clean-select w-full h-9.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-indigo-500">
                                <option value="all">ทุกสถานะ</option>
                                <option value="approved">เฉพาะอนุมัติครบ 4 ขั้นแล้ว</option>
                                <option value="pending">เฉพาะกำลังดำเนินการ (ขั้น 1–3)</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="reportType === 'inventory'" x-cloak class="max-w-sm pt-1">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">กรองตามหมวดหมู่วัสดุ</label>
                        <select x-model="reportCategoryFilter"
                                class="clean-select w-full h-9.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-indigo-500">
                            <option value="all">ทุกหมวดหมู่วัสดุ (4 หมวด)</option>
                            <option value="สื่อสิ่งพิมพ์">1. สื่อสิ่งพิมพ์</option>
                            <option value="ของที่ระลึก">2. ของที่ระลึก</option>
                            <option value="เอกสารสำนักงาน">3. เอกสารสำนักงาน</option>
                            <option value="อุปกรณ์ออกบูธ">4. อุปกรณ์ออกบูธ</option>
                        </select>
                    </div>

                    <!-- Field Selector (ให้ผู้ใช้เลือกฟิลด์ที่จะแสดงเอง) -->
                    <div class="pt-4 border-t border-slate-100 space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="text-xs font-semibold text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-sliders text-[#0B3D8D]"></i>
                                <span>เลือกฟิลด์ (คอลัมน์) ที่ต้องการแสดงในรายงาน</span>
                                <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10.5px] font-bold tabular-nums"
                                      x-text="currentSelectedFields.length + ' / ' + currentAvailableFields.length + ' ฟิลด์'"></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <button type="button" @click="selectAllReportFields()" class="text-indigo-600 hover:underline font-medium">เลือกทั้งหมด</button>
                                <span class="text-slate-300">|</span>
                                <button type="button" @click="resetDefaultReportFields()" class="text-slate-500 hover:text-slate-800">ค่ามาตรฐาน</button>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <template x-for="f in currentAvailableFields" :key="f.key">
                                <button type="button" @click="toggleReportField(f.key)"
                                        :class="isReportFieldSelected(f.key) ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] shadow-2xs' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'"
                                        class="px-3 py-1.5 rounded-lg border text-xs font-medium inline-flex items-center gap-1.5 transition-all">
                                    <i class="fa-solid text-[10px]" :class="isReportFieldSelected(f.key) ? 'fa-check text-[#FFB800]' : 'fa-plus text-slate-400'"></i>
                                    <span x-text="f.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Export Action Footer Bar -->
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-slate-600">
                        พบข้อมูลพร้อมส่งออก <strong class="text-slate-900 tabular-nums" x-text="reportPreviewRows.length"></strong> รายการ •
                        จำนวน <strong class="text-slate-900 tabular-nums" x-text="currentSelectedFields.length"></strong> คอลัมน์
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a :href="buildExportUrl('xlsx')"
                           class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold inline-flex items-center gap-2 shadow-xs transition-colors">
                            <i class="fa-solid fa-file-excel text-sm"></i>
                            <span>ส่งออก Excel (.xlsx)</span>
                        </a>
                        <a :href="buildExportUrl('csv')"
                           class="px-4 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold inline-flex items-center gap-2 shadow-xs transition-colors">
                            <i class="fa-solid fa-file-csv text-sm"></i>
                            <span>ส่งออก CSV (.csv)</span>
                        </a>
                        <a :href="buildExportUrl('pdf')" target="_blank"
                           class="px-4 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#082E6B] text-white text-xs font-semibold inline-flex items-center gap-2 shadow-xs transition-colors">
                            <i class="fa-solid fa-file-pdf text-sm text-[#FFB800]"></i>
                            <span>ส่งออก PDF (.pdf)</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Live A4 Portrait Document Preview -->
            <div class="bg-slate-200/70 rounded-2xl border border-slate-300/80 p-4 sm:p-7 overflow-x-auto">
                <div class="max-w-[210mm] mx-auto mb-3 flex items-center justify-between text-xs text-slate-600">
                    <span class="font-semibold flex items-center gap-1.5">
                        <i class="fa-regular fa-file-pdf text-[#0B3D8D]"></i>
                        <span>ตัวอย่างเอกสารรายงานขนาดมาตรฐาน A4 (Live A4 Preview)</span>
                    </span>
                    <span class="text-[11px] text-slate-500">210 × 297 mm (A4 Portrait)</span>
                </div>

                <!-- A4 Paper Sheet (210mm x 297mm min-height) -->
                <article class="bg-white w-[210mm] min-h-[297mm] mx-auto px-9 py-9 shadow-xl border border-slate-300 text-[11px] text-slate-900 leading-relaxed flex flex-col justify-between">
                    <div>
                        <!-- Corporate Letterhead & Document Control Box -->
                        <div class="border-b-2 border-[#072457] pb-3.5 mb-4 flex items-start justify-between gap-4">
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
                                    <div class="text-[11.5px] font-bold text-slate-900 mt-1"
                                         x-text="reportType === 'requests' ? 'รายงานคำขอเบิกและการใช้วัสดุฝ่ายสื่อสารองค์กร (Material Requisition Report)' : (reportType === 'inventory' ? 'รายงานสต็อกวัสดุและมูลค่าคงคลังฝ่ายสื่อสารองค์กร (Material Inventory Report)' : 'รายงานประวัติความเคลื่อนไหวสต็อกวัสดุ (Stock Movement Audit Log)')"></div>
                                </div>
                            </div>

                            <table class="border-collapse border border-slate-300 text-[10px] shrink-0">
                                <tbody>
                                    <tr>
                                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ชื่อไฟล์รายงาน</td>
                                        <td class="border border-slate-300 px-2.5 py-1 font-semibold text-[#0B3D8D]" x-text="autoReportFilename"></td>
                                    </tr>
                                    <tr>
                                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ผู้จัดทำ</td>
                                        <td class="border border-slate-300 px-2.5 py-1" x-text="currentUser.name"></td>
                                    </tr>
                                    <tr>
                                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">จำนวนข้อมูล</td>
                                        <td class="border border-slate-300 px-2.5 py-1 tabular-nums" x-text="reportPreviewRows.length + ' รายการ (' + reportPreviewColumns.length + ' ฟิลด์)'"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Scope Strip -->
                        <div class="bg-slate-50 border border-slate-300 px-3.5 py-2 mb-4 text-[10.5px] text-slate-700 flex items-center justify-between">
                            <span x-text="(reportDateFrom || reportDateTo) ? ('ช่วงวันที่: ' + (reportDateFrom ? formatThaiDateTime(reportDateFrom) : 'เริ่มต้น') + ' ถึง ' + (reportDateTo ? formatThaiDateTime(reportDateTo) : 'ปัจจุบัน')) : 'ช่วงวันที่: ข้อมูลทั้งหมดในระบบ'"></span>
                            <span class="font-semibold text-slate-600">หน่วยเงินตรา: THB (บาท)</span>
                        </div>

                        <!-- A4 Bordered Table -->
                        <table class="w-full border-collapse border border-slate-400 mb-6"
                               :class="reportPreviewColumns.length > 6 ? 'text-[9.5px]' : 'text-[10.5px]'">
                            <thead>
                                <tr class="bg-[#072457] text-white font-semibold">
                                    <th class="border border-[#072457] py-1.5 px-1.5 w-8 text-center">#</th>
                                    <template x-for="col in reportPreviewColumns" :key="col.key">
                                        <th class="border border-[#072457] py-1.5 px-2 text-left" x-text="col.label"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(row, rIdx) in reportPreviewRows" :key="rIdx">
                                    <tr>
                                        <td class="border border-slate-300 py-1.5 px-1.5 text-center text-slate-500 tabular-nums align-top" x-text="rIdx + 1"></td>
                                        <template x-for="col in reportPreviewColumns" :key="col.key">
                                            <td class="border border-slate-300 py-1.5 px-2 text-slate-800 align-top break-words"
                                                :class="col.numeric ? 'text-right font-semibold tabular-nums whitespace-nowrap' : ''"
                                                x-text="row[col.key]"></td>
                                        </template>
                                    </tr>
                                </template>
                                <tr x-show="reportPreviewRows.length === 0">
                                    <td :colspan="reportPreviewColumns.length + 1" class="border border-slate-300 py-8 text-center text-slate-400">
                                        ไม่พบข้อมูลในช่วงวันที่หรือตัวกรองที่เลือก
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Official 3-Column Sign-Off Block at Bottom of A4 Sheet -->
                    <div class="pt-3">
                        <div class="grid grid-cols-3 gap-4 text-[10px] text-center">
                            <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                                <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                                <div class="font-semibold text-slate-900" x-text="'( ' + (currentUser.name || 'เจ้าหน้าที่ฝ่าย CC') + ' )'"></div>
                                <div class="text-slate-600">ผู้จัดทำรายงาน (Prepared By)</div>
                            </div>
                            <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                                <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                                <div class="font-semibold text-slate-900" x-text="'( ' + (ccTeam.managerName || 'ผู้จัดการฝ่ายสื่อสารองค์กร') + ' )'"></div>
                                <div class="text-slate-600">ผู้ตรวจสอบและอนุมัติ (Approved By)</div>
                            </div>
                            <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                                <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                                <div class="font-semibold text-slate-900">( ................................................ )</div>
                                <div class="text-slate-600">ผู้รับรายงาน (Acknowledged By)</div>
                            </div>
                        </div>
                        <div class="mt-4 pt-2 border-t border-slate-200 flex items-center justify-between text-[9.5px] text-slate-400">
                            <span>เอกสารมาตรฐาน A4 จากระบบดิจิทัล Kumwell eStock (อ้างอิง CC26-IN-Memo-02)</span>
                            <span x-text="autoReportFilename"></span>
                        </div>
                    </div>
                </article>
            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- VIEW 5: ตั้งค่าสิทธิ์ผู้ใช้งาน (ROLE & PERMISSION — Memo ข้อ 9)       -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'permissions' && can('manage_permissions')" x-cloak class="space-y-6">

            <!-- Framed Page Header Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            ตั้งค่าสิทธิ์ผู้ใช้งานและบทบาท (Role &amp; Permission Management)
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            กำหนดสิทธิ์รายบุคคลหรือรายแผนกในฐานข้อมูล <strong>appkum_cc</strong> แยกจาก appkum_user เพื่อควบคุมเมนูและการลงนามตามผู้ Login จริง
                        </p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-indigo-50 border border-indigo-200 text-xs text-[#0B3D8D] font-semibold self-start lg:self-auto shrink-0">
                    <i class="fa-solid fa-shield-halved text-xs"></i>
                    <span x-text="'สิทธิ์ของคุณ: ' + rbac.current.roleName"></span>
                </div>
            </div>

            <!-- 2-Column Top: Assign Role Form (Left 5) + Active Assignments Table (Right 7) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                <!-- Left 5 Cols: Assign Role to Individual or Department -->
                <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-visible">
                    <div class="px-5 py-4 border-b border-slate-200">
                        <h2 class="text-sm font-semibold text-slate-900">กำหนดสิทธิ์รายบุคคล / รายแผนก</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">ดึงรายชื่อพนักงานและ 41 ฝ่ายจาก appkum_user มาผูกบทบาทใน appkum_cc</p>
                    </div>

                    <form @submit.prevent="saveRoleAssignment()" class="p-5 space-y-4 text-xs">
                        <!-- Target Type Segmented Switch -->
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">รูปแบบการกำหนดสิทธิ์</label>
                            <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-slate-100 border border-slate-200/80">
                                <button type="button" @click="rbacForm.targetType = 'employee'; rbacForm.targetKey = ''"
                                        :class="rbacForm.targetType === 'employee' ? 'bg-white text-[#0B3D8D] font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="py-2 rounded-lg transition-all inline-flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-user text-[11px]"></i>
                                    <span>รายบุคคล</span>
                                </button>
                                <button type="button" @click="rbacForm.targetType = 'department'; rbacForm.targetKey = ''"
                                        :class="rbacForm.targetType === 'department' ? 'bg-white text-[#0B3D8D] font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="py-2 rounded-lg transition-all inline-flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-building text-[11px]"></i>
                                    <span>รายแผนก / ฝ่าย</span>
                                </button>
                            </div>
                        </div>

                        <!-- Individual Employee Searchable Combobox (Single Box Type-to-Search — No emp_code exposed) -->
                        <div x-show="rbacForm.targetType === 'employee'" class="space-y-1.5 relative" @click.away="rbacEmpDropdownOpen = false">
                            <label class="block font-semibold text-slate-700">ค้นหาและเลือกพนักงาน *</label>
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text"
                                       x-model="rbacEmpSearch"
                                       @focus="rbacEmpDropdownOpen = true"
                                       @input="rbacEmpDropdownOpen = true; rbacForm.targetKey = ''"
                                       placeholder="พิมพ์ชื่อ-นามสกุล หรือฝ่าย เพื่อค้นหาและเลือก..."
                                       autocomplete="off"
                                       class="w-full h-10 pl-8 pr-9 rounded-lg border bg-white text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 transition-colors"
                                       :class="rbacForm.targetKey ? 'border-emerald-400 bg-emerald-50/30 font-medium' : 'border-slate-300'">
                                <button type="button" x-show="rbacEmpSearch || rbacForm.targetKey" x-cloak
                                        @click="rbacEmpSearch = ''; rbacForm.targetKey = ''; rbacEmpDropdownOpen = true"
                                        title="ล้างการค้นหา"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>

                            <!-- Live Autocomplete Dropdown List -->
                            <div x-show="rbacEmpDropdownOpen" x-cloak
                                 class="absolute left-0 right-0 mt-1 max-h-60 overflow-y-auto bg-white rounded-xl border border-slate-200 shadow-xl z-40 divide-y divide-slate-100">
                                <template x-for="emp in rbacFilteredEmployees" :key="emp.id">
                                    <button type="button"
                                            @click="rbacForm.targetKey = String(emp.id); rbacEmpSearch = emp.fullName; rbacEmpDropdownOpen = false"
                                            :class="rbacForm.targetKey === String(emp.id) ? 'bg-indigo-50/80' : 'hover:bg-slate-50'"
                                            class="w-full text-left px-3.5 py-2.5 flex items-center justify-between gap-2 transition-colors">
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold text-slate-900 truncate" x-text="emp.fullName"></div>
                                            <div class="text-[10.5px] text-slate-500 truncate" x-text="emp.deptName"></div>
                                        </div>
                                        <i x-show="rbacForm.targetKey === String(emp.id)" class="fa-solid fa-check text-emerald-600 text-xs shrink-0"></i>
                                    </button>
                                </template>
                                <div x-show="rbacFilteredEmployees.length === 0" class="py-5 px-3 text-center text-[11px] text-slate-400">
                                    ไม่พบรายชื่อพนักงานที่ตรงกับ "<span x-text="rbacEmpSearch"></span>"
                                </div>
                            </div>

                            <div x-show="rbacForm.targetKey" x-cloak class="text-[11px] text-emerald-700 flex items-center gap-1.5 pt-0.5">
                                <i class="fa-solid fa-circle-check text-[10px]"></i>
                                <span>เลือกพนักงานแล้ว: <strong x-text="rbacEmpSearch"></strong></span>
                            </div>
                        </div>

                        <!-- Department Selector -->
                        <div x-show="rbacForm.targetType === 'department'" x-cloak>
                            <label class="block font-semibold text-slate-700 mb-1.5">เลือกฝ่าย / แผนก *</label>
                            <select x-model="rbacForm.targetKey" :required="rbacForm.targetType === 'department'"
                                    class="clean-select w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-indigo-500">
                                <option value="">— เลือกฝ่าย / แผนก —</option>
                                <template x-for="d in departments" :key="d.id">
                                    <option :value="String(d.id)" x-text="d.name"></option>
                                </template>
                            </select>
                        </div>

                        <!-- Role Selector -->
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">บทบาทในระบบ Kumwell CC *</label>
                            <select x-model.number="rbacForm.roleId" required
                                    class="clean-select w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-indigo-500">
                                <option value="">— เลือกบทบาท —</option>
                                <template x-for="role in rbac.roles" :key="role.id">
                                    <option :value="role.id" x-text="role.name"></option>
                                </template>
                            </select>
                        </div>

                        <!-- Assigner Signature Section (Stored separately in appkum_cc.cc_user_signatures) -->
                        <div class="pt-3 border-t border-slate-100 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="font-bold text-slate-800 flex items-center gap-1.5">
                                    <i class="fa-solid fa-signature text-[#0B3D8D] text-xs"></i>
                                    <span>ลายเซ็นผู้กำหนดสิทธิ์ *</span>
                                </label>
                                <span class="text-[10px] text-slate-400">เก็บแยกใน appkum_cc</span>
                            </div>

                            <!-- Mode Selector Pills -->
                            <div class="grid gap-1 p-1 rounded-xl bg-slate-100 border border-slate-200"
                                 :class="rbac.mySignature ? 'grid-cols-3' : 'grid-cols-2'">
                                <button type="button" x-show="rbac.mySignature" x-cloak
                                        @click="rbacSigMode = 'saved'"
                                        :class="rbacSigMode === 'saved' ? 'bg-white text-[#0B3D8D] font-bold shadow-2xs' : 'text-slate-600 hover:text-slate-800'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] transition-all">
                                    ใช้ลายเซ็นเดิม
                                </button>
                                <button type="button" @click="rbacSigMode = 'upload'"
                                        :class="rbacSigMode === 'upload' ? 'bg-white text-[#0B3D8D] font-bold shadow-2xs' : 'text-slate-600 hover:text-slate-800'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] transition-all">
                                    <i class="fa-solid fa-upload mr-1 text-[10px]"></i>อัปโหลดไฟล์
                                </button>
                                <button type="button" @click="rbacSigMode = 'draw'; $nextTick(() => initRbacSigPad())"
                                        :class="rbacSigMode === 'draw' ? 'bg-white text-[#0B3D8D] font-bold shadow-2xs' : 'text-slate-600 hover:text-slate-800'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] transition-all">
                                    <i class="fa-solid fa-pen-nib mr-1 text-[10px]"></i>เซ็นใหม่
                                </button>
                            </div>

                            <!-- Mode 1: Saved Signature Preview -->
                            <div x-show="rbacSigMode === 'saved' && rbac.mySignature" x-cloak
                                 class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-1.5">
                                <div class="flex items-center justify-between text-[10.5px] text-emerald-800 font-semibold">
                                    <span><i class="fa-solid fa-circle-check mr-1"></i>ลายเซ็นที่บันทึกไว้ในระบบ</span>
                                    <span class="text-slate-500 font-normal" x-text="rbac.mySignature?.signatureType === 'upload' ? 'ไฟล์อัปโหลด' : 'วาดบนหน้าจอ'"></span>
                                </div>
                                <div class="bg-white rounded-lg border border-emerald-200/80 p-2 flex items-center justify-center h-20">
                                    <img :src="rbac.mySignature?.signatureData" alt="ลายเซ็นที่บันทึกไว้" class="max-h-16 max-w-full object-contain">
                                </div>
                            </div>

                            <!-- Mode 2: Upload Signature File (Preview directly inside the upload frame) -->
                            <div x-show="rbacSigMode === 'upload'" x-cloak>
                                <div class="relative rounded-xl border-2 border-dashed transition-colors overflow-hidden"
                                     :class="rbacSigFilePreview ? 'border-indigo-300 bg-white' : 'border-slate-300 hover:border-[#0B3D8D] bg-slate-50/70'">
                                    <label class="flex flex-col items-center justify-center p-4 min-h-[104px] cursor-pointer">
                                        <template x-if="!rbacSigFilePreview">
                                            <div class="flex flex-col items-center text-center">
                                                <i class="fa-solid fa-cloud-arrow-up text-lg text-[#0B3D8D] mb-1"></i>
                                                <span class="text-[11px] font-semibold text-slate-700">คลิกเพื่ออัปโหลดไฟล์รูปลายเซ็น</span>
                                                <span class="text-[10px] text-slate-400">รองรับ .png, .jpg, .webp (พื้นหลังโปร่งใสจะสวยที่สุด)</span>
                                            </div>
                                        </template>
                                        <template x-if="rbacSigFilePreview">
                                            <img :src="rbacSigFilePreview" alt="ตัวอย่างลายเซ็น" class="max-h-20 max-w-full object-contain">
                                        </template>
                                        <input type="file" accept=".png,.jpg,.jpeg,.webp" @change="handleRbacSigFile($event)" class="hidden">
                                    </label>
                                    <button type="button" x-show="rbacSigFilePreview" x-cloak @click.stop="clearRbacSigFile()" title="ลบไฟล์นี้"
                                            class="absolute top-2 right-2 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center shadow-xs transition-colors">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Mode 3: Draw New Signature -->
                            <div x-show="rbacSigMode === 'draw'" x-cloak class="space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500">ลากเมาส์หรือนิ้วเพื่อเซ็นชื่อด้านล่าง</span>
                                    <button type="button" @click="clearRbacSigPad()" class="text-rose-600 hover:underline font-semibold">ล้างลายเซ็น</button>
                                </div>
                                <div class="rounded-xl border-2 border-dashed border-indigo-300 bg-slate-50/60 overflow-hidden">
                                    <canvas id="rbacAssignSigCanvas" class="sig-canvas w-full h-24 block"></canvas>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#0B3D8D] hover:bg-[#082E6B] text-white font-semibold transition-colors inline-flex items-center justify-center gap-2 shadow-xs">
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>บันทึกการกำหนดสิทธิ์</span>
                        </button>
                    </form>
                </div>

                <!-- Right 7 Cols: Active Role Assignments List -->
                <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 bg-gradient-to-r from-[#0B3D8D] to-[#072457] text-white flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-sm shrink-0 shadow-xs">
                                <i class="fa-solid fa-users-gear"></i>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-sm font-bold text-white leading-tight">รายการสิทธิ์ที่กำหนดไว้ใน appkum_cc</h2>
                                <p class="text-[11px] text-slate-200/90 mt-0.5 truncate">ลำดับความสำคัญ: สิทธิ์รายบุคคล → สิทธิ์รายแผนก → หัวหน้าฝ่ายอัตโนมัติ → พนักงานทั่วไป</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#FFB800] text-[#072457] text-xs font-bold tabular-nums shrink-0 shadow-xs"
                              x-text="rbac.assignments.length + ' รายการ'"></span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">ประเภท</th>
                                    <th class="py-3 px-4">พนักงาน / แผนก</th>
                                    <th class="py-3 px-4">บทบาท (Role)</th>
                                    <th class="py-3 px-4">ผู้กำหนดสิทธิ์</th>
                                    <th class="py-3 px-4 text-right">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="a in paginatedRbacAssignments" :key="a.id">
                                    <tr @click="selectAssignmentForEdit(a)" title="คลิกเพื่อเลือกรายชื่อนี้ไปแก้ไขหรือลงลายเซ็นด้านซ้าย"
                                        :class="selectedRbacAssignmentId === a.id ? 'bg-indigo-50/80 ring-1 ring-inset ring-indigo-300' : 'hover:bg-indigo-50/40'"
                                        class="cursor-pointer transition-colors">
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-md text-[10.5px] font-semibold border"
                                                  :class="a.targetType === 'employee' ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-amber-50 text-amber-700 border-amber-200'"
                                                  x-text="a.targetType === 'employee' ? 'รายบุคคล' : 'รายแผนก'"></span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="font-semibold text-slate-900" x-text="a.targetLabel"></div>
                                        </td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-800" x-text="a.roleName"></span>
                                        </td>
                                        <td class="py-3 px-4 text-[11px] text-slate-500">
                                            <div class="font-medium text-slate-700" x-text="a.assignedBy"></div>
                                            <div class="text-[10px] text-slate-400 tabular-nums" x-text="formatThaiDateTime(a.updatedAt)"></div>
                                            <div x-show="a.assignedSignature" x-cloak class="mt-1.5">
                                                <img :src="a.assignedSignature" alt="ลายเซ็นผู้กำหนดสิทธิ์"
                                                     class="h-7 max-w-[115px] object-contain bg-white border border-slate-200 rounded px-1.5 py-0.5">
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap">
                                            <button type="button" @click.stop="deleteRoleAssignment(a)" title="ยกเลิกสิทธิ์"
                                                    class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold shadow-xs transition-colors">
                                                ลบ
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination Footer (5 items/page) -->
                    <div x-show="rbac.assignments.length > 0" class="px-5 py-3 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                        <div class="text-slate-500 tabular-nums">
                            แสดง <strong class="text-slate-800" x-text="((rbacAssignPage - 1) * rbacAssignPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(rbacAssignPage * rbacAssignPerPage, rbac.assignments.length)"></strong>
                            จากทั้งหมด <strong class="text-slate-800" x-text="rbac.assignments.length"></strong> รายการ (หน้า <span x-text="rbacAssignPage"></span> / <span x-text="rbacAssignTotalPages"></span>)
                        </div>
                        <div x-show="rbacAssignTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                            <button type="button" @click="if (rbacAssignPage > 1) rbacAssignPage--" :disabled="rbacAssignPage <= 1"
                                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                                ← ก่อนหน้า
                            </button>
                            <template x-for="p in rbacAssignTotalPages" :key="'rapage-' + p">
                                <button type="button" @click="rbacAssignPage = p"
                                        :class="rbacAssignPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                        class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                        x-text="p"></button>
                            </template>
                            <button type="button" @click="if (rbacAssignPage < rbacAssignTotalPages) rbacAssignPage++" :disabled="rbacAssignPage >= rbacAssignTotalPages"
                                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                                ถัดไป →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Permission Matrix Card (Locked by default — Click "แก้ไขสิทธิ์บทบาท" to modify) -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">ตารางกำหนดสิทธิ์แยกตามบทบาท (Role Permission Matrix)</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5"
                           x-text="isEditingRoleMatrix ? 'กำลังอยู่ในโหมดแก้ไขสิทธิ์ — ติ๊กเปิด/ปิดสิทธิ์ที่ต้องการแล้วกด บันทึกการเปลี่ยนแปลง' : 'ล็อกเพื่อป้องกันการกดผิด — กดปุ่ม แก้ไขสิทธิ์บทบาท ด้านขวาเมื่อต้องการปรับเปลี่ยน'"></p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                        <button type="button" x-show="!isEditingRoleMatrix" @click="startEditRoleMatrix()"
                                class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                            <span>แก้ไขสิทธิ์บทบาท</span>
                        </button>
                        <template x-if="isEditingRoleMatrix">
                            <div class="flex items-center gap-2">
                                <button type="button" @click="cancelEditRoleMatrix()" :disabled="isSavingRoleMatrix"
                                        class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                                    ยกเลิก
                                </button>
                                <button type="button" @click="saveRoleMatrixChanges()" :disabled="isSavingRoleMatrix"
                                        class="px-4 py-2 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] disabled:bg-slate-300 text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                                    <i class="fa-solid" :class="isSavingRoleMatrix ? 'fa-spinner fa-spin' : 'fa-floppy-disk'"></i>
                                    <span x-text="isSavingRoleMatrix ? 'กำลังบันทึก...' : 'บันทึกการเปลี่ยนแปลง'"></span>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
                <div x-show="isEditingRoleMatrix" x-cloak class="px-5 py-2.5 bg-amber-50 border-b border-amber-200 text-amber-900 text-[11.5px] font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-unlock text-amber-600"></i>
                    <span>ปลดล็อกโหมดแก้ไขแล้ว — สามารถติ๊กเปิด/ปิดสิทธิ์ของแต่ละบทบาทได้ (สิทธิ์ผู้ดูแลระบบถูกล็อกถาวรเพื่อความปลอดภัย)</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">สิทธิ์การใช้งาน (Permission)</th>
                                <template x-for="role in rbac.roles" :key="role.id">
                                    <th class="py-3 px-3 text-center whitespace-nowrap" x-text="role.name.split(' (')[0]"></th>
                                </template>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="perm in rbac.permissionCatalog" :key="perm.key">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4 font-medium text-slate-800" x-text="perm.label"></td>
                                    <template x-for="role in rbac.roles" :key="role.id + '-' + perm.key">
                                        <td class="py-3 px-3 text-center">
                                            <input type="checkbox"
                                                   :checked="isRoleMatrixPermChecked(role, perm.key)"
                                                   :disabled="!isEditingRoleMatrix || role.slug === 'super_admin'"
                                                   @change="toggleRoleMatrixDraft(role, perm.key)"
                                                   class="w-4 h-4 rounded border-slate-300 text-[#0B3D8D] focus:ring-[#0B3D8D] disabled:opacity-55 disabled:cursor-not-allowed cursor-pointer">
                                        </td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RBAC Audit Log / Role Assignment History -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#0B3D8D] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">ประวัติการกำหนดสิทธิ์และแก้ไขบทบาท (Audit Log)</h3>
                            <p class="text-[11px] text-slate-500">บันทึกย้อนหลังทุกการเพิ่ม เปลี่ยนแปลง ยกเลิกสิทธิ์ และปรับปรุงสิทธิ์บทบาทใน appkum_cc</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select x-model="rbacLogActionFilter" @change="rbacLogPage = 1" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                            <option value="all">ทุกการดำเนินการ</option>
                            <option value="assign">กำหนดสิทธิ์ใหม่</option>
                            <option value="update">เปลี่ยนบทบาท</option>
                            <option value="update_signature">อัปเดตลายเซ็น</option>
                            <option value="revoke">ยกเลิกสิทธิ์</option>
                            <option value="role_permissions">แก้ไขสิทธิ์บทบาท</option>
                        </select>
                        <input type="text" x-model="rbacLogSearch" @input="rbacLogPage = 1" placeholder="ค้นหาชื่อ / แผนก / ผู้ดำเนินการ..."
                               class="h-9 px-3 rounded-lg border border-slate-200 text-xs w-48 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="py-3 px-4 whitespace-nowrap">วัน–เวลา</th>
                                <th class="py-3 px-4 whitespace-nowrap">การดำเนินการ</th>
                                <th class="py-3 px-4">เป้าหมาย (พนักงาน / แผนก / บทบาท)</th>
                                <th class="py-3 px-4">รายละเอียดการเปลี่ยนแปลง</th>
                                <th class="py-3 px-4 whitespace-nowrap">ผู้ดำเนินการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-if="filteredRbacLogs.length === 0">
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-400">ยังไม่มีประวัติการกำหนดสิทธิ์ตามเงื่อนไขที่เลือก</td>
                                </tr>
                            </template>
                            <template x-for="log in paginatedRbacLogs" :key="'rlog-' + log.id">
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4 whitespace-nowrap text-[11px] text-slate-500 tabular-nums" x-text="formatThaiDateTime(log.createdAt)"></td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold"
                                              :class="log.action === 'assign' ? 'bg-emerald-50 text-emerald-700' : (log.action === 'update' ? 'bg-indigo-50 text-[#0B3D8D]' : (log.action === 'update_signature' ? 'bg-sky-50 text-sky-700' : (log.action === 'revoke' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800')))"
                                              x-text="log.action === 'assign' ? 'กำหนดสิทธิ์ใหม่' : (log.action === 'update' ? 'เปลี่ยนบทบาท' : (log.action === 'update_signature' ? 'อัปเดตลายเซ็น' : (log.action === 'revoke' ? 'ยกเลิกสิทธิ์' : 'แก้ไขสิทธิ์บทบาท')))"></span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-2">
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold"
                                                  :class="log.targetType === 'employee' ? 'bg-slate-100 text-slate-600' : (log.targetType === 'department' ? 'bg-amber-50 text-amber-700' : 'bg-indigo-50 text-indigo-700')"
                                                  x-text="log.targetType === 'employee' ? 'รายบุคคล' : (log.targetType === 'department' ? 'รายแผนก' : 'บทบาท')"></span>
                                            <span class="font-semibold text-slate-900" x-text="log.targetLabel"></span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                            <template x-if="log.oldValue">
                                                <span class="text-slate-500 line-through" x-text="log.oldValue"></span>
                                            </template>
                                            <template x-if="log.oldValue">
                                                <i class="fa-solid fa-arrow-right text-[9px] text-slate-400"></i>
                                            </template>
                                            <span class="font-semibold"
                                                  :class="log.action === 'revoke' ? 'text-rose-600' : 'text-[#0B3D8D]'"
                                                  x-text="log.newValue || '—'"></span>
                                        </div>
                                        <div x-show="log.note" class="text-[10.5px] text-slate-400 mt-0.5" x-text="log.note"></div>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap font-medium text-slate-700" x-text="log.actorName"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (10 items/page, shown cleanly when > 10 records) -->
                <div x-show="filteredRbacLogs.length > 0" class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div class="text-slate-500 tabular-nums">
                        แสดง <strong class="text-slate-800" x-text="((rbacLogPage - 1) * rbacLogPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(rbacLogPage * rbacLogPerPage, filteredRbacLogs.length)"></strong>
                        จากทั้งหมด <strong class="text-slate-800" x-text="filteredRbacLogs.length"></strong> รายการ (หน้า <span x-text="rbacLogPage"></span> / <span x-text="rbacLogTotalPages"></span>)
                    </div>
                    <div x-show="rbacLogTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                        <button type="button" @click="if (rbacLogPage > 1) rbacLogPage--" :disabled="rbacLogPage <= 1"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ← ก่อนหน้า
                        </button>
                        <template x-for="p in rbacLogTotalPages" :key="'rpage-' + p">
                            <button type="button" @click="rbacLogPage = p"
                                    :class="rbacLogPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                    class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                    x-text="p"></button>
                        </template>
                        <button type="button" @click="if (rbacLogPage < rbacLogTotalPages) rbacLogPage++" :disabled="rbacLogPage >= rbacLogTotalPages"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ถัดไป →
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- ADMIN VIEW: จัดการประเภท วัสดุ/อุปกรณ์ (eStock Categories Page)        -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'stock_categories' && can('manage_stock')" x-cloak class="space-y-5">
            <!-- Header Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">จัดการประเภท วัสดุ/อุปกรณ์ (eStock Categories)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">เพิ่ม แก้ไข หรือลบหมวดหมู่วัสดุและอุปกรณ์ (ซิงก์กับหน้าแคตตาล็อก สต็อก และงบประมาณอัตโนมัติ)</p>
                    </div>
                </div>
                <span class="px-3 py-1.5 rounded-lg bg-indigo-50 border border-indigo-200 text-[#0B3D8D] text-xs font-bold tabular-nums self-start sm:self-auto"
                      x-text="'ทั้งหมด ' + categories.length + ' ประเภท'"></span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Left 4 cols: Add / Edit Category Form -->
                <form @submit.prevent="saveCategory()" class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs space-y-4 text-xs">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-bold text-sm text-slate-900" x-text="categoryForm.id ? 'แก้ไขประเภทวัสดุ/อุปกรณ์' : 'เพิ่มประเภทวัสดุ/อุปกรณ์ใหม่'"></div>
                        <button type="button" x-show="categoryForm.id" x-cloak @click="resetCategoryForm()" class="text-[11px] text-rose-600 hover:underline">ยกเลิก</button>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">ชื่อประเภท / หมวดหมู่ <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="categoryForm.name" required placeholder="เช่น สื่อดิจิทัล / อุปกรณ์กิจกรรม"
                               class="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">คำอธิบาย (ถ้ามี)</label>
                        <textarea rows="2" x-model="categoryForm.description" placeholder="อธิบายขอบเขตวัสดุหรืออุปกรณ์ในหมวดหมู่นี้..."
                                  class="w-full p-3 rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-indigo-500"></textarea>
                    </div>

                    <label class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50/70 border border-amber-200/80 cursor-pointer">
                        <input type="checkbox" x-model="categoryForm.isReturnable" class="mt-0.5 rounded text-[#0B3D8D]">
                        <div>
                            <div class="font-semibold text-amber-950">เป็นอุปกรณ์ที่ต้องเซ็นรับคืนหลังใช้งาน</div>
                            <div class="text-[10.5px] text-amber-800/80 mt-0.5">เช่น อุปกรณ์ออกบูธ Roll-up, Backdrop ที่ต้องติดตามวันคืน</div>
                        </div>
                    </label>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] text-white font-bold shadow-xs transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span x-text="categoryForm.id ? 'บันทึกการแก้ไขประเภท' : 'เพิ่มประเภทวัสดุใหม่'"></span>
                    </button>
                </form>

                <!-- Right 8 cols: Categories Master Table -->
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="font-bold text-sm text-slate-900">รายการประเภท วัสดุ/อุปกรณ์ทั้งหมดในระบบ</div>
                        <span class="text-[11px] text-slate-400">คลิกแก้ไขเพื่อเปลี่ยนชื่อ (อัปเดตวัสดุในหมวดให้อัตโนมัติ)</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/90 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                                <tr>
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">ชื่อประเภท / คำอธิบาย</th>
                                    <th class="py-3 px-3 text-center whitespace-nowrap">จำนวนวัสดุ</th>
                                    <th class="py-3 px-3 text-center whitespace-nowrap">เงื่อนไขเบิก</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(cat, idx) in categories" :key="'pgcat-' + cat.id">
                                    <tr class="hover:bg-slate-50/70 transition-colors" :class="categoryForm.id === cat.id ? 'bg-indigo-50/40' : ''">
                                        <td class="py-3.5 px-4 font-bold text-slate-400 tabular-nums" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4 min-w-[200px]">
                                            <div class="font-bold text-slate-900" x-text="cat.name"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="cat.description || '—'"></div>
                                        </td>
                                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-[#0B3D8D] font-bold tabular-nums" x-text="(cat.itemCount || 0) + ' รายการ'"></span>
                                        </td>
                                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold border"
                                                  :class="cat.isReturnable ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-slate-100 text-slate-700 border-slate-200'"
                                                  x-text="cat.isReturnable ? 'ต้องเซ็นรับคืน' : 'เบิกจ่ายขาด'"></span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                            <button type="button" @click="editCategory(cat)" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold shadow-xs transition-colors">แก้ไข</button>
                                            <button type="button" @click="deleteCategory(cat)" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold shadow-xs transition-colors">ลบ</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- ADMIN VIEW: คำขอจัดทำสื่อทั้งหมด (CC Media Requests Management)         -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'media_requests'" x-cloak class="space-y-5">
            <!-- LIST VIEW (Hidden while inspecting a specific request) -->
            <div x-show="!mediaReviewTarget" class="space-y-5">
            <!-- Header Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-clapperboard"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">รายการคำขอจัดทำสื่อทั้งหมด (CC Media)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">ตรวจความครบของบรีฟ นับรอบขอข้อมูล อนุมัติ 3 ขั้น และจัดการสถานะงาน</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-800 border border-slate-200 text-xs font-bold tabular-nums" x-text="'ทั้งหมด ' + mediaRequests.length + ' รายการ'"></span>
                    <span class="px-3 py-1.5 rounded-lg bg-amber-100 border border-amber-300 text-amber-900 text-xs font-bold tabular-nums" x-text="'กำลังดำเนินการ ' + mediaActiveCount"></span>
                </div>
            </div>

            <!-- 4 KPI Summary Cards (Clickable to Filter) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                <button type="button" @click="mediaReqStatusFilter = 'all'; mediaReqCompFilter = 'all'"
                        class="text-left bg-white rounded-xl border-2 p-4 flex items-center justify-between transition-all hover:shadow-sm"
                        :class="mediaReqStatusFilter === 'all' && mediaReqCompFilter === 'all' ? 'border-[#0B3D8D] ring-2 ring-indigo-500/15' : 'border-slate-200/90 hover:border-indigo-300'">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#0B3D8D] text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-folder-open text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">คำขอทั้งหมด</div>
                            <div class="text-[11px] text-slate-500 truncate">ทุกรายการในระบบ</div>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-[#0B3D8D] tabular-nums pl-2" x-text="mediaRequests.length"></div>
                </button>

                <button type="button" @click="mediaReqCompFilter = 'complete'; mediaReqStatusFilter = 'all'"
                        class="text-left bg-white rounded-xl border-2 p-4 flex items-center justify-between transition-all hover:shadow-sm"
                        :class="mediaReqCompFilter === 'complete' ? 'border-emerald-600 ring-2 ring-emerald-500/15' : 'border-slate-200/90 hover:border-emerald-300'">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">ข้อมูลครบถ้วน</div>
                            <div class="text-[11px] text-slate-500 truncate">พร้อม / กำลังผลิต</div>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-emerald-700 tabular-nums pl-2" x-text="mediaRequests.filter(r => r.completenessStatus === 'complete').length"></div>
                </button>

                <button type="button" @click="mediaReqCompFilter = 'need_info'; mediaReqStatusFilter = 'all'"
                        class="text-left bg-white rounded-xl border-2 p-4 flex items-center justify-between transition-all hover:shadow-sm"
                        :class="mediaReqCompFilter === 'need_info' ? 'border-amber-500 ring-2 ring-amber-500/15' : 'border-slate-200/90 hover:border-amber-300'">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">รอข้อมูลเพิ่มเติม</div>
                            <div class="text-[11px] text-slate-500 truncate">แจ้งขอข้อมูลแล้ว</div>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-amber-700 tabular-nums pl-2" x-text="mediaRequests.filter(r => r.completenessStatus === 'need_info').length"></div>
                </button>

                <button type="button" @click="mediaReqStatusFilter = 'เสร็จสิ้น'; mediaReqCompFilter = 'all'"
                        class="text-left bg-white rounded-xl border-2 p-4 flex items-center justify-between transition-all hover:shadow-sm"
                        :class="mediaReqStatusFilter === 'เสร็จสิ้น' ? 'border-indigo-600 ring-2 ring-indigo-500/15' : 'border-slate-200/90 hover:border-indigo-300'">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-award text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">เสร็จสิ้นแล้ว</div>
                            <div class="text-[11px] text-slate-500 truncate">ส่งมอบงานเรียบร้อย</div>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-slate-900 tabular-nums pl-2" x-text="mediaRequests.filter(r => r.status === 'เสร็จสิ้น').length"></div>
                </button>
            </div>

            <!-- Filters + Master Table -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="mediaReqSearch" placeholder="ค้นหาเลขที่, ชื่องาน, ผู้ขอ, ฝ่าย..."
                               class="w-full h-9 pl-8 pr-3 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                    <select x-model="mediaReqTypeFilter" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                        <option value="all">ทุกประเภทสื่อ</option>
                        <option value="graphic">งานกราฟิก</option>
                        <option value="video">งานวิดีโอ</option>
                        <option value="photo">งานถ่ายภาพ</option>
                    </select>
                    <select x-model="mediaReqStatusFilter" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                        <option value="all">ทุกสถานะงาน</option>
                        <option value="รอยืนยันข้อมูล">รอยืนยันข้อมูล</option>
                        <option value="ข้อมูลไม่ครบ">ข้อมูลไม่ครบ</option>
                        <option value="ข้อมูลครบ พร้อมดำเนินงาน">ข้อมูลครบ พร้อมดำเนินงาน</option>
                        <option value="กำลังดำเนินงาน">กำลังดำเนินงาน</option>
                        <option value="เสร็จสิ้น">เสร็จสิ้น</option>
                        <option value="ยกเลิก">ยกเลิก</option>
                    </select>
                    <select x-model="mediaReqCompFilter" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                        <option value="all">ทุกผลตรวจข้อมูล</option>
                        <option value="complete">ข้อมูลครบ</option>
                        <option value="need_info">รอข้อมูลเพิ่ม</option>
                        <option value="incomplete">ไม่ครบ ไม่อนุมัติ หรือยกเลิก</option>
                    </select>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="py-3 px-4">เลขที่ / กำหนดส่ง</th>
                                <th class="py-3 px-4">ฝ่าย / ผู้ร้องขอ</th>
                                <th class="py-3 px-4">ประเภทและชื่องาน</th>
                                <th class="py-3 px-4">สถานะ / ขั้นตอน</th>
                                <th class="py-3 px-4 text-right">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-if="filteredAdminMediaRequests.length === 0">
                                <tr><td colspan="5" class="py-12 text-center text-slate-400">ไม่พบคำขอจัดทำสื่อตามเงื่อนไขที่เลือก</td></tr>
                            </template>
                            <template x-for="mr in paginatedAdminMediaRequests" :key="'amr-' + mr.id">
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-bold text-[#0B3D8D] font-mono" x-text="mr.code"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 tabular-nums" x-text="'ส่ง: ' + formatThaiDateOnly(mr.deadlineDate)"></div>
                                        <div x-show="mr.revisionCount > 0" class="text-[10px] text-amber-700 font-semibold" x-text="'แก้ไข ' + mr.revisionCount + ' ครั้ง (+' + mr.extraDays + ' วัน)'"></div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-800" x-text="mr.departmentName"></div>
                                        <div class="text-[11px] text-slate-500" x-text="mr.requesterName + (mr.requesterNickname ? ' (' + mr.requesterNickname + ')' : '')"></div>
                                    </td>
                                    <td class="py-3.5 px-4 max-w-xs">
                                        <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                                            <span class="px-2.5 py-0.5 rounded-md text-[10.5px] font-bold border"
                                                  :class="mr.mediaType === 'graphic' ? 'bg-indigo-100 text-[#072457] border-indigo-300' : (mr.mediaType === 'video' ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-emerald-100 text-emerald-900 border-emerald-300')"
                                                  x-text="mr.mediaSubtype"></span>
                                            <span x-show="mr.isRetroactive" class="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-bold shadow-2xs">ย้อนหลัง</span>
                                        </div>
                                        <div class="font-semibold text-slate-900 leading-snug" x-text="mr.title"></div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                              :class="mr.status === 'เสร็จสิ้น' ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : (mr.status === 'กำลังดำเนินงาน' || mr.status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-indigo-100 text-[#072457] border-indigo-300' : (mr.status === 'ยกเลิก' ? 'bg-rose-100 text-rose-900 border-rose-300' : 'bg-amber-100 text-amber-900 border-amber-300'))">
                                            <span class="w-2 h-2 rounded-full"
                                                  :class="mr.status === 'เสร็จสิ้น' ? 'bg-emerald-600' : (mr.status === 'กำลังดำเนินงาน' || mr.status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-[#0B3D8D]' : (mr.status === 'ยกเลิก' ? 'bg-rose-600' : 'bg-amber-500'))"></span>
                                            <span x-text="mr.completenessStatus === 'need_info' && mr.infoRequestCount > 0 ? (mr.status + ' (ขอข้อมูล ' + mr.infoRequestCount + ' ครั้ง)') : mr.status"></span>
                                        </span>
                                        <div class="flex items-center gap-1.5 mt-2">
                                            <template x-for="st in [1,2,3]" :key="'mst-' + mr.id + '-' + st">
                                                <span class="h-1.5 w-6 rounded-full transition-colors"
                                                      :class="st <= (mr.approvalStep || 1) ? 'bg-[#0B3D8D]' : 'bg-slate-200'"></span>
                                            </template>
                                            <span class="text-[11px] text-slate-400 ml-1 tabular-nums font-medium" x-text="(mr.approvalStep || 1) + '/3'"></span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a :href="'/media/requests/' + mr.id + '/form'"
                                               class="px-3 py-1.5 rounded-lg border border-slate-200 hover:border-indigo-400 bg-white hover:bg-indigo-50 text-slate-700 hover:text-[#0B3D8D] text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-file-lines text-[11px]"></i>
                                                <span>ดูแบบฟอร์ม</span>
                                            </a>
                                            <button type="button" @click="openMediaReviewModal(mr)"
                                                    class="px-3 py-1.5 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                                <i class="fa-solid fa-clipboard-check text-[11px]"></i>
                                                <span>ตรวจ / จัดการ</span>
                                                <span x-show="mediaUnreadCommentCount(mr) > 0" x-cloak class="px-1.5 py-0.2 rounded-full bg-[#FFB800] text-[#072457] text-[10px] font-bold tabular-nums" x-text="mediaUnreadCommentCount(mr)"></span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (10 items/page) -->
                <div x-show="filteredAdminMediaRequests.length > 0" class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                    <div class="text-slate-500 tabular-nums">
                        แสดง <strong class="text-slate-800" x-text="((adminMediaReqPage - 1) * adminMediaReqPerPage) + 1"></strong>–<strong class="text-slate-800" x-text="Math.min(adminMediaReqPage * adminMediaReqPerPage, filteredAdminMediaRequests.length)"></strong>
                        จากทั้งหมด <strong class="text-slate-800" x-text="filteredAdminMediaRequests.length"></strong> รายการ (หน้า <span x-text="adminMediaReqPage"></span> / <span x-text="adminMediaReqTotalPages"></span>)
                    </div>
                    <div x-show="adminMediaReqTotalPages > 1" x-cloak class="flex items-center gap-1.5">
                        <button type="button" @click="if (adminMediaReqPage > 1) adminMediaReqPage--" :disabled="adminMediaReqPage <= 1"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ← ก่อนหน้า
                        </button>
                        <template x-for="p in adminMediaReqTotalPages" :key="'amrpage-' + p">
                            <button type="button" @click="adminMediaReqPage = p"
                                    :class="adminMediaReqPage === p ? 'bg-[#0B3D8D] text-white border-[#0B3D8D] font-bold' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                    class="min-w-[32px] h-8 px-2 rounded-lg border text-xs tabular-nums transition-colors"
                                    x-text="p"></button>
                        </template>
                        <button type="button" @click="if (adminMediaReqPage < adminMediaReqTotalPages) adminMediaReqPage++" :disabled="adminMediaReqPage >= adminMediaReqTotalPages"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed text-slate-700 font-semibold transition-colors">
                            ถัดไป →
                        </button>
                    </div>
                </div>
            </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FULL-PAGE INSPECTION & CONTROL VIEW (Matching Ticket Inspection UX)   -->
            <!-- ===================================================================== -->
            <div x-show="mediaReviewTarget" x-cloak class="space-y-5">

                <!-- TOP HEADER CARD -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[#0B3D8D] font-mono text-xs font-bold"
                                  x-text="'#' + (mediaReviewTarget?.code || '')"></span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border"
                                  :class="mediaReviewTarget?.status === 'เสร็จสิ้น' ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : (mediaReviewTarget?.status === 'กำลังดำเนินงาน' || mediaReviewTarget?.status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-indigo-100 text-[#072457] border-indigo-300' : (mediaReviewTarget?.status === 'ยกเลิก' ? 'bg-rose-100 text-rose-900 border-rose-300' : 'bg-amber-100 text-amber-900 border-amber-300'))">
                                <span class="w-1.5 h-1.5 rounded-full"
                                      :class="mediaReviewTarget?.status === 'เสร็จสิ้น' ? 'bg-emerald-600' : (mediaReviewTarget?.status === 'กำลังดำเนินงาน' || mediaReviewTarget?.status === 'ข้อมูลครบ พร้อมดำเนินงาน' ? 'bg-[#0B3D8D]' : (mediaReviewTarget?.status === 'ยกเลิก' ? 'bg-rose-600' : 'bg-amber-500'))"></span>
                                <span x-text="mediaReviewTarget?.status"></span>
                            </span>
                            <span x-show="mediaReviewTarget?.isRetroactive" class="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10.5px] font-bold">คำขอย้อนหลัง</span>
                            <span x-show="mediaReviewTarget?.duplicatedFromCode" class="px-2 py-0.5 rounded-md bg-indigo-50 border border-indigo-200 text-[#0B3D8D] text-[10.5px] font-semibold"
                                  x-text="'คัดลอกจาก ' + (mediaReviewTarget?.duplicatedFromCode || '')"></span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug" x-text="mediaReviewTarget?.title"></h2>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-slate-400"></i>
                                <span x-text="'ส่งคำขอเมื่อ ' + (mediaReviewTarget?.requestedAt || '—')"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[#0B3D8D] font-semibold">
                                <i class="fa-regular fa-calendar-check"></i>
                                <span x-text="'กำหนดส่ง (SLA): ' + (mediaReviewTarget ? formatThaiDateOnly(mediaReviewTarget.deadlineDate) : '—')"></span>
                            </span>
                            <span x-show="(mediaReviewTarget?.revisionCount || 0) > 0" class="inline-flex items-center gap-1 text-amber-700 font-semibold">
                                <i class="fa-solid fa-rotate"></i>
                                <span x-text="'แก้ไข ' + mediaReviewTarget?.revisionCount + ' ครั้ง (+' + mediaReviewTarget?.extraDays + ' วัน)'"></span>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 self-start">
                        <a :href="mediaReviewTarget ? ('/media/requests/' + mediaReviewTarget.id + '/form') : '#'" target="_blank"
                           class="px-3.5 py-2 rounded-lg border border-slate-200 hover:border-indigo-400 bg-white hover:bg-indigo-50 text-slate-700 hover:text-[#0B3D8D] text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-file-lines text-[11px]"></i>
                            <span>ดูแบบฟอร์ม A4</span>
                        </a>
                        <button type="button" @click="closeMediaReview()"
                                class="px-3.5 py-2 rounded-lg border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            <span>ย้อนกลับ</span>
                        </button>
                    </div>
                </div>

                <!-- MAIN 2-COLUMN BODY (LEFT 8 COLS DETAILS + TIMELINE, RIGHT 4 COLS CONTROL PANEL) -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

                    <!-- LEFT 8 COLS -->
                    <div class="xl:col-span-8 space-y-5">

                        <!-- ROW 1: 2 INFO CARDS SIDE BY SIDE -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Card A: ผู้ส่งคำขอ -->
                            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-[#0B3D8D] text-[#FFB800] font-bold text-sm flex items-center justify-center shrink-0 shadow-xs"
                                     x-text="getPersonInitials(mediaReviewTarget?.requesterName)"></div>
                                <div class="min-w-0 space-y-0.5">
                                    <div class="text-[11px] font-medium text-slate-400">ผู้ส่งคำขอจัดทำสื่อ</div>
                                    <div class="text-sm font-bold text-slate-900 truncate"
                                         x-text="(mediaReviewTarget?.requesterName || '—') + (mediaReviewTarget?.requesterNickname ? ' (' + mediaReviewTarget.requesterNickname + ')' : '')"></div>
                                    <div class="text-xs text-slate-500 flex items-center gap-1.5 truncate">
                                        <i class="fa-regular fa-building text-slate-400 text-[11px]"></i>
                                        <span class="truncate" x-text="mediaReviewTarget?.departmentName || 'ไม่ระบุฝ่าย'"></span>
                                    </div>
                                    <div class="text-[11px] text-slate-400 truncate" x-text="'หัวหน้าฝ่าย: ' + (mediaReviewTarget?.headApproverName || '—')"></div>
                                </div>
                            </div>

                            <!-- Card B: ข้อมูลสื่อ & ผู้รับผิดชอบ -->
                            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-center space-y-2 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-medium text-slate-400">ประเภทสื่อ / รูปแบบ</span>
                                    <span class="px-2.5 py-0.5 rounded-md text-[10.5px] font-bold border"
                                          :class="mediaReviewTarget?.mediaType === 'graphic' ? 'bg-indigo-100 text-[#072457] border-indigo-300' : (mediaReviewTarget?.mediaType === 'video' ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-emerald-100 text-emerald-900 border-emerald-300')"
                                          x-text="mediaReviewTarget?.mediaSubtype || '—'"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-slate-400">ความเร่งด่วน / ขนาด</span>
                                    <span class="font-semibold text-slate-800 text-right truncate"
                                          x-text="(mediaReviewTarget?.urgency || 'ปกติ') + (mediaReviewTarget?.dimensions ? ' · ' + mediaReviewTarget.dimensions : '')"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-slate-400">ผู้รับผิดชอบ (CC)</span>
                                    <span class="font-bold text-[#0B3D8D] truncate"
                                          x-text="mediaReviewTarget?.assignedStaffName || mediaReviewForm.assigned_staff_name || 'ยังไม่มอบหมาย'"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2 pt-1 border-t border-slate-100">
                                    <span class="text-[11px] text-slate-400">ลำดับอนุมัติ</span>
                                    <div class="flex items-center gap-1.5">
                                        <template x-for="st in [1,2,3]" :key="'insp-st-' + st">
                                            <span class="h-1.5 w-6 rounded-full"
                                                  :class="st <= (mediaReviewTarget?.approvalStep || 1) ? 'bg-[#0B3D8D]' : 'bg-slate-200'"></span>
                                        </template>
                                        <span class="text-[11px] font-bold text-[#0B3D8D] tabular-nums ml-1" x-text="(mediaReviewTarget?.approvalStep || 1) + '/3'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 2: รายละเอียดบรีฟงานสื่อ -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                    <i class="fa-solid fa-align-left text-[#0B3D8D] text-xs"></i>
                                    <span>รายละเอียดบรีฟและเนื้อหา</span>
                                </h3>
                                <div x-show="(mediaReviewTarget?.channels || []).length > 0" class="flex flex-wrap items-center gap-1.5">
                                    <template x-for="ch in (mediaReviewTarget?.channels || [])" :key="'insp-ch-' + ch">
                                        <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-[#0B3D8D] border border-indigo-100 text-[10.5px] font-semibold" x-text="ch"></span>
                                    </template>
                                </div>
                            </div>

                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-4 space-y-2.5 text-xs text-slate-700 leading-relaxed">
                                <div x-show="mediaReviewTarget?.purpose">
                                    <span class="font-semibold text-slate-500">วัตถุประสงค์:</span>
                                    <span class="text-slate-900 ml-1" x-text="mediaReviewTarget?.purpose"></span>
                                </div>
                                <div x-show="mediaReviewTarget?.headline">
                                    <span class="font-semibold text-slate-500">Headline:</span>
                                    <span class="font-bold text-slate-900 ml-1" x-text="mediaReviewTarget?.headline"></span>
                                </div>
                                <div x-show="mediaReviewTarget?.subHeadline">
                                    <span class="font-semibold text-slate-500">Sub-headline:</span>
                                    <span class="text-slate-800 ml-1" x-text="mediaReviewTarget?.subHeadline"></span>
                                </div>
                                <div>
                                    <span class="font-semibold text-slate-500">รายละเอียดเนื้อหา:</span>
                                    <p class="text-slate-800 mt-1 whitespace-pre-line" x-text="mediaReviewTarget?.detail || '— ไม่มีรายละเอียดเพิ่มเติม —'"></p>
                                </div>
                                <div x-show="mediaReviewTarget?.note" class="pt-2 border-t border-slate-200/70">
                                    <span class="font-semibold text-slate-500">หมายเหตุเพิ่มเติม:</span>
                                    <span class="text-slate-700 ml-1" x-text="mediaReviewTarget?.note"></span>
                                </div>
                                <div x-show="mediaReviewTarget?.isRetroactive" class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800">
                                    <div class="font-bold">บันทึกงานย้อนหลัง (ใช้งานจริงเมื่อ: <span x-text="formatThaiDateOnly(mediaReviewTarget?.actualUsedDate)"></span>)</div>
                                    <div class="mt-0.5" x-text="'เหตุผล: ' + (mediaReviewTarget?.retroactiveReason || '—')"></div>
                                </div>
                            </div>

                            <!-- ไฟล์อ้างอิงที่ผู้ขอแนบมา -->
                            <div x-show="(mediaReviewTarget?.referenceFiles || []).length > 0" class="space-y-2 pt-1">
                                <div class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-paperclip text-slate-400"></i>
                                    <span>ไฟล์อ้างอิงที่ผู้ร้องขอแนบมา</span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                    <template x-for="ref in (mediaReviewTarget?.referenceFiles || [])" :key="ref.url || ref.name">
                                        <a :href="ref.url" target="_blank"
                                           class="group block rounded-xl border border-slate-200 bg-white hover:border-indigo-400 overflow-hidden transition-colors shadow-2xs">
                                            <template x-if="/\.(png|jpe?g|webp|gif)$/i.test(ref.url || ref.name || '')">
                                                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                                                    <img :src="ref.url" :alt="ref.name || 'รูปอ้างอิง'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                </div>
                                            </template>
                                            <template x-if="!/\.(png|jpe?g|webp|gif)$/i.test(ref.url || ref.name || '')">
                                                <div class="aspect-[4/3] bg-rose-50/80 flex flex-col items-center justify-center text-rose-600 gap-1">
                                                    <i class="fa-solid fa-file-pdf text-2xl"></i>
                                                    <span class="text-[10px] font-bold uppercase">PDF</span>
                                                </div>
                                            </template>
                                            <div class="px-2.5 py-2 border-t border-slate-100">
                                                <div class="text-[11px] font-semibold text-[#0B3D8D] truncate" x-text="ref.name || 'ไฟล์แนบ'"></div>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 3: ไทม์ไลน์ความเคลื่อนไหว & ประวัติคอมเมนต์ -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                    <i class="fa-solid fa-code-branch text-[#0B3D8D] text-xs"></i>
                                    <span>ไทม์ไลน์ความเคลื่อนไหว</span>
                                </h3>
                                <span class="text-[11px] text-slate-400 tabular-nums"
                                      x-text="((mediaReviewTarget?.comments || []).length + 1) + ' รายการ'"></span>
                            </div>

                            <div class="relative pl-6 space-y-5">
                                <!-- Requester Confirmed Milestone -->
                                <template x-if="mediaReviewTarget?.requesterConfirmedAt">
                                    <div class="relative">
                                        <span class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center">
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                        </span>
                                        <div class="text-[11px] text-slate-400 tabular-nums" x-text="mediaReviewTarget.requesterConfirmedAt"></div>
                                        <div class="text-xs font-bold text-emerald-700 mt-0.5">ผู้ร้องขอยืนยันตรวจรับงานเสร็จสิ้นแล้ว</div>
                                    </div>
                                </template>

                                <!-- Comments & Review Updates (Newest first) -->
                                <template x-for="c in [...(mediaReviewTarget?.comments || [])].reverse()" :key="'tl-' + c.id">
                                    <div class="relative">
                                        <span class="absolute -left-6 top-1 w-5 h-5 rounded-full flex items-center justify-center"
                                              :class="c.commentType === 'request_info' ? 'bg-amber-100' : (c.commentType === 'status_update' ? 'bg-indigo-100' : 'bg-slate-100')">
                                            <span class="w-2.5 h-2.5 rounded-full"
                                                  :class="c.commentType === 'request_info' ? 'bg-amber-500' : (c.commentType === 'status_update' ? 'bg-[#0B3D8D]' : 'bg-slate-500')"></span>
                                        </span>
                                        <div class="text-[11px] text-slate-400 tabular-nums" x-text="c.createdAt"></div>
                                        <div class="text-xs font-bold text-slate-900 mt-0.5">
                                            <span x-text="c.authorName"></span>
                                            <span x-show="c.authorRole" class="font-normal text-slate-500" x-text="' • ' + c.authorRole"></span>
                                        </div>
                                        <div class="mt-1.5 p-3 rounded-xl border text-xs leading-relaxed"
                                             :class="c.commentType === 'request_info' ? 'bg-amber-50/70 border-amber-200 text-amber-950' : 'bg-slate-50 border-slate-200/80 text-slate-700'"
                                             x-text="c.message"></div>
                                        <div x-show="(c.attachments || []).length > 0" class="mt-2 flex flex-wrap gap-2">
                                            <template x-for="att in (c.attachments || [])" :key="att.url">
                                                <a :href="att.url" target="_blank"
                                                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:border-indigo-400 p-1.5 transition-colors">
                                                    <template x-if="att.isImage">
                                                        <img :src="att.url" :alt="att.name" class="w-11 h-11 rounded object-cover border border-slate-100">
                                                    </template>
                                                    <template x-if="!att.isImage">
                                                        <span class="w-7 h-7 rounded bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                                            <i class="fa-solid fa-file-pdf text-xs"></i>
                                                        </span>
                                                    </template>
                                                    <span class="text-[11px] font-semibold text-[#0B3D8D] max-w-[150px] truncate pr-1" x-text="att.name"></span>
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- Step 3 Manager CC Signed -->
                                <template x-if="mediaReviewTarget?.managerCcSignedAt">
                                    <div class="relative">
                                        <span class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center">
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                        </span>
                                        <div class="text-[11px] text-slate-400 tabular-nums" x-text="mediaReviewTarget.managerCcSignedAt"></div>
                                        <div class="text-xs font-bold text-slate-900 mt-0.5">อนุมัติขั้นที่ 3 (ผู้จัดการฝ่าย CC)</div>
                                        <div class="text-[11px] text-slate-500" x-text="'โดย ' + (mediaReviewTarget.managerCcSignerName || 'ผู้จัดการฝ่าย CC')"></div>
                                    </div>
                                </template>

                                <!-- Step 2 Head Signed -->
                                <template x-if="mediaReviewTarget?.headSignedAt">
                                    <div class="relative">
                                        <span class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#0B3D8D]"></span>
                                        </span>
                                        <div class="text-[11px] text-slate-400 tabular-nums" x-text="mediaReviewTarget.headSignedAt"></div>
                                        <div class="text-xs font-bold text-slate-900 mt-0.5">อนุมัติขั้นที่ 2 (ผู้จัดการฝ่าย)</div>
                                        <div class="text-[11px] text-slate-500" x-text="'โดย ' + (mediaReviewTarget.headSignerName || mediaReviewTarget.headApproverName)"></div>
                                    </div>
                                </template>

                                <!-- Initial Creation Event -->
                                <div class="relative">
                                    <span class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                    </span>
                                    <div class="text-[11px] text-slate-400 tabular-nums" x-text="mediaReviewTarget?.requestedAt || '—'"></div>
                                    <div class="text-xs font-bold text-emerald-700 mt-0.5 flex items-center gap-1.5">
                                        <i class="fa-solid fa-flag text-[10px]"></i>
                                        <span>เปิดคำขอจัดทำสื่อ (Request Created)</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5" x-text="'โดย ' + (mediaReviewTarget?.requesterName || '—')"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT 4 COLS: STICKY CONTROL PANEL (แผงควบคุม CC Admin) -->
                    <aside class="xl:col-span-4 xl:sticky xl:top-20 space-y-4">
                        <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden">
                            <!-- Dark Header Bar matching Reference Image 1 -->
                            <div class="px-5 py-3.5 bg-[#072457] text-white flex items-center justify-between">
                                <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
                                    <i class="fa-solid fa-sliders text-[#FFB800]"></i>
                                    <span>แผงควบคุม (CC Admin)</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/10 text-amber-300 text-[10.5px] font-bold tabular-nums"
                                      x-text="'ขั้นที่ ' + (mediaReviewTarget?.approvalStep || 1) + '/3'"></span>
                            </div>

                            <div class="p-5 space-y-4 text-xs">
                                <!-- Saved Notice -->
                                <div x-show="mediaReviewSavedNotice" x-cloak
                                     class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold flex items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                    <span x-text="mediaReviewSavedNotice"></span>
                                </div>

                                <!-- ตรวจความครบของข้อมูล -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-1.5">ตรวจความครบของข้อมูล</label>
                                    <select x-model="mediaReviewForm.completeness_status" @change="syncMediaStatusFromCompleteness()"
                                            class="clean-select w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-semibold text-slate-800 focus:outline-none focus:border-[#0B3D8D]">
                                        <option value="complete">ข้อมูลครบ</option>
                                        <option value="need_info">รอข้อมูลเพิ่ม</option>
                                        <option value="incomplete">ไม่ครบ ไม่อนุมัติ หรือยกเลิก</option>
                                    </select>
                                </div>

                                <!-- สถานะงาน -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-1.5">สถานะงาน (STATUS)</label>
                                    <select x-model="mediaReviewForm.status" @change="syncCompletenessFromMediaStatus()"
                                            :disabled="mediaReviewForm.completeness_status !== 'complete'"
                                            class="clean-select w-full h-10 px-3 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 disabled:text-slate-600 font-semibold text-slate-800 focus:outline-none focus:border-[#0B3D8D]">
                                        <option value="ข้อมูลไม่ครบ" x-show="mediaReviewForm.completeness_status === 'need_info'">ข้อมูลไม่ครบ</option>
                                        <option value="ข้อมูลครบ พร้อมดำเนินงาน" x-show="mediaReviewForm.completeness_status === 'complete'">ข้อมูลครบ พร้อมดำเนินงาน</option>
                                        <option value="กำลังดำเนินงาน" x-show="mediaReviewForm.completeness_status === 'complete'">กำลังดำเนินงาน</option>
                                        <option value="เสร็จสิ้น" x-show="mediaReviewForm.completeness_status === 'complete'">เสร็จสิ้น</option>
                                        <option value="ยกเลิก" x-show="mediaReviewForm.completeness_status === 'incomplete'">ยกเลิก</option>
                                    </select>
                                </div>

                                <!-- ผู้รับผิดชอบ (Locked) -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-1.5">ผู้รับผิดชอบ (ดึงจากผู้เข้าสู่ระบบ)</label>
                                    <div class="relative">
                                        <input type="text" :value="authUser?.full_name || mediaReviewForm.assigned_staff_name || '—'" readonly
                                               class="w-full h-10 px-3 pr-9 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 font-semibold cursor-not-allowed">
                                        <i class="fa-solid fa-lock text-slate-400 text-[11px] absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                                    </div>
                                </div>

                                <!-- Checkboxes: Approve Next Step (RBAC-locked) & Add Revision -->
                                <div class="space-y-2 pt-1">
                                    <label x-show="canAdminApproveNextMediaStep(mediaReviewTarget)"
                                           class="flex items-center gap-2.5 p-3 rounded-xl bg-indigo-50/80 border border-indigo-200 text-[#0B3D8D] font-semibold cursor-pointer hover:bg-indigo-50 transition-colors">
                                        <input type="checkbox" x-model="mediaReviewForm.approve_next_step"
                                               @change="if(mediaReviewForm.approve_next_step) $nextTick(() => initMediaAdminSigPad())"
                                               class="rounded text-[#0B3D8D] focus:ring-[#0B3D8D]">
                                        <span x-text="mediaReviewTarget?.approvalStep === 1 ? 'ลงนามอนุมัติขั้น 2 (ผจก.ฝ่าย)' : 'ลงนามอนุมัติขั้น 3 (ผจก.CC)'"></span>
                                    </label>
                                    <div x-show="(mediaReviewTarget?.approvalStep || 1) < 3 && !canAdminApproveNextMediaStep(mediaReviewTarget)" x-cloak
                                         class="flex items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 text-[11px] font-semibold">
                                        <i class="fa-solid fa-lock text-slate-400"></i>
                                        <span x-text="mediaReviewTarget?.approvalStep === 1 ? 'รอผู้จัดการฝ่ายของผู้ร้องขอลงนามอนุมัติขั้นที่ 2' : (mediaReviewTarget?.isRetroactive ? 'คำขอย้อนหลัง — ต้องให้ผู้จัดการฝ่าย CC ลงนามอนุมัติขั้นที่ 3' : 'รอผู้จัดการฝ่าย CC ลงนามอนุมัติขั้นที่ 3')"></span>
                                    </div>
                                    <label x-show="mediaReviewTarget?.mediaType === 'graphic' || mediaReviewTarget?.mediaType === 'video'"
                                           class="flex items-center gap-2.5 p-3 rounded-xl bg-amber-50/80 border border-amber-200 text-amber-900 font-semibold cursor-pointer hover:bg-amber-50 transition-colors">
                                        <input type="checkbox" x-model="mediaReviewForm.add_revision"
                                               class="rounded text-amber-600 focus:ring-amber-500">
                                        <span x-text="'ขอแก้ไขงาน (บวก SLA ' + (mediaReviewTarget?.mediaType === 'video' ? '+5' : '+3') + ' วันทำการ)'"></span>
                                    </label>
                                </div>

                                <!-- Step 2 / Step 3 e-Signature Canvas -->
                                <div x-show="mediaReviewForm.approve_next_step" x-cloak class="rounded-xl border border-indigo-200 bg-indigo-50/40 p-3 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#0B3D8D] text-[11px]"
                                              x-text="mediaReviewTarget?.approvalStep === 1 ? 'ลงลายเซ็นขั้นที่ 2 (ผจก.ฝ่าย)' : 'ลงลายเซ็นขั้นที่ 3 (ผจก.CC)'"></span>
                                        <button type="button" @click="clearMediaAdminSigPad()" class="text-[11px] text-rose-600 hover:underline">ล้างลายเซ็น</button>
                                    </div>
                                    <div class="rounded-lg border-2 border-dashed border-indigo-300 bg-white overflow-hidden">
                                        <canvas id="mediaAdminSigCanvas" class="sig-canvas w-full h-28 block"></canvas>
                                    </div>
                                </div>

                                <!-- รายละเอียดสิ่งที่ทำ / คอมเมนต์ถึงผู้ขอ + แนบไฟล์ -->
                                <div class="space-y-2 pt-1 border-t border-slate-100">
                                    <div class="flex items-center justify-between gap-2">
                                        <label class="block font-bold text-slate-700">รายละเอียดสิ่งที่ทำ / คอมเมนต์</label>
                                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-300 hover:border-indigo-400 bg-slate-50 hover:bg-indigo-50 text-[11px] font-semibold text-slate-700 hover:text-[#0B3D8D] cursor-pointer transition-colors shrink-0">
                                            <i class="fa-solid fa-paperclip text-[10px]"></i>
                                            <span>แนบรูป / PDF</span>
                                            <input type="file" multiple accept=".png,.jpg,.jpeg,.webp,.pdf"
                                                   @change="mediaReviewFiles = [...mediaReviewFiles, ...Array.from($event.target.files || [])]; $event.target.value = ''"
                                                   class="hidden">
                                        </label>
                                    </div>
                                    <textarea rows="4" x-model="mediaReviewForm.comment_message"
                                              placeholder="บันทึกการดำเนินงาน แจ้งขอข้อมูลเพิ่มเติม หรือส่งไฟล์ Draft (จะแสดงในไทม์ไลน์ด้วย)..."
                                              class="w-full p-3 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0B3D8D] text-xs leading-relaxed"></textarea>
                                    <div x-show="mediaReviewFiles.length > 0" x-cloak class="flex flex-wrap gap-1.5">
                                        <template x-for="(rf, idx) in mediaReviewFiles" :key="'rf-' + idx">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-[11px] text-[#0B3D8D] font-medium">
                                                <i class="fa-solid" :class="rf.name.toLowerCase().endsWith('.pdf') ? 'fa-file-pdf text-rose-500' : 'fa-image text-indigo-500'"></i>
                                                <span class="max-w-[150px] truncate" x-text="rf.name"></span>
                                                <button type="button" @click="mediaReviewFiles.splice(idx, 1)" class="text-rose-500 hover:text-rose-700">
                                                    <i class="fa-solid fa-xmark text-[10px]"></i>
                                                </button>
                                            </span>
                                        </template>
                                    </div>
                                </div>

                                <!-- Full-Width Save Button matching Reference Image 1 -->
                                <button type="button" @click="submitMediaReview()" :disabled="isSavingMediaReview"
                                        class="w-full py-3 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] disabled:bg-slate-300 text-white text-xs sm:text-sm font-bold shadow-sm transition-colors flex items-center justify-center gap-2">
                                    <i class="fa-solid" :class="isSavingMediaReview ? 'fa-spinner fa-spin' : 'fa-floppy-disk'"></i>
                                    <span x-text="isSavingMediaReview ? 'กำลังบันทึกข้อมูล...' : 'บันทึกข้อมูล'"></span>
                                </button>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- ADMIN VIEW: จัดการประเภทสื่อ & SLA (CC Media Services CRUD)            -->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'media_types'" x-cloak class="space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-base shadow-sm shrink-0">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">จัดการประเภทสื่อและ SLA (CC Media Types)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">เพิ่ม แก้ไข หรือเปิด–ปิดรูปแบบงานสื่อและจำนวนวันทำการ SLA (ซิงก์กับหน้า /media อัตโนมัติ)</p>
                    </div>
                </div>
                <button type="button" @click="openMediaServiceModal()"
                        class="px-4 py-2.5 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-2 self-start sm:self-auto">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>เพิ่มประเภทสื่อใหม่</span>
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="text-xs font-bold text-slate-800" x-text="'รายการประเภทสื่อทั้งหมด (' + filteredMediaServices.length + ' รูปแบบ)'"></div>
                    <select x-model="mediaTypeCategoryFilter" class="clean-select h-9 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                        <option value="all">ทุกหมวดหมู่ (กราฟิก / วิดีโอ / ถ่ายภาพ)</option>
                        <option value="graphic">งานกราฟิก</option>
                        <option value="video">งานวิดีโอ</option>
                        <option value="photo">งานถ่ายภาพ</option>
                    </select>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="py-3 px-4">หมวดหมู่</th>
                                <th class="py-3 px-4">รูปแบบงาน &amp; คำอธิบาย</th>
                                <th class="py-3 px-4 whitespace-nowrap">SLA (วันทำการ)</th>
                                <th class="py-3 px-4 whitespace-nowrap">บวกวันแก้ไข</th>
                                <th class="py-3 px-4 whitespace-nowrap">สถานะ</th>
                                <th class="py-3 px-4 text-right whitespace-nowrap">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="svc in filteredMediaServices" :key="'msvc-' + svc.id">
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold"
                                              :class="svc.type === 'graphic' ? 'bg-indigo-50 text-[#0B3D8D]' : (svc.type === 'video' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700')"
                                              x-text="svc.categoryLabel"></span>
                                    </td>
                                    <td class="py-3.5 px-4 min-w-[220px]">
                                        <div class="font-bold text-slate-900" x-text="svc.subtype"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="svc.desc || '—'"></div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap font-bold text-[#0B3D8D] tabular-nums" x-text="svc.slaDays + ' วันทำการ'"></td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-slate-600 tabular-nums" x-text="svc.revisionDays > 0 ? ('+' + svc.revisionDays + ' วันทำการ') : '—'"></td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold"
                                              :class="svc.isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                              x-text="svc.isActive ? 'เปิดใช้งาน' : 'ปิดชั่วคราว'"></span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                        <button type="button" @click="openMediaServiceModal(svc)"
                                                class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold shadow-xs transition-colors">
                                            แก้ไข
                                        </button>
                                        <button type="button" @click="deleteMediaService(svc)"
                                                class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold shadow-xs transition-colors">
                                            ลบ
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
        <!-- ADMIN VIEW: รายงาน & สถิติระบบขอจัดทำสื่อ (Memo Item 9 Dashboard+Export)-->
        <!-- ===================================================================== -->
        <div x-show="currentMode === 'media_reports'" x-cloak class="space-y-6">
            <!-- Executive Header Card -->
            <div class="bg-gradient-to-r from-[#0B3D8D] via-[#093275] to-[#072457] text-white rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-md relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-[#FFB800]/15 blur-2xl pointer-events-none"></div>
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFB800] text-[#072457] flex items-center justify-center text-lg shadow-md shrink-0">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold uppercase tracking-wider text-amber-300">
                            <span>CC Media Analytics &amp; Reporting</span>
                        </div>
                        <h2 class="text-base sm:text-xl font-extrabold text-white tracking-tight mt-0.5">Dashboard KPI &amp; รายงานระบบขอจัดทำสื่อ</h2>
                        <p class="text-xs text-slate-200/90 mt-0.5">สถิติรายบุคคลทีม CC, อัตราเสร็จตามกำหนด SLA, แยกดูตามปี/เดือน และส่งออก .xlsx / .csv / .pdf</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 relative z-10">
                    <a :href="buildMediaExportUrl('xlsx')" class="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-bold inline-flex items-center gap-2 shadow-sm transition-all">
                        <i class="fa-solid fa-file-excel"></i><span>Export .xlsx</span>
                    </a>
                    <a :href="buildMediaExportUrl('csv')" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-bold inline-flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-file-csv"></i><span>Export .csv</span>
                    </a>
                    <a :href="buildMediaExportUrl('pdf')" target="_blank" class="px-4 py-2.5 rounded-xl bg-[#FFB800] hover:bg-amber-400 text-[#072457] text-xs font-bold inline-flex items-center gap-2 shadow-sm transition-all">
                        <i class="fa-solid fa-file-pdf"></i><span>พิมพ์ PDF (A4)</span>
                    </a>
                </div>
            </div>

            <!-- Year & Month Dashboard Period Filter Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-3.5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 text-xs">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#0B3D8D] flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-calendar-days text-xs"></i>
                    </div>
                    <div>
                        <div class="font-bold text-slate-900">ช่วงเวลาที่แสดงผล Dashboard</div>
                        <div class="text-[11px] text-slate-500" x-text="mediaDashPeriodLabel"></div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <select x-model="mediaDashYear" class="clean-select h-9 px-3 rounded-xl border border-slate-200 bg-white font-semibold text-slate-800 focus:outline-none focus:border-indigo-500">
                        <option value="all">ทุกปี (ภาพรวมทั้งหมด)</option>
                        <template x-for="yr in mediaAvailableYears" :key="'myr-' + yr">
                            <option :value="String(yr)" x-text="'ปี พ.ศ. ' + (yr + 543)"></option>
                        </template>
                    </select>
                    <select x-model="mediaDashMonth" :disabled="mediaDashYear === 'all'"
                            class="clean-select h-9 px-3 rounded-xl border border-slate-200 bg-white font-semibold text-slate-800 disabled:bg-slate-100 disabled:text-slate-400 focus:outline-none focus:border-indigo-500">
                        <option value="all">ทุกเดือน (ทั้งปี)</option>
                        <template x-for="(mName, idx) in mediaThaiMonthsFull" :key="'mmo-' + idx">
                            <option :value="String(idx + 1)" x-text="mName"></option>
                        </template>
                    </select>
                    <button type="button" x-show="mediaDashYear !== 'all' || mediaDashMonth !== 'all'" x-cloak
                            @click="mediaDashYear = 'all'; mediaDashMonth = 'all'"
                            class="h-9 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold transition-colors">
                        ดูทั้งหมด
                    </button>
                </div>
            </div>

            <!-- 5 Executive KPI Dashboard Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">งานสื่อทั้งหมด</div>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-[#0B3D8D] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-layer-group text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-extrabold text-[#0B3D8D] tabular-nums leading-none" x-text="mediaKpi.total"></div>
                        <div class="text-[11px] text-slate-500 mt-2 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span x-text="'เสร็จสิ้นแล้ว ' + mediaKpi.finished + ' งาน'"></span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">เสร็จตรง SLA</div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-extrabold text-emerald-600 tabular-nums leading-none" x-text="mediaKpi.onTimeRate + '%'"></div>
                        <div class="text-[11px] text-slate-500 mt-2">เป้าหมาย Memo ≥ 90%</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">ขอข้อมูลซ้ำเฉลี่ย</div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-comments text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold text-amber-600 tabular-nums leading-none" x-text="mediaKpi.avgInfoReqs"></span>
                            <span class="text-xs font-bold text-amber-700">ครั้ง</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-2">เฉลี่ยต่อ 1 คำขอจัดทำสื่อ</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">งานย้อนหลัง (Flag)</div>
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-extrabold text-rose-600 tabular-nums leading-none" x-text="mediaKpi.retroCount"></div>
                        <div class="text-[11px] text-slate-500 mt-2">แยกเก็บใน KPI พิเศษ</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between col-span-2 lg:col-span-1">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">รอบแก้ไขงานรวม</div>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-pen-ruler text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold text-slate-900 tabular-nums leading-none" x-text="mediaKpi.totalRevisions"></span>
                            <span class="text-xs font-bold text-slate-600">ครั้ง</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-2">บวกวันทำการ SLA อัตโนมัติ</div>
                    </div>
                </div>
            </div>

            <!-- Executive KPI Row 2: Avg Turnaround + Satisfaction Rating + Quarterly Volume (Q1–Q4) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <!-- Avg Turnaround Days -->
                <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">เวลาเฉลี่ยจบงาน</div>
                        <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-stopwatch text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-sky-700 tabular-nums leading-none" x-text="mediaKpi.avgTurnaroundDays"></span>
                            <span class="text-xs font-bold text-sky-700">วัน</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-2">เฉลี่ยตั้งแต่รับคำขอจนเสร็จสิ้น</div>
                    </div>
                </div>

                <!-- Satisfaction Score (Target >= 4.5) -->
                <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500">ความพึงพอใจเฉลี่ย</div>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-star text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-amber-500 tabular-nums leading-none" x-text="mediaKpi.ratedCount > 0 ? mediaKpi.avgSatisfaction : '—'"></span>
                            <span class="text-xs font-bold text-slate-400" x-show="mediaKpi.ratedCount > 0">/ 5.0</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-2" x-text="mediaKpi.ratedCount > 0 ? ('เป้าหมาย ≥ 4.5 (' + mediaKpi.ratedCount + ' งาน)') : 'เป้าหมาย Memo ≥ 4.5 ดาว'"></div>
                    </div>
                </div>

                <!-- Quarterly Summary Q1-Q4 -->
                <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-xs font-bold text-slate-900">ปริมาณงานสื่อรายไตรมาส (Q1 – Q4)</div>
                        <span class="text-[11px] text-slate-400">ตามช่วงเวลาที่เลือก</span>
                    </div>
                    <div class="grid grid-cols-4 gap-2.5">
                        <template x-for="q in mediaKpi.quarters" :key="'mq-' + q.q">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                                <div class="text-[11px] font-bold text-[#0B3D8D]" x-text="'Q' + q.q"></div>
                                <div class="text-xl font-extrabold text-slate-900 tabular-nums mt-0.5" x-text="q.count"></div>
                                <div class="text-[10px] text-slate-400 mt-0.5" x-text="q.months"></div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- 12-Month Trend Chart (Clickable bars to drill into specific month) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#0B3D8D] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-chart-simple text-xs"></i>
                        </div>
                        <div>
                            <div class="font-bold text-xs sm:text-sm text-slate-900" x-text="'สถิติปริมาณคำขอจัดทำสื่อรายเดือน (' + (mediaDashYear === 'all' ? 'ทุกปี' : 'ปี พ.ศ. ' + (parseInt(mediaDashYear, 10) + 543)) + ')'"></div>
                            <div class="text-[11px] text-slate-500">คลิกที่แท่งเดือนเพื่อกรองดูข้อมูลเฉพาะเดือนนั้นได้ทันที</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold tabular-nums" x-text="'สูงสุด ' + mediaMonthlyMax + ' งาน/เดือน'"></span>
                </div>

                <div class="grid grid-cols-6 sm:grid-cols-12 gap-2 pt-2 items-end h-40">
                    <template x-for="m in mediaMonthlySeries" :key="'mbar-' + m.month">
                        <button type="button"
                                @click="if(mediaDashYear === 'all') mediaDashYear = String(mediaAvailableYears[0]); mediaDashMonth = (mediaDashMonth === String(m.month) ? 'all' : String(m.month))"
                                class="group flex flex-col items-center justify-end h-full gap-1.5 focus:outline-none">
                            <span class="text-[10.5px] font-bold tabular-nums transition-colors"
                                  :class="mediaDashMonth === String(m.month) ? 'text-[#0B3D8D]' : (m.count > 0 ? 'text-slate-700' : 'text-slate-300')"
                                  x-text="m.count"></span>
                            <div class="w-full max-w-[34px] h-24 rounded-lg bg-slate-100 flex items-end overflow-hidden p-0.5">
                                <div class="w-full rounded-md transition-all duration-300"
                                     :class="mediaDashMonth === String(m.month) ? 'bg-[#FFB800]' : (m.count > 0 ? 'bg-[#0B3D8D] group-hover:bg-indigo-600' : 'bg-slate-200')"
                                     :style="'height:' + (m.count > 0 ? Math.max(14, Math.round((m.count / Math.max(1, mediaMonthlyMax)) * 100)) : 4) + '%'"></div>
                            </div>
                            <span class="text-[10.5px] font-semibold"
                                  :class="mediaDashMonth === String(m.month) ? 'text-[#0B3D8D] underline' : 'text-slate-500'"
                                  x-text="m.short"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Per-Staff CC Workload + Media Type Breakdown (Equal Height Cards) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#0B3D8D] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-users text-xs"></i>
                            </div>
                            <div>
                                <div class="font-bold text-xs sm:text-sm text-slate-900">สถิติรายบุคคลทีมผลิตสื่อ (CC Team Workload)</div>
                                <div class="text-[11px] text-slate-500">ติดตามปริมาณงานและรอบขอข้อมูลแยกตามผู้รับผิดชอบ</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold tabular-nums" x-text="mediaStaffStats.length + ' คน'"></span>
                    </div>
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/90 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                                <tr>
                                    <th class="py-3 px-5">ผู้รับผิดชอบ (ทีม CC)</th>
                                    <th class="py-3 px-3 text-center">ทั้งหมด</th>
                                    <th class="py-3 px-3 text-center">กำลังทำ</th>
                                    <th class="py-3 px-3 text-center">เสร็จสิ้น</th>
                                    <th class="py-3 px-4 text-right">ขอข้อมูลรวม</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-if="mediaStaffStats.length === 0">
                                    <tr><td colspan="5" class="py-8 text-center text-slate-400">ไม่มีข้อมูลในช่วงเวลาที่เลือก</td></tr>
                                </template>
                                <template x-for="st in mediaStaffStats" :key="st.name">
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0"
                                                     :class="st.name === 'ยังไม่มอบหมาย' ? 'bg-slate-100 text-slate-500' : 'bg-[#0B3D8D] text-[#FFB800]'"
                                                     x-text="st.name === 'ยังไม่มอบหมาย' ? '—' : st.name.slice(0, 2)"></div>
                                                <span class="font-semibold" :class="st.name === 'ยังไม่มอบหมาย' ? 'text-slate-400 italic' : 'text-slate-900'" x-text="st.name"></span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-3 text-center">
                                            <span class="inline-flex items-center justify-center min-w-[28px] h-6 px-2 rounded-md bg-indigo-50 text-[#0B3D8D] font-bold tabular-nums" x-text="st.total"></span>
                                        </td>
                                        <td class="py-3.5 px-3 text-center">
                                            <span class="inline-flex items-center justify-center min-w-[28px] h-6 px-2 rounded-md bg-amber-50 text-amber-800 font-bold tabular-nums" x-text="st.active"></span>
                                        </td>
                                        <td class="py-3.5 px-3 text-center">
                                            <span class="inline-flex items-center justify-center min-w-[28px] h-6 px-2 rounded-md bg-emerald-50 text-emerald-700 font-bold tabular-nums" x-text="st.done"></span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-semibold text-slate-600 tabular-nums" x-text="st.infoReqs + ' ครั้ง'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-chart-pie text-xs"></i>
                            </div>
                            <div>
                                <div class="font-bold text-xs sm:text-sm text-slate-900">สัดส่วนตามประเภทสื่อ</div>
                                <div class="text-[11px] text-slate-500">แยกตาม 3 หมวดหลักและเกณฑ์ SLA</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-[#0B3D8D] text-[11px] font-bold tabular-nums" x-text="'รวม ' + mediaKpi.total + ' งาน'"></span>
                    </div>
                    <div class="p-5 space-y-4 flex-1 flex flex-col justify-center">
                        <template x-for="row in mediaTypeBreakdown" :key="row.type">
                            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/70 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full" :class="row.barClass"></span>
                                        <span class="font-bold text-slate-800" x-text="row.label"></span>
                                    </div>
                                    <span class="font-extrabold text-slate-900 tabular-nums" x-text="row.count + ' งาน (' + row.pct + '%)'"></span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-slate-200/80 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500" :class="row.barClass" :style="'width:' + row.pct + '%'"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Custom Report Builder (Filters + Column Selector) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden text-xs">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/60">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-sliders text-xs"></i>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900">ตัวกรองและเลือกคอลัมน์สำหรับ Export รายงาน</div>
                            <div class="text-[11px] text-slate-500">ปรับแต่งเงื่อนไขและเลือกคอลัมน์ที่ต้องการก่อนกดส่งออกไฟล์</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="mediaReportSelectedCols = mediaReportAllCols.map(c => c.key)"
                                class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-300 text-[11px] font-semibold text-slate-700 hover:text-[#0B3D8D] transition-colors">
                            เลือกทุกคอลัมน์
                        </button>
                        <button type="button" @click="mediaReportFilter = { media_type: 'all', media_subtype: 'all', status: 'all', dept: 'all', requester: '', retroactive: 'all', date_from: '', date_to: '' }"
                                class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-rose-300 text-[11px] font-semibold text-slate-600 hover:text-rose-600 transition-colors">
                            ล้างตัวกรอง
                        </button>
                    </div>
                </div>

                <div class="p-5 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">ประเภทสื่อ</label>
                            <select x-model="mediaReportFilter.media_type" @change="mediaReportFilter.media_subtype = 'all'" class="clean-select w-full h-10 px-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-indigo-500">
                                <option value="all">ทุกประเภทสื่อ</option>
                                <option value="graphic">งานกราฟิก</option>
                                <option value="video">งานวิดีโอ</option>
                                <option value="photo">งานถ่ายภาพ</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">ประเภทย่อย / รูปแบบ</label>
                            <select x-model="mediaReportFilter.media_subtype" class="clean-select w-full h-10 px-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-indigo-500">
                                <option value="all">ทุกรูปแบบงาน</option>
                                <template x-for="sub in mediaReportSubtypeOptions" :key="'mrsub-' + sub">
                                    <option :value="sub" x-text="sub"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">สถานะงาน</label>
                            <select x-model="mediaReportFilter.status" class="clean-select w-full h-10 px-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-indigo-500">
                                <option value="all">ทุกสถานะ</option>
                                <option value="รอยืนยันข้อมูล">รอยืนยันข้อมูล</option>
                                <option value="ข้อมูลไม่ครบ">ข้อมูลไม่ครบ</option>
                                <option value="ข้อมูลครบ พร้อมดำเนินงาน">ข้อมูลครบ พร้อมดำเนินงาน</option>
                                <option value="กำลังดำเนินงาน">กำลังดำเนินงาน</option>
                                <option value="เสร็จสิ้น">เสร็จสิ้น</option>
                                <option value="ยกเลิก">ยกเลิก</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">งานย้อนหลัง</label>
                            <select x-model="mediaReportFilter.retroactive" class="clean-select w-full h-10 px-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-indigo-500">
                                <option value="all">ทั้งหมด (ปกติ + ย้อนหลัง)</option>
                                <option value="yes">เฉพาะงานย้อนหลัง</option>
                                <option value="no">เฉพาะงานปกติ</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">ฝ่าย / แผนก</label>
                            <select x-model="mediaReportFilter.dept" class="clean-select w-full h-10 px-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-indigo-500">
                                <option value="all">ทุกฝ่าย / แผนก</option>
                                <template x-for="d in mediaReportDeptOptions" :key="'mrdept-' + d">
                                    <option :value="d" x-text="d"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">ผู้ร้องขอ</label>
                            <input type="text" x-model="mediaReportFilter.requester" placeholder="พิมพ์ชื่อผู้ร้องขอ..."
                                   class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">ตั้งแต่วันที่</label>
                            <input type="date" x-model="mediaReportFilter.date_from" class="w-full h-10 px-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">ถึงวันที่</label>
                            <input type="date" x-model="mediaReportFilter.date_to" class="w-full h-10 px-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[11px] font-bold text-slate-700">เลือกคอลัมน์ที่จะแสดงในรายงาน (Excel / CSV / PDF)</span>
                            <span class="text-[11px] font-semibold text-[#0B3D8D] tabular-nums" x-text="'เลือกแล้ว ' + mediaReportSelectedCols.length + ' / ' + mediaReportAllCols.length + ' คอลัมน์'"></span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="col in mediaReportAllCols" :key="col.key">
                                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border cursor-pointer transition-all select-none"
                                       :class="mediaReportSelectedCols.includes(col.key) ? 'bg-indigo-50 border-indigo-300 text-[#072457] font-semibold shadow-2xs' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300'">
                                    <input type="checkbox" :value="col.key" x-model="mediaReportSelectedCols" class="rounded text-[#0B3D8D] focus:ring-[#0B3D8D]">
                                    <span x-text="col.label"></span>
                                </label>
                            </template>
                        </div>
                    </div>

                    <!-- Export Action Bar (Matching eStock Report Builder) -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-slate-600">
                            พบข้อมูลพร้อมส่งออก <strong class="text-slate-900 tabular-nums" x-text="mediaReportPreviewRows.length"></strong> รายการ • จำนวน <strong class="text-slate-900 tabular-nums" x-text="mediaReportPreviewColumns.length"></strong> คอลัมน์
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a :href="buildMediaExportUrl('xlsx')"
                               class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-file-excel text-sm"></i>
                                <span>ส่งออก Excel (.xlsx)</span>
                            </a>
                            <a :href="buildMediaExportUrl('csv')"
                               class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-file-csv text-sm"></i>
                                <span>ส่งออก CSV (.csv)</span>
                            </a>
                            <a :href="buildMediaExportUrl('pdf')" target="_blank"
                               class="px-4 py-2 rounded-xl bg-[#0B3D8D] hover:bg-[#072457] text-white text-xs font-bold shadow-xs transition-colors inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-file-pdf text-sm text-[#FFB800]"></i>
                                <span>ส่งออก PDF (.pdf)</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live A4 Portrait Document Preview (CC Media Request Report) -->
            <div class="bg-slate-200/70 rounded-2xl border border-slate-300/80 p-4 sm:p-7 overflow-x-auto">
                <div class="max-w-[210mm] mx-auto mb-3 flex items-center justify-between text-xs text-slate-600">
                    <span class="font-semibold flex items-center gap-1.5">
                        <i class="fa-regular fa-file-pdf text-[#0B3D8D]"></i>
                        <span>ตัวอย่างเอกสารรายงานขนาดมาตรฐาน A4 (Live A4 Preview)</span>
                    </span>
                    <span class="text-[11px] text-slate-500">210 × 297 mm (A4 Portrait)</span>
                </div>

                <!-- A4 Paper Sheet (210mm x 297mm min-height) -->
                <article class="bg-white w-[210mm] min-h-[297mm] mx-auto px-9 py-9 shadow-xl border border-slate-300 text-[11px] text-slate-900 leading-relaxed flex flex-col justify-between">
                    <div>
                        <!-- Corporate Letterhead & Document Control Box -->
                        <div class="border-b-2 border-[#072457] pb-3.5 mb-4 flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-[#0B3D8D] text-[#FFB800] flex items-center justify-center shrink-0 font-bold text-base border border-[#072457]">
                                    <i class="fa-solid fa-clapperboard"></i>
                                </div>
                                <div>
                                    <div class="text-[14px] font-bold text-[#072457] tracking-wide uppercase leading-tight">
                                        Kumwell Corporation Public Company Limited
                                    </div>
                                    <div class="text-[12.5px] font-semibold text-slate-800">
                                        บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) • ฝ่ายสื่อสารองค์กร (CC)
                                    </div>
                                    <div class="text-[11.5px] font-bold text-slate-900 mt-1">
                                        รายงานสรุปคำขอจัดทำสื่อประชาสัมพันธ์ (CC Media Request Report)
                                    </div>
                                </div>
                            </div>

                            <table class="border-collapse border border-slate-300 text-[10px] shrink-0">
                                <tbody>
                                    <tr>
                                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ชื่อไฟล์รายงาน</td>
                                        <td class="border border-slate-300 px-2.5 py-1 font-semibold text-[#0B3D8D]" x-text="mediaReportAutoFilename"></td>
                                    </tr>
                                    <tr>
                                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">ผู้จัดทำ</td>
                                        <td class="border border-slate-300 px-2.5 py-1" x-text="authUser?.full_name || 'เจ้าหน้าที่ฝ่าย CC'"></td>
                                    </tr>
                                    <tr>
                                        <td class="border border-slate-300 bg-slate-50 px-2.5 py-1 font-semibold text-slate-600">จำนวนข้อมูล</td>
                                        <td class="border border-slate-300 px-2.5 py-1 tabular-nums" x-text="mediaReportPreviewRows.length + ' รายการ (' + mediaReportPreviewColumns.length + ' ฟิลด์)'"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Scope Strip -->
                        <div class="bg-slate-50 border border-slate-300 px-3.5 py-2 mb-4 text-[10.5px] text-slate-700 flex items-center justify-between gap-2">
                            <span x-text="(mediaReportFilter.date_from || mediaReportFilter.date_to) ? ('ช่วงวันที่: ' + (mediaReportFilter.date_from ? formatThaiDateOnly(mediaReportFilter.date_from) : 'เริ่มต้น') + ' ถึง ' + (mediaReportFilter.date_to ? formatThaiDateOnly(mediaReportFilter.date_to) : 'ปัจจุบัน')) : ('ช่วงเวลา: ' + mediaDashPeriodLabel)"></span>
                            <span class="font-semibold text-slate-600">SLA: กราฟิก 7 / วิดีโอ 14 / ถ่ายภาพ 5 วันทำการ</span>
                        </div>

                        <!-- A4 Bordered Table -->
                        <table class="w-full border-collapse border border-slate-400 mb-6"
                               :class="mediaReportPreviewColumns.length > 7 ? 'text-[8.5px]' : (mediaReportPreviewColumns.length > 5 ? 'text-[9.5px]' : 'text-[10.5px]')">
                            <thead>
                                <tr class="bg-[#072457] text-white font-semibold">
                                    <th class="border border-[#072457] py-1.5 px-1.5 w-7 text-center">#</th>
                                    <template x-for="col in mediaReportPreviewColumns" :key="'mpcol-' + col.key">
                                        <th class="border border-[#072457] py-1.5 px-1.5 text-left" x-text="col.label"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(row, rIdx) in mediaReportPreviewRows" :key="'mprow-' + rIdx">
                                    <tr>
                                        <td class="border border-slate-300 py-1.5 px-1.5 text-center text-slate-500 tabular-nums align-top" x-text="rIdx + 1"></td>
                                        <template x-for="col in mediaReportPreviewColumns" :key="'mpcell-' + rIdx + '-' + col.key">
                                            <td class="border border-slate-300 py-1.5 px-1.5 text-slate-800 align-top break-words"
                                                :class="['info_request_count','revision_count','delay_days'].includes(col.key) ? 'text-center font-semibold tabular-nums whitespace-nowrap' : ''"
                                                x-text="row[col.key]"></td>
                                        </template>
                                    </tr>
                                </template>
                                <tr x-show="mediaReportPreviewRows.length === 0">
                                    <td :colspan="mediaReportPreviewColumns.length + 1" class="border border-slate-300 py-8 text-center text-slate-400">
                                        ไม่พบข้อมูลคำขอจัดทำสื่อตามเงื่อนไขตัวกรองที่เลือก
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Official 3-Column Sign-Off Block at Bottom of A4 Sheet -->
                    <div class="pt-3">
                        <div class="grid grid-cols-3 gap-4 text-[10px] text-center">
                            <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                                <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                                <div class="font-semibold text-slate-900" x-text="'( ' + (authUser?.full_name || 'เจ้าหน้าที่ฝ่าย CC') + ' )'"></div>
                                <div class="text-slate-600">ผู้จัดทำรายงาน (Prepared By)</div>
                            </div>
                            <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                                <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                                <div class="font-semibold text-slate-900" x-text="'( ' + (ccTeam.managerName || 'ผู้จัดการฝ่ายสื่อสารองค์กร') + ' )'"></div>
                                <div class="text-slate-600">ผู้ตรวจสอบและอนุมัติ (Approved By)</div>
                            </div>
                            <div class="border border-slate-300 rounded p-3 pt-7 space-y-1">
                                <div class="border-b border-dotted border-slate-400 w-4/5 mx-auto h-4"></div>
                                <div class="font-semibold text-slate-900">( ................................................ )</div>
                                <div class="text-slate-600">ผู้รับรายงาน (Acknowledged By)</div>
                            </div>
                        </div>
                        <div class="mt-4 pt-2 border-t border-slate-200 flex items-center justify-between text-[9.5px] text-slate-400">
                            <span>เอกสารมาตรฐาน A4 จากระบบดิจิทัล Kumwell CC Media Request (อ้างอิง CC26-IN-Memo-02)</span>
                            <span x-text="mediaReportAutoFilename"></span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
            </div>
        </div>
    </main>

    @include('partials.footer', ['topMargin' => 'mt-12'])

    <!-- ======================================================== -->
    <!-- MODAL: ADD / EDIT CC MEDIA SERVICE TYPE                  -->
    <!-- ======================================================== -->
    <div x-show="showMediaServiceModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-3 sm:p-4" @click.self="showMediaServiceModal = false">
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden border border-slate-200 shadow-2xl">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm sm:text-base text-slate-900" x-text="mediaServiceForm.id ? 'แก้ไขประเภทสื่อ & SLA' : 'เพิ่มประเภทสื่อใหม่'"></h3>
                <button type="button" @click="showMediaServiceModal = false" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form @submit.prevent="saveMediaService()" class="p-6 space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">หมวดหมู่หลัก *</label>
                        <select x-model="mediaServiceForm.media_type" class="clean-select w-full h-9 px-3 rounded-lg border border-slate-300 bg-white">
                            <option value="graphic">งานกราฟิก</option>
                            <option value="video">งานวิดีโอ</option>
                            <option value="photo">งานถ่ายภาพ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">สถานะการใช้งาน</label>
                        <select x-model="mediaServiceForm.is_active" class="clean-select w-full h-9 px-3 rounded-lg border border-slate-300 bg-white">
                            <option :value="true">เปิดใช้งาน</option>
                            <option :value="false">ปิดชั่วคราว</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ชื่อรูปแบบ / ประเภทย่อย *</label>
                    <input type="text" x-model="mediaServiceForm.subtype" required placeholder="เช่น สื่อออนไลน์ (Social / Banner)"
                           class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">รายละเอียดคำอธิบาย</label>
                    <textarea rows="2" x-model="mediaServiceForm.description" placeholder="อธิบายขอบเขตงานของประเภทสื่อนี้..."
                              class="w-full p-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">กำหนดล่วงหน้า (วันทำการ) *</label>
                        <input type="number" min="1" max="90" x-model.number="mediaServiceForm.sla_days" required
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 tabular-nums">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">บวกวันกรณีแก้ไข (วันทำการ)</label>
                        <input type="number" min="0" max="30" x-model.number="mediaServiceForm.revision_days"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 tabular-nums">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="showMediaServiceModal = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-700 font-semibold">ยกเลิก</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white font-bold">บันทึกประเภทสื่อ</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL: MANAGE MATERIAL CATEGORIES (ประเภท วัสดุ/อุปกรณ์) -->
    <!-- ======================================================== -->
    <div x-show="showCategoryModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-3 sm:p-4" @click.self="showCategoryModal = false">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[88vh] flex flex-col overflow-hidden border border-slate-200 shadow-2xl">
            <div class="px-6 py-4 bg-gradient-to-r from-[#0B3D8D] to-[#072457] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#FFB800] text-[#072457] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-tags text-xs"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm sm:text-base">จัดการประเภท วัสดุ/อุปกรณ์ (eStock Categories)</h3>
                        <div class="text-[10.5px] text-amber-300/90">เพิ่ม แก้ไข หรือลบหมวดหมู่วัสดุ (ซิงก์กับหน้าแคตตาล็อกและฟอร์มทันที)</div>
                    </div>
                </div>
                <button type="button" @click="showCategoryModal = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="overflow-y-auto no-scrollbar p-6 space-y-5 text-xs flex-1">
                <!-- Add / Edit Form -->
                <form @submit.prevent="saveCategory()" class="p-4 rounded-xl bg-slate-50 border border-slate-200/90 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-900" x-text="categoryForm.id ? 'แก้ไขประเภทวัสดุ' : 'เพิ่มประเภทวัสดุ/อุปกรณ์ใหม่'"></span>
                        <button type="button" x-show="categoryForm.id" @click="resetCategoryForm()" class="text-[11px] text-rose-600 hover:underline">ยกเลิกการแก้ไข</button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">ชื่อประเภท / หมวดหมู่ *</label>
                            <input type="text" x-model="categoryForm.name" required placeholder="เช่น สื่อดิจิทัล / อุปกรณ์กิจกรรม"
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">คำอธิบาย (ถ้ามี)</label>
                            <input type="text" x-model="categoryForm.description" placeholder="รายละเอียดประเภทวัสดุ..."
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-1">
                        <label class="inline-flex items-center gap-2 text-slate-700 font-medium cursor-pointer">
                            <input type="checkbox" x-model="categoryForm.isReturnable" class="rounded text-[#0B3D8D]">
                            <span>เป็นอุปกรณ์ที่ต้องเซ็นรับคืนหลังใช้งาน (เช่น อุปกรณ์ออกบูธ)</span>
                        </label>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0B3D8D] hover:bg-[#072457] text-white font-bold shadow-xs transition-colors shrink-0">
                            <i class="fa-solid fa-floppy-disk mr-1"></i>
                            <span x-text="categoryForm.id ? 'บันทึกการแก้ไข' : 'เพิ่มประเภทใหม่'"></span>
                        </button>
                    </div>
                </form>

                <!-- Existing Categories List -->
                <div class="rounded-xl border border-slate-200/90 overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-100 text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="py-2.5 px-4">ชื่อประเภท / คำอธิบาย</th>
                                <th class="py-2.5 px-3 text-center whitespace-nowrap">จำนวนวัสดุ</th>
                                <th class="py-2.5 px-3 text-center whitespace-nowrap">เงื่อนไข</th>
                                <th class="py-2.5 px-4 text-right">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="cat in categories" :key="'mcat-' + cat.id">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900" x-text="cat.name"></div>
                                        <div x-show="cat.description" class="text-[11px] text-slate-500 mt-0.5" x-text="cat.description"></div>
                                    </td>
                                    <td class="py-3 px-3 text-center font-bold text-[#0B3D8D] tabular-nums" x-text="(cat.itemCount || 0) + ' รายการ'"></td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                              :class="cat.isReturnable ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-600'"
                                              x-text="cat.isReturnable ? 'ต้องคืนของ' : 'เบิกจ่ายขาด'"></span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap space-x-1.5">
                                        <button type="button" @click="editCategory(cat)" class="px-3 py-1 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold shadow-xs transition-colors">แก้ไข</button>
                                        <button type="button" @click="deleteCategory(cat)" class="px-3 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold shadow-xs transition-colors">ลบ</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 1: ADD / EDIT MATERIAL                             -->
    <!-- ======================================================== -->
    <div x-show="showItemModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-3 sm:p-4">
        <div @click.away="showItemModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[90vh] flex flex-col overflow-hidden border border-slate-200 shadow-2xl">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <h3 class="font-semibold text-base text-slate-900" x-text="isEditing ? 'แก้ไขข้อมูลวัสดุ' : 'เพิ่มรายการวัสดุใหม่'"></h3>
                <button type="button" @click="showItemModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form @submit.prevent="saveItem()" class="overflow-y-auto px-5 sm:px-6 py-4 space-y-4 text-xs flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">รหัสสินค้า (Code) *</label>
                        <input type="text" x-model="modalItem.code" required placeholder="KW-PR-005"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 font-mono focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">หมวดหมู่สินค้า *</label>
                        <select x-model="modalItem.category" required
                                class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-indigo-500">
                            <template x-for="(cat, idx) in categories" :key="'opt-' + cat.id">
                                <option :value="cat.name" x-text="(idx + 1) + '. ' + cat.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">ชื่อรายการวัสดุ *</label>
                    <input type="text" x-model="modalItem.name" required placeholder="ระบุชื่อรายการวัสดุ"
                           class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">รายละเอียดสินค้า</label>
                    <textarea x-model="modalItem.desc" rows="2" placeholder="ระบุขนาด สเปก หรือรายละเอียดเพิ่มเติม"
                              class="w-full p-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">ลิงก์รูปภาพสินค้า *</label>
                        <input type="text" x-model="modalItem.image" required placeholder="https://..."
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">หน่วยนับ *</label>
                        <input type="text" x-model="modalItem.unit" required placeholder="ชุด, เล่ม, ชิ้น, ด้าม"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">ต้นทุนต่อชิ้น (บาท)</label>
                        <input type="number" x-model.number="modalItem.unitCost" min="0" step="0.01" placeholder="0.00"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 tabular-nums focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">วันหมดอายุ (ถ้ามี)</label>
                        <input type="date" x-model="modalItem.expiryDate"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div x-show="!isEditing">
                        <label class="block font-medium text-slate-700 mb-1">จำนวนสต็อกแรกเข้า</label>
                        <input type="number" x-model.number="modalItem.stock" min="0"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 tabular-nums focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <!-- Publish / Unpublish Toggle -->
                <div class="rounded-xl border px-3.5 py-3 flex items-center justify-between gap-3 transition-colors"
                     :class="modalItem.isPublished !== false ? 'bg-emerald-50/60 border-emerald-200' : 'bg-slate-50 border-slate-200'">
                    <div class="min-w-0">
                        <div class="font-semibold text-xs flex items-center gap-1.5"
                             :class="modalItem.isPublished !== false ? 'text-emerald-800' : 'text-slate-700'">
                            <i class="fa-solid" :class="modalItem.isPublished !== false ? 'fa-globe text-emerald-600' : 'fa-eye-slash text-slate-400'"></i>
                            <span x-text="modalItem.isPublished !== false ? 'เผยแพร่บนหน้าแคตตาล็อก' : 'ซ่อนจากหน้าแคตตาล็อก (ยังไม่เผยแพร่)'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            เปิดเพื่อแสดงรายการวัสดุนี้ให้พนักงานเลือกเบิกได้ หรือปิดเพื่อซ่อนชั่วคราว
                        </p>
                    </div>
                    <button type="button"
                            @click="modalItem.isPublished = (modalItem.isPublished === false)"
                            :aria-pressed="modalItem.isPublished !== false"
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="modalItem.isPublished !== false ? 'bg-emerald-500' : 'bg-slate-300'">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm transition duration-200 ease-in-out"
                              :class="modalItem.isPublished !== false ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="showItemModal = false"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium">
                        ยกเลิก
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium">
                        บันทึกข้อมูล
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: ADJUST STOCK (เพิ่ม / ลด สต็อก)                  -->
    <!-- ======================================================== -->
    <div x-show="showAdjustModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-3 sm:p-4">
        <div @click.away="showAdjustModal = false" class="bg-white rounded-2xl max-w-md w-full max-h-[90vh] flex flex-col overflow-hidden border border-slate-200 shadow-2xl">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                <h3 class="font-semibold text-base text-slate-900">ปรับยอดสต็อก</h3>
                <button type="button" @click="showAdjustModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="overflow-y-auto px-5 sm:px-6 py-4 space-y-4 flex-1">
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs">
                    <div class="font-semibold text-slate-900" x-text="adjustTarget.name"></div>
                    <div class="text-slate-500 mt-1">
                        คงเหลือปัจจุบัน: <strong class="text-slate-900 tabular-nums" x-text="adjustTarget.stock + ' ' + adjustTarget.unit"></strong>
                    </div>
                </div>

                <form @submit.prevent="saveStockAdjust()" class="space-y-4 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">ประเภทรายการ *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="h-9 rounded-lg border cursor-pointer flex items-center justify-center gap-1.5 transition-colors"
                               :class="adjustAction === 'IN' ? 'border-emerald-600 bg-emerald-50 text-emerald-800 font-semibold' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" value="IN" x-model="adjustAction" class="hidden">
                            <span>+ เพิ่มสต็อก</span>
                        </label>
                        <label class="h-9 rounded-lg border cursor-pointer flex items-center justify-center gap-1.5 transition-colors"
                               :class="adjustAction === 'OUT' ? 'border-rose-600 bg-rose-50 text-rose-800 font-semibold' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" value="OUT" x-model="adjustAction" class="hidden">
                            <span>- ลดสต็อก</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">จำนวนที่ต้องการปรับ *</label>
                    <input type="number" x-model.number="adjustQty" min="1" required
                           class="w-full h-9 px-3 rounded-lg border border-slate-300 text-center font-semibold tabular-nums focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">หมายเหตุ *</label>
                    <input type="text" x-model="adjustNote" required placeholder="เช่น รับของล็อตใหม่จากโรงพิมพ์"
                           class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-500">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showAdjustModal = false"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium">
                        ยกเลิก
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium">
                        ยืนยันการปรับสต็อก
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: e-SIGNATURE 4 ขั้น & TRACK & TRACE 5 สถานะ       -->
    <!-- ======================================================== -->
    <div x-show="showSignModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/55 flex items-center justify-center p-4">
        <div @click.away="showSignModal = false" class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto border border-slate-200 shadow-2xl">
            <template x-if="activeSignReq">
                <div>
                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between sticky top-0 bg-white z-10">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-indigo-600 text-sm" x-text="activeSignReq.code"></span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium"
                                      :class="getStatusBadgeClass(activeSignReq.status)" x-text="activeSignReq.status"></span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5"
                               x-text="activeSignReq.dept + ' • ผู้ขอเบิก: ' + activeSignReq.requesterName + ' • รับของ: ' + activeSignReq.neededDate"></p>
                        </div>
                        <button type="button" @click="showSignModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100">
                            <i class="fa-solid fa-xmark text-base"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-6 text-xs">
                        <!-- 1. Track & Trace 5 สถานะ -->
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <div class="font-semibold text-slate-800 flex items-center justify-between">
                                <span>ติดตามสถานะคำขอ (Track &amp; Trace)</span>
                                <span class="text-[11px] text-indigo-600 font-semibold tabular-nums" x-text="'ผ่านแล้ว ' + activeSignReq.approvalStep + ' / 4 ขั้นตอน'"></span>
                            </div>
                            <div class="grid grid-cols-5 gap-2 text-center">
                                <template x-for="(st, idx) in trackStatuses" :key="st.label">
                                    <div class="flex flex-col items-center gap-1.5">
                                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold transition-colors"
                                             :class="isTrackStepDone(activeSignReq, idx) ? 'bg-emerald-500 text-white' : (isTrackStepCurrent(activeSignReq, idx) ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-200 text-slate-400')">
                                            <i x-show="isTrackStepDone(activeSignReq, idx)" class="fa-solid fa-check text-[10px]"></i>
                                            <span x-show="!isTrackStepDone(activeSignReq, idx)" x-text="idx + 1"></span>
                                        </div>
                                        <div class="text-[10.5px] leading-tight"
                                             :class="isTrackStepDone(activeSignReq, idx) || isTrackStepCurrent(activeSignReq, idx) ? 'font-semibold text-slate-800' : 'text-slate-400'"
                                             x-text="st.label"></div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- 2. รายการวัสดุในใบคำขอ -->
                        <div class="p-3.5 rounded-xl border border-slate-200/80 bg-white space-y-1">
                            <div class="text-[11px] text-slate-400 font-medium">รายการวัสดุที่ขอเบิก</div>
                            <div class="font-semibold text-slate-900" x-text="activeSignReq.itemsSummary"></div>
                            <div class="text-[11px] text-slate-500" x-text="'เหตุผล: ' + activeSignReq.reason"></div>
                        </div>

                        <!-- แบนเนอร์แจ้งเตือนอนุมัติพิเศษสำหรับคำขอเบิกย้อนหลัง (Memo ข้อ 10) -->
                        <template x-if="activeSignReq.isRetroactive">
                            <div class="p-3.5 rounded-xl border border-rose-300 bg-rose-50/80 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-800">
                                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                                        <span>คำขอเบิกย้อนหลัง (Retroactive) — ต้องได้รับการอนุมัติพิเศษผ่าน e-Signature</span>
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-bold">Retroactive Flag</span>
                                </div>
                                <div class="text-[11px] text-rose-800">
                                    วันที่ใช้งานจริง: <strong class="tabular-nums" x-text="formatThaiDateTime(activeSignReq.actualUsedDate || activeSignReq.neededDate)"></strong>
                                </div>
                                <div class="text-[11px] text-rose-900 bg-white/80 border border-rose-200 rounded-lg px-3 py-2"
                                     x-text="'เหตุผลความจำเป็นที่เบิกย้อนหลัง: ' + (activeSignReq.retroactiveReason || '—')"></div>
                            </div>
                        </template>

                        <!-- 3. บันทึกลายเซ็นครบทั้ง 4 ขั้น -->
                        <div class="space-y-2.5">
                            <div class="font-semibold text-slate-800">บันทึกลายเซ็นอิเล็กทรอนิกส์ (e-Signature 4 ขั้นตอน)</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <template x-for="stepNum in [1, 2, 3, 4]" :key="stepNum">
                                    <div class="p-3.5 rounded-xl border transition-colors"
                                         :class="stepNum <= activeSignReq.approvalStep ? 'border-emerald-200 bg-emerald-50/30' : (stepNum === activeSignReq.approvalStep + 1 ? 'border-indigo-300 bg-indigo-50/30' : 'border-slate-200 bg-slate-50/50')">
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <span class="font-semibold text-slate-900"
                                                  x-text="'ขั้นที่ ' + stepNum + ': ' + activeSignReq.signatures['step' + stepNum].role"></span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                                  :class="stepNum <= activeSignReq.approvalStep ? 'bg-emerald-100 text-emerald-700' : (stepNum === activeSignReq.approvalStep + 1 ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-200 text-slate-500')"
                                                  x-text="stepNum <= activeSignReq.approvalStep ? 'ลงนามแล้ว' : (stepNum === activeSignReq.approvalStep + 1 ? 'รอลงนามขั้นนี้' : 'รอดำเนินการ')"></span>
                                        </div>

                                        <!-- Signature Image Preview -->
                                        <div class="h-16 rounded-lg bg-white border border-slate-200/80 flex items-center justify-center overflow-hidden mb-2">
                                            <template x-if="activeSignReq.signatures['step' + stepNum].signature">
                                                <img :src="activeSignReq.signatures['step' + stepNum].signature" class="max-h-14 object-contain" alt="signature">
                                            </template>
                                            <template x-if="!activeSignReq.signatures['step' + stepNum].signature">
                                                <span class="text-[11px] text-slate-300"
                                                      x-text="stepNum <= activeSignReq.approvalStep ? '(อนุมัติแล้ว)' : 'ยังไม่ได้ลงนาม'"></span>
                                            </template>
                                        </div>

                                        <div class="space-y-0.5 text-[11px]">
                                            <div class="text-slate-700">
                                                ผู้ลงนาม: <strong x-text="activeSignReq.signatures['step' + stepNum].signerName || '—'"></strong>
                                            </div>
                                            <div class="text-slate-500 font-mono tabular-nums"
                                                 x-text="'เวลา: ' + (formatThaiDateTime(activeSignReq.signatures['step' + stepNum].signedAt) || '—')"></div>
                                            <div x-show="activeSignReq.signatures['step' + stepNum].note" class="text-slate-600 pt-0.5"
                                                 x-text="'หมายเหตุ: ' + activeSignReq.signatures['step' + stepNum].note"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- 4. ฟอร์มลงนามสำหรับขั้นถัดไป (แสดงเมื่อยังไม่ครบ 4 ขั้น และตรวจสิทธิ์ตามผู้ Login จริง) -->
                        <template x-if="activeSignReq.approvalStep < 4">
                            <div>
                                <!-- กรณีไม่มีสิทธิ์ลงนามในขั้นตอนนี้ -->
                                <div x-show="!canSignStep(activeSignReq.approvalStep + 1)" class="p-4 rounded-xl border border-amber-300 bg-amber-50/70 text-xs text-amber-900 flex items-start gap-3">
                                    <i class="fa-solid fa-lock text-amber-600 mt-0.5 shrink-0"></i>
                                    <div>
                                        <div class="font-bold">คุณไม่มีสิทธิ์ลงนามอนุมัติในขั้นที่ <span x-text="activeSignReq.approvalStep + 1"></span></div>
                                        <div class="text-[11px] text-amber-800 mt-0.5">
                                            บทบาทปัจจุบันของคุณ: <strong x-text="rbac.current.roleName"></strong> — กรุณาเข้าสู่ระบบด้วยบัญชีที่มีสิทธิ์ลงนามในขั้นตอนนี้ หรือติดต่อฝ่าย CC เพื่อตั้งค่าสิทธิ์
                                        </div>
                                    </div>
                                </div>

                                <form x-show="canSignStep(activeSignReq.approvalStep + 1)" @submit.prevent="submitApprovalSignature()" class="p-4 sm:p-5 rounded-xl border-2 border-indigo-200 bg-indigo-50/30 space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <div class="text-sm font-bold text-indigo-900" x-text="getNextStepTitle(activeSignReq.approvalStep + 1)"></div>
                                        <div class="text-[11px] text-indigo-700 mt-0.5" x-text="getNextStepSubtitle(activeSignReq.approvalStep + 1)"></div>
                                    </div>
                                    <span x-show="activeSignReq.approvalStep + 1 === 4"
                                          class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-semibold shrink-0">
                                        ลงนามขั้นนี้จะตัดสต็อกทันที
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-medium text-slate-700 mb-1">ชื่อผู้ลงนาม *</label>
                                        <input type="text" x-model="signForm.signerName" required
                                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block font-medium text-slate-700 mb-1">
                                            หมายเหตุ <span x-show="activeSignReq.approvalStep + 1 === 2" class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" x-model="signForm.note" :required="activeSignReq.approvalStep + 1 === 2"
                                               placeholder="เช่น อนุมัติตามความจำเป็น / จัดเตรียมของครบแล้ว"
                                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                </div>

                                <!-- Approval Signature (Saved / Draw / Upload) -->
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                        <label class="font-medium text-slate-700">ลายเซ็นผู้อนุมัติ (e-Signature) *</label>
                                        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                            <button type="button" x-show="savedUserSignature" x-cloak
                                                    @click="setApproveSigMode('saved')"
                                                    :class="approveSigMode === 'saved' ? 'bg-[#0B3D8D] text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                                    class="px-2 py-0.5 rounded-md transition-colors inline-flex items-center gap-1">
                                                <i class="fa-solid fa-bookmark text-[9px]"></i> ใช้ลายเซ็นเดิม
                                            </button>
                                            <button type="button" @click="setApproveSigMode('draw')"
                                                    :class="approveSigMode === 'draw' ? 'bg-[#0B3D8D] text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                                    class="px-2 py-0.5 rounded-md transition-colors inline-flex items-center gap-1">
                                                <i class="fa-solid fa-pen-nib text-[9px]"></i> เซ็นใหม่
                                            </button>
                                            <button type="button" @click="setApproveSigMode('upload')"
                                                    :class="approveSigMode === 'upload' ? 'bg-[#0B3D8D] text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                                    class="px-2 py-0.5 rounded-md transition-colors inline-flex items-center gap-1">
                                                <i class="fa-solid fa-upload text-[9px]"></i> แนบไฟล์
                                            </button>
                                            <button type="button" x-show="approveSigMode === 'draw'" @click="clearApproveSignature()"
                                                    class="text-[11px] text-slate-500 hover:text-rose-600 px-1.5">
                                                ล้าง
                                            </button>
                                        </div>
                                    </div>

                                    <div x-show="approveSigMode === 'saved' && savedUserSignature" x-cloak
                                         class="rounded-xl border-2 border-emerald-300 bg-emerald-50/30 h-32 flex flex-col items-center justify-center p-3 gap-1.5">
                                        <img :src="savedUserSignature" alt="ลายเซ็นเดิม" class="max-h-20 max-w-full object-contain">
                                        <span class="text-[10.5px] font-medium text-emerald-700">ใช้ลายเซ็นที่บันทึกไว้ในระบบ</span>
                                    </div>

                                    <div x-show="approveSigMode === 'upload'" x-cloak
                                         class="rounded-xl border-2 border-dashed h-32 flex flex-col items-center justify-center p-3"
                                         :class="approveUploadedSig ? 'border-emerald-300 bg-white' : 'border-indigo-200 bg-white'">
                                        <template x-if="approveUploadedSig">
                                            <div class="flex flex-col items-center gap-1.5">
                                                <img :src="approveUploadedSig" alt="ลายเซ็นที่อัปโหลด" class="max-h-20 max-w-full object-contain">
                                                <div class="flex items-center gap-3 text-[11px]">
                                                    <label class="cursor-pointer font-semibold text-[#0B3D8D] hover:underline">
                                                        เปลี่ยนไฟล์
                                                        <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="handleApproveSigUpload($event)">
                                                    </label>
                                                    <button type="button" @click="approveUploadedSig = null; approveHasSigned = false" class="text-rose-600 hover:underline">ลบ</button>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="!approveUploadedSig">
                                            <label class="cursor-pointer flex flex-col items-center gap-1 text-slate-500 hover:text-[#0B3D8D]">
                                                <i class="fa-solid fa-cloud-arrow-up text-lg text-slate-400"></i>
                                                <span class="text-xs font-semibold">เลือกไฟล์รูปลายเซ็น (PNG, JPG, WebP)</span>
                                                <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="handleApproveSigUpload($event)">
                                            </label>
                                        </template>
                                    </div>

                                    <div x-show="approveSigMode === 'draw'" class="relative rounded-xl border-2 border-dashed bg-white h-32 overflow-hidden"
                                         :class="approveHasSigned ? 'border-emerald-300' : 'border-indigo-200'">
                                        <canvas x-ref="approveSigCanvas"
                                                @mousedown="startApproveDraw($event)"
                                                @mousemove="drawApprove($event)"
                                                @mouseup="endApproveDraw()"
                                                @mouseleave="endApproveDraw()"
                                                @touchstart.prevent="startApproveDraw($event)"
                                                @touchmove.prevent="drawApprove($event)"
                                                @touchend.prevent="endApproveDraw()"
                                                class="sig-canvas w-full h-full block"></canvas>
                                        <div class="pointer-events-none absolute bottom-6 left-8 right-8 border-b border-slate-200/70"></div>
                                        <div x-show="!approveHasSigned" class="pointer-events-none absolute inset-0 flex items-center justify-center text-slate-300 text-xs select-none">
                                            เซ็นชื่อผู้อนุมัติที่นี่
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-1">
                                    <button type="button" @click="showSignModal = false"
                                            class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 font-medium">
                                        ปิด
                                    </button>
                                    <button type="submit"
                                            :class="activeSignReq.approvalStep + 1 === 4 ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-indigo-600 hover:bg-indigo-700'"
                                            class="px-5 py-2 rounded-lg text-white font-semibold transition-colors inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-signature text-[11px]"></i>
                                        <span x-text="activeSignReq.approvalStep + 1 === 4 ? 'ยืนยันอนุมัติขั้นสุดท้าย & ตัดสต็อก' : ('ยืนยันลงนามขั้นที่ ' + (activeSignReq.approvalStep + 1))"></span>
                                    </button>
                                </div>
                                </form>
                            </div>
                        </template>

                        <template x-if="activeSignReq.approvalStep >= 4">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800">
                                    <span class="font-semibold flex items-center gap-2">
                                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                        อนุมัติครบทั้ง 4 ขั้นตอนและตัดสต็อกเรียบร้อยแล้ว (พร้อมรับของ)
                                    </span>
                                    <button type="button" @click="showSignModal = false"
                                            class="px-3.5 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-800 font-medium hover:bg-emerald-100">
                                        ปิดหน้าต่าง
                                    </button>
                                </div>

                                <!-- แสดงบันทึกการคืนอุปกรณ์ออกบูธแยกทีละรายการใน Modal ใบอนุมัติ -->
                                <template x-if="activeSignReq.hasBoothItems">
                                    <div class="p-4 rounded-xl border border-purple-200 bg-purple-50/40 space-y-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="font-semibold text-slate-900 flex items-center gap-1.5">
                                                <i class="fa-solid fa-tent-arrow-turn-left text-purple-600"></i>
                                                <span>รายการคืนอุปกรณ์ออกบูธ (<span x-text="activeSignReq.boothReturnedCount + '/' + activeSignReq.boothTotalCount"></span> ชิ้น)</span>
                                            </div>
                                            <template x-if="activeSignReq.returnStatus !== 'คืนแล้ว'">
                                                <button type="button" @click="showSignModal = false; openReturnModal(activeSignReq)"
                                                        class="px-3 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-[11px] font-medium">
                                                    เซ็นรับคืนออนไลน์
                                                </button>
                                            </template>
                                        </div>
                                        <div class="space-y-2">
                                            <template x-for="bi in activeSignReq.items.filter(i => i.isBooth)" :key="bi.reqItemId">
                                                <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                                                    <div>
                                                        <div class="font-semibold text-slate-900" x-text="bi.name + ' (' + bi.qty + ' ' + bi.unit + ')'"></div>
                                                        <div class="text-slate-500 tabular-nums" x-text="'กำหนดคืน: ' + (bi.returnDate || '-')"></div>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <template x-if="bi.returnStatus === 'คืนแล้ว'">
                                                            <div class="text-right">
                                                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-semibold">คืนแล้ว ✓</span>
                                                                <div class="text-[10px] text-slate-400 tabular-nums mt-0.5" x-text="formatThaiDateTime(bi.returnInfo?.returnedAt)"></div>
                                                            </div>
                                                        </template>
                                                        <template x-if="bi.returnStatus !== 'คืนแล้ว'">
                                                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-semibold">ยังไม่คืน (รอเซ็น)</span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 4: เซ็นรับคืนอุปกรณ์ออกบูธออนไลน์ทีละชิ้น (Memo ข้อ 6) -->
    <!-- ======================================================== -->
    <div x-show="showReturnModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/55 flex items-center justify-center p-4">
        <div @click.away="showReturnModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 space-y-4 border border-slate-200 shadow-2xl">
            <template x-if="activeReturnReq">
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="font-semibold text-base text-slate-900 flex items-center gap-2">
                                <i class="fa-solid fa-tent-arrow-turn-left text-purple-600"></i>
                                <span>เซ็นรับคืนอุปกรณ์ออกบูธ (เลือกทีละรายการ)</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5"
                               x-text="activeReturnReq.code + ' • ' + activeReturnReq.dept"></p>
                        </div>
                        <button type="button" @click="showReturnModal = false" class="text-slate-400 hover:text-slate-700 p-1">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <form @submit.prevent="submitReturnSignature()" class="space-y-4 text-xs">
                        <!-- เลือกติ๊กรายการที่จะเซ็นรับคืนทีละชิ้น -->
                        <div class="space-y-2">
                            <div class="font-semibold text-slate-800">เลือกรายการอุปกรณ์ที่นำมาคืน *</div>
                            <div class="space-y-2">
                                <template x-for="bi in activeReturnReq.items.filter(i => i.isBooth)" :key="bi.reqItemId">
                                    <label class="p-3 rounded-xl border flex items-center justify-between gap-3 transition-colors"
                                           :class="bi.returnStatus === 'คืนแล้ว' ? 'bg-slate-50 border-slate-200 opacity-65 cursor-default' : (returnSelectedIds.includes(bi.reqItemId) ? 'bg-purple-50/70 border-purple-400 cursor-pointer' : 'bg-white border-slate-200 hover:border-purple-200 cursor-pointer')">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <input type="checkbox" :value="bi.reqItemId" x-model.number="returnSelectedIds"
                                                   :disabled="bi.returnStatus === 'คืนแล้ว'"
                                                   class="w-4 h-4 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                            <div class="min-w-0">
                                                <div class="font-semibold text-slate-900 truncate" x-text="bi.name"></div>
                                                <div class="text-[11px] text-slate-500 tabular-nums"
                                                     x-text="'จำนวน ' + bi.qty + ' ' + bi.unit + ' • กำหนดคืน: ' + (bi.returnDate || '-')"></div>
                                            </div>
                                        </div>
                                        <span x-show="bi.returnStatus === 'คืนแล้ว'" class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-semibold shrink-0">คืนแล้ว ✓</span>
                                        <span x-show="bi.returnStatus !== 'คืนแล้ว'" class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-semibold shrink-0">รอคืน</span>
                                    </label>
                                </template>
                            </div>
                            <p class="text-[11px] text-purple-700">
                                กฎระเบียบ: <strong>หากไม่เซ็นรับคืนออนไลน์ = ถือว่ายังไม่คืนของ</strong> (คืนสต็อกเฉพาะรายการที่ติ๊กเลือก)
                            </p>
                        </div>

                        <div>
                            <label class="block font-medium text-slate-700 mb-1">ชื่อผู้ส่งคืน / ผู้เซ็นรับคืน *</label>
                            <input type="text" x-model="returnForm.signerName" required
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-purple-600">
                        </div>

                        <div>
                            <label class="block font-medium text-slate-700 mb-1">หมายเหตุสภาพอุปกรณ์ (ถ้ามี)</label>
                            <input type="text" x-model="returnForm.note" placeholder="เช่น อุปกรณ์ครบถ้วน สภาพสมบูรณ์พร้อมใช้งาน"
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-purple-600">
                        </div>

                        <!-- Return Signature Canvas -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="font-medium text-slate-700">ลายเซ็นรับคืนอุปกรณ์ออนไลน์ *</label>
                                <button type="button" @click="clearReturnSignature()" class="text-[11px] text-slate-400 hover:text-rose-600">
                                    ล้างลายเซ็น
                                </button>
                            </div>
                            <div class="relative rounded-xl border-2 border-dashed bg-white h-32 overflow-hidden"
                                 :class="returnHasSigned ? 'border-emerald-300' : 'border-purple-200'">
                                <canvas x-ref="returnSigCanvas"
                                        @mousedown="startReturnDraw($event)"
                                        @mousemove="drawReturn($event)"
                                        @mouseup="endReturnDraw()"
                                        @mouseleave="endReturnDraw()"
                                        @touchstart.prevent="startReturnDraw($event)"
                                        @touchmove.prevent="drawReturn($event)"
                                        @touchend.prevent="endReturnDraw()"
                                        class="sig-canvas w-full h-full block"></canvas>
                                <div class="pointer-events-none absolute bottom-6 left-8 right-8 border-b border-slate-200/70"></div>
                                <div x-show="!returnHasSigned" class="pointer-events-none absolute inset-0 flex items-center justify-center text-slate-300 text-xs select-none">
                                    เซ็นชื่อยืนยันการคืนอุปกรณ์ที่นี่
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="showReturnModal = false"
                                    class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium">
                                ยกเลิก
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-semibold inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-signature text-[11px]"></i>
                                <span>ยืนยันเซ็นรับคืน (<span x-text="returnSelectedIds.length"></span> รายการ)</span>
                            </button>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- ALPINE.JS LOGIC                                          -->
    <!-- ======================================================== -->
    <script>
        window.KW_ESTOCK_CONFIG = {
            apiBase: '{{ url('/estock/api') }}',
            loginUrl: '{{ route('login') }}',
            requestFormBaseUrl: '{{ url('/estock/requests') }}'
        };
    </script>
    <script src="{{ asset('js/estock-app.js') }}?v={{ filemtime(public_path('js/estock-app.js')) }}"></script>
</body>
</html>
