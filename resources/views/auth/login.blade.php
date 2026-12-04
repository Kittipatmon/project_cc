<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ • Kumwell CC Digital Systems</title>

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
                    fontFamily: {
                        sans: ['Anuphan', 'Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            letter-spacing: 0.012em;
            font-synthesis-weight: none;
        }
        h1, h2, h3 {
            letter-spacing: 0.01em !important;
            line-height: 1.42 !important;
        }
        .bg-grid-pattern {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased font-sans min-h-screen">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <!-- ======================================================== -->
        <!-- LEFT PANEL: KUMWELL CC CORPORATE BRAND SHOWCASE          -->
        <!-- ======================================================== -->
        <aside class="hidden lg:flex lg:col-span-5 xl:col-span-5 relative flex-col justify-between bg-gradient-to-br from-[#0B3D8D] via-[#092E6E] to-[#051B42] text-white p-10 xl:p-12 overflow-hidden">

            <!-- Subtle Architectural Grid & Golden Accent -->
            <div class="absolute inset-0 bg-grid-pattern pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#FFB800]/20 blur-3xl pointer-events-none"></div>
            <div class="absolute top-24 -left-24 w-64 h-64 rounded-full bg-blue-400/15 blur-3xl pointer-events-none"></div>

            <!-- Top: Brand Logo -->
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-cube text-base"></i>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-[18px] tracking-tight text-white">Kumwell CC</div>
                        <div class="text-[11px] font-medium text-amber-300/90 tracking-wide">Digital Systems Hub</div>
                    </div>
                </a>
            </div>

            <!-- Middle: Value Proposition & 3 Systems -->
            <div class="relative z-10 my-auto py-10 space-y-8">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-amber-300 tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        <span>Corporate Communication Portal</span>
                    </div>
                    <h2 class="text-3xl xl:text-[34px] font-bold tracking-tight leading-snug text-white">
                        ระบบดิจิทัลกลาง<br>
                        <span class="text-amber-300">ฝ่ายสื่อสารองค์กร</span>
                    </h2>
                    <p class="text-sm text-slate-200/85 leading-relaxed max-w-md font-light">
                        เข้าสู่ระบบด้วยรหัสพนักงาน Kumwell เพื่อเข้าถึงระบบเบิก-จ่ายวัสดุ คลังสื่อองค์กร และนามบัตรดิจิทัลอย่างปลอดภัยในบัญชีเดียว
                    </p>
                </div>

                <!-- System List -->
                <div class="space-y-2.5 max-w-md">
                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-white/[0.06] border border-white/10">
                        <div class="w-9 h-9 rounded-lg bg-[#FFB800]/15 text-amber-300 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-boxes-stacked text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white">Kumwell eStock</div>
                            <div class="text-[11px] text-slate-300/85 truncate">เบิก-จ่ายวัสดุประชาสัมพันธ์ &amp; ลายเซ็นดิจิทัล 4 ขั้นตอน</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-white/[0.06] border border-white/10">
                        <div class="w-9 h-9 rounded-lg bg-sky-400/15 text-sky-300 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-photo-film text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white">CC Media Center</div>
                            <div class="text-[11px] text-slate-300/85 truncate">คลังสื่อประชาสัมพันธ์ ภาพกิจกรรม และไฟล์มาตรฐานแบรนด์</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-white/[0.06] border border-white/10">
                        <div class="w-9 h-9 rounded-lg bg-emerald-400/15 text-emerald-300 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-id-card text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white">Kumwell e-Card</div>
                            <div class="text-[11px] text-slate-300/85 truncate">นามบัตรดิจิทัลพนักงาน พร้อมแชร์ผ่าน QR Code</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom: Footer -->
            <div class="relative z-10 flex items-center justify-between text-[11px] text-slate-300/70 border-t border-white/10 pt-5">
                <span>Kumwell Corporation Public Company Limited</span>
                <span class="font-medium text-amber-300/80">SSO • appkum_user</span>
            </div>
        </aside>

        <!-- ======================================================== -->
        <!-- RIGHT PANEL: CLEAN SIGN-IN WORKSPACE                     -->
        <!-- ======================================================== -->
        <main class="lg:col-span-7 xl:col-span-7 flex flex-col justify-between bg-slate-50/40 px-6 py-8 sm:px-10 lg:px-16">

            <!-- Mobile Header (shown on < lg) -->
            <div class="flex lg:hidden items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#FFB800] text-[#072457] flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-cube text-sm"></i>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-base text-slate-900">Kumwell CC</div>
                        <div class="text-[10.5px] font-medium text-slate-500">Digital Systems Hub</div>
                    </div>
                </a>
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-100 border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-700 hover:text-[#0B3D8D] shadow-xs transition-colors">
                    <i class="fa-solid fa-house text-xs text-[#0B3D8D]"></i>
                    <span>หน้าหลัก</span>
                </a>
            </div>

            <!-- Desktop Top Right: Home Button -->
            <div class="hidden lg:flex items-center justify-end">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-white hover:bg-slate-100 border border-slate-200 text-sm font-semibold text-slate-700 hover:text-[#0B3D8D] shadow-sm transition-colors">
                    <i class="fa-solid fa-house text-sm text-[#0B3D8D]"></i>
                    <span>หน้าหลัก</span>
                </a>
            </div>

            <!-- Centered Form Container -->
            <div class="w-full max-w-[420px] mx-auto my-auto py-8">

                <!-- Heading -->
                <div class="mb-8">
                    <div class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0B3D8D] mb-2">
                        Employee Sign-In
                    </div>
                    <h1 class="text-2xl sm:text-[28px] font-bold text-slate-900 tracking-tight">
                        เข้าสู่ระบบ Kumwell CC
                    </h1>
                    <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                        กรอกรหัสพนักงานและรหัสผ่านของคุณเพื่อเข้าใช้งานระบบ
                    </p>
                </div>

                <!-- Error Alert -->
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200/90 text-xs text-rose-700 flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-exclamation text-[10px]"></i>
                        </div>
                        <div class="space-y-1 leading-relaxed">
                            @foreach ($errors->all() as $error)
                                <div class="font-medium">{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login.submit') }}" id="loginForm" class="space-y-5">
                    @csrf

                    <!-- Employee Code / Username -->
                    <div>
                        <label for="emp_code" class="block text-xs font-semibold text-slate-700 mb-2">
                            รหัสพนักงาน หรือ ชื่อผู้ใช้ <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                <i class="fa-regular fa-id-badge text-[15px]"></i>
                            </span>
                            <input id="emp_code" name="emp_code" type="text" value="{{ old('emp_code') }}"
                                   required autofocus autocomplete="username"
                                   placeholder="กรอกรหัสพนักงานหรือชื่อผู้ใช้"
                                   class="w-full h-12 pl-10 pr-4 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs focus:outline-none focus:border-[#0B3D8D] focus:ring-4 focus:ring-[#0B3D8D]/10 transition-all">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-semibold text-slate-700">
                                รหัสผ่าน <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-slate-400">ใช้รหัสเดียวกับระบบพนักงาน</span>
                        </div>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-lock text-[13px]"></i>
                            </span>
                            <input id="password" name="password" type="password"
                                   required autocomplete="current-password"
                                   placeholder="กรอกรหัสผ่านของคุณ"
                                   class="w-full h-12 pl-10 pr-12 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs focus:outline-none focus:border-[#0B3D8D] focus:ring-4 focus:ring-[#0B3D8D]/10 transition-all">
                            <button type="button" id="togglePassword" title="แสดง/ซ่อนรหัสผ่าน" aria-label="แสดงหรือซ่อนรหัสผ่าน"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors">
                                <i class="fa-regular fa-eye text-sm" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1">
                        <button type="submit" id="submitBtn"
                                class="w-full h-12 rounded-xl bg-[#0B3D8D] hover:bg-[#082E6B] active:scale-[0.99] text-white text-sm font-semibold transition-all flex items-center justify-center gap-2 shadow-md shadow-[#0B3D8D]/20">
                            <span id="submitLabel">เข้าสู่ระบบ</span>
                            <i class="fa-solid fa-arrow-right text-xs" id="submitIcon"></i>
                        </button>
                    </div>
                </form>

                <!-- Security Assurance Strip -->
                <div class="mt-8 pt-6 border-t border-slate-200/80 flex items-center gap-3 text-xs text-slate-500">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-200/70 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-halved text-xs"></i>
                    </div>
                    <div class="leading-snug">
                        <div class="font-semibold text-slate-700 text-[12px]">ยืนยันตัวตนอย่างปลอดภัย</div>
                        <div class="text-[11px] text-slate-400">ตรวจสอบสิทธิ์กับฐานข้อมูลพนักงาน Kumwell ด้วยการเข้ารหัส Bcrypt</div>
                    </div>
                </div>
            </div>

            <!-- Subtle Bottom Footer -->
            <footer class="text-center lg:text-left text-[11px] text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2 pt-4">
                <span>© {{ date('Y') }} Kumwell Corporation Public Company Limited</span>
                <span>Corporate Communications (CC)</span>
            </footer>
        </main>

    </div>

    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            const label = document.getElementById('submitLabel');
            const icon = document.getElementById('submitIcon');
            if (btn && label && icon) {
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-wait');
                label.textContent = 'กำลังตรวจสอบข้อมูล...';
                icon.className = 'fa-solid fa-circle-notch fa-spin text-xs';
            }
        });
    </script>
</body>
</html>
