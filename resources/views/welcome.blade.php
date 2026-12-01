<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172e47">
    <title>{{ config('app.name', 'Institute ERP') }} — Institute Management</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f9fc] text-slate-900 antialiased">
    <div class="relative overflow-hidden">
        <div class="absolute -top-44 right-[-9rem] h-[34rem] w-[34rem] rounded-full bg-[#e6f3ef] blur-3xl"></div>
        <div class="absolute top-72 left-[-14rem] h-80 w-80 rounded-full bg-[#edf3fb] blur-3xl"></div>

        <header class="relative z-20 border-b border-slate-200/70 bg-white/90 backdrop-blur">
            <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-xl bg-[#172e47] text-white shadow-sm">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M3 21h18M5 21V9l7-4 7 4v12M9 21v-6h6v6M8 10h8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>
                        <span class="block text-[17px] font-bold leading-tight text-[#172e47]">Institute ERP</span>
                        <span class="block text-xs font-medium text-slate-500">Academic Management Suite</span>
                    </span>
                </a>

                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#172e47] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#213d5a] sm:px-5">
                            Open Dashboard
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-semibold text-slate-700 transition hover:text-[#172e47] sm:px-4">
                                Sign in
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-[#172e47] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#213d5a] sm:px-5">
                                Get started
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>
        </header>

        <main class="relative z-10">
            <section class="mx-auto grid max-w-7xl items-center gap-12 px-5 pb-16 pt-14 sm:px-8 lg:grid-cols-[0.92fr_1.08fr] lg:pb-24 lg:pt-20">
                <div>
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#beded4] bg-white px-3.5 py-2 text-xs font-bold uppercase tracking-[0.14em] text-[#2d6d60] shadow-sm">
                        <span class="size-2 rounded-full bg-[#42a58f]"></span>
                        Smart campus operations
                    </div>
                    <h1 class="max-w-2xl text-4xl font-bold leading-[1.08] tracking-tight text-[#172e47] sm:text-5xl lg:text-[64px]">
                        Everything your institute needs,<br class="hidden lg:block">
                        <span class="text-[#2d7d69]">in one place.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                        Manage students, faculty, admissions, attendance, examinations, fees and reports from one secure academic workspace.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#172e47] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_10px_24px_rgba(23,46,71,.18)] transition hover:-translate-y-0.5 hover:bg-[#213d5a]">
                                Open Dashboard
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 10h12M11 5l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#172e47] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_10px_24px_rgba(23,46,71,.18)] transition hover:-translate-y-0.5 hover:bg-[#213d5a]">
                                Sign in to ERP
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 10h12M11 5l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @endauth
                        <a href="#modules" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                            Explore modules
                        </a>
                    </div>

                    <div class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-500">
                        <span class="flex items-center gap-2"><span class="grid size-5 place-items-center rounded-full bg-[#dff1eb] text-[#2d7d69]">✓</span> Role-based access</span>
                        <span class="flex items-center gap-2"><span class="grid size-5 place-items-center rounded-full bg-[#dff1eb] text-[#2d7d69]">✓</span> Real-time reporting</span>
                    </div>
                </div>

                <div class="relative lg:pl-5">
                    <div class="absolute -bottom-7 -right-3 h-28 w-28 rounded-full bg-[#f3c66c]/40 blur-2xl"></div>
                    <div class="relative rounded-2xl border border-slate-200 bg-white p-2 shadow-[0_24px_70px_rgba(36,55,79,.14)]">
                        <div class="overflow-hidden rounded-xl bg-[#f2f5f8]">
                            <div class="flex h-11 items-center justify-between border-b border-slate-200 bg-white px-4">
                                <div class="flex items-center gap-2">
                                    <span class="size-2.5 rounded-full bg-[#ef8176]"></span><span class="size-2.5 rounded-full bg-[#ecc86a]"></span><span class="size-2.5 rounded-full bg-[#72bd9e]"></span>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-400">ACADEMIC OVERVIEW</span>
                                <div class="size-7 rounded-full bg-[#d8e5ee]"></div>
                            </div>
                            <div class="grid min-h-[410px] grid-cols-[82px_1fr]">
                                <aside class="border-r border-slate-200 bg-[#172e47] p-3">
                                    <div class="mb-6 flex justify-center"><div class="grid size-8 place-items-center rounded-lg bg-white/10 text-white">IM</div></div>
                                    <div class="space-y-2">
                                        <div class="h-8 rounded-md bg-white/15"></div><div class="h-8 rounded-md bg-white/[0.05]"></div><div class="h-8 rounded-md bg-white/[0.05]"></div><div class="h-8 rounded-md bg-white/[0.05]"></div><div class="h-8 rounded-md bg-white/[0.05]"></div>
                                    </div>
                                </aside>
                                <div class="p-5 sm:p-6">
                                    <div class="mb-5 flex items-end justify-between">
                                        <div><div class="text-[11px] font-medium text-slate-400">Good morning</div><div class="mt-1 text-lg font-bold text-[#172e47]">Academic Dashboard</div></div>
                                        <div class="rounded-md bg-white px-3 py-2 text-[10px] font-semibold text-slate-500 shadow-sm">2025–26</div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2 sm:gap-3">
                                        <div class="rounded-lg bg-white p-3 shadow-sm"><div class="text-[9px] font-semibold text-slate-400">STUDENTS</div><div class="mt-2 text-xl font-bold text-[#172e47]">2,842</div><div class="mt-1 text-[9px] text-[#2d7d69]">↑ 8.4%</div></div>
                                        <div class="rounded-lg bg-white p-3 shadow-sm"><div class="text-[9px] font-semibold text-slate-400">FACULTY</div><div class="mt-2 text-xl font-bold text-[#172e47]">186</div><div class="mt-1 text-[9px] text-[#2d7d69]">94% active</div></div>
                                        <div class="rounded-lg bg-white p-3 shadow-sm"><div class="text-[9px] font-semibold text-slate-400">ATTENDANCE</div><div class="mt-2 text-xl font-bold text-[#172e47]">92%</div><div class="mt-1 text-[9px] text-[#2d7d69]">This month</div></div>
                                    </div>
                                    <div class="mt-3 grid grid-cols-[1.45fr_1fr] gap-3">
                                        <div class="rounded-lg bg-white p-4 shadow-sm">
                                            <div class="mb-5 flex justify-between text-[10px] font-bold text-slate-500"><span>Student enrollment</span><span>•••</span></div>
                                            <div class="flex h-36 items-end justify-between gap-2 border-b border-slate-100 px-1">
                                                <div class="w-full rounded-t bg-[#d7e6e1]" style="height:48%"></div><div class="w-full rounded-t bg-[#bdd7cf]" style="height:62%"></div><div class="w-full rounded-t bg-[#95beb1]" style="height:55%"></div><div class="w-full rounded-t bg-[#6ba18f]" style="height:78%"></div><div class="w-full rounded-t bg-[#3d846f]" style="height:68%"></div><div class="w-full rounded-t bg-[#2d6d60]" style="height:88%"></div>
                                            </div>
                                        </div>
                                        <div class="rounded-lg bg-white p-4 shadow-sm">
                                            <div class="text-[10px] font-bold text-slate-500">Fee collection</div>
                                            <div class="mx-auto mt-5 grid size-24 place-items-center rounded-full" style="background:conic-gradient(#3d846f 0 78%,#e8eeeb 78% 100%)"><div class="grid size-[72px] place-items-center rounded-full bg-white text-center"><div><b class="block text-lg text-[#172e47]">78%</b><span class="text-[8px] text-slate-400">collected</span></div></div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="modules" class="border-y border-slate-200 bg-white">
                <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:py-16">
                    <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                        <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-[#2d7d69]">Core modules</p><h2 class="mt-2 text-2xl font-bold text-[#172e47] sm:text-3xl">One platform. Every department.</h2></div>
                        <p class="max-w-md text-sm leading-6 text-slate-500">Connected workflows keep your campus records accurate and accessible.</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @php
                            $modules = [
                                ['title'=>'Student Management','text'=>'Admissions, profiles, sections and records','icon'=>'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM5 21v-2a7 7 0 0 1 14 0v2'],
                                ['title'=>'Attendance','text'=>'Daily tracking and absence reports','icon'=>'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1ZM8 13l2 2 6-5'],
                                ['title'=>'Examination','text'=>'Timetables, marks and report cards','icon'=>'M9 3h6l4 4v14H5V3h4ZM14 3v5h5M8 12h8M8 16h8'],
                                ['title'=>'Fee Management','text'=>'Invoices, receipts and collections','icon'=>'M4 7h16v12H4V7ZM7 7V4h10v3M8 12h8M8 15h5'],
                            ];
                        @endphp
                        @foreach ($modules as $module)
                            <article class="group rounded-xl border border-slate-200 p-5 transition hover:-translate-y-1 hover:border-[#b8d7cf] hover:shadow-lg hover:shadow-slate-200/60">
                                <div class="grid size-11 place-items-center rounded-lg bg-[#edf6f3] text-[#2d7d69]">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $module['icon'] }}"/></svg>
                                </div>
                                <h3 class="mt-4 font-bold text-[#172e47]">{{ $module['title'] }}</h3>
                                <p class="mt-1.5 text-sm leading-6 text-slate-500">{{ $module['text'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        <footer class="mx-auto flex max-w-7xl items-center justify-between px-5 py-6 text-xs text-slate-400 sm:px-8">
            <span>© {{ date('Y') }} Institute ERP</span>
            <span>Secure academic management</span>
        </footer>
    </div>
</body>
</html>
