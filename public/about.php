<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Attendance Management System</title>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="./output.css">
    <style>
        @keyframes revealUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reveal {
            animation: revealUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
            opacity: 0;
        }

        .delay-2 {
            animation-delay: 0.2s;
            opacity: 0;
        }
    </style>
</head>

<body class="bg-regBg font-sans text-regBlue antialiased min-h-screen flex flex-col custom-scroll">

    <!-- Header Consistency -->
    <header class="bg-white border-b border-regBorder px-6 py-4">
        <?php include "./includes/navbar.php" ?>
    </header>

    <main class="flex-1 w-full max-w-5xl mx-auto px-6 py-16">

        <!-- 1. Center Brand Identity -->
        <section class="text-center mb-20 reveal">
            <div class="mb-4">
                <!-- Placeholder Logo -->
                <div class="mx-auto flex items-center justify-center gap-x-4">
                    <img src="./assets/img/logo/CAST-INTERNSHIP-ORG-LOGO.png" alt="Cast Internship Logo"
                        class="w-36 h-36 object-contain rounded-full border-4 border-goldPrimary p-2 bg-white shadow-lg">
                    <img src="./assets/img/logo/CAST-LOGO.jpg" alt="Cast Internship Logo"
                        class="w-36 h-36 object-contain rounded-full border-4 border-goldPrimary p-2 bg-white shadow-lg">
                </div>
                <div
                    class="absolute -inset-1 border border-goldSoft rounded-[2.5rem] group-hover:rounded-2xl transition-all opacity-50">
                </div>
            </div>
            <h2 class="font-heading text-4xl font-bold text-regBlue tracking-tight mb-4">Internship Attendance
                <br /><span class="text-goldPrimary">Management System</span>
            </h2>
            <p class="max-w-xl mx-auto text-slate-500 leading-relaxed">
                A purpose-built digital infrastructure designed to formalize time-tracking, student registration, and
                administrative reporting within a single, high-fidelity portal. Built for CAST Internship Organization
                and for its Interns under the College of Arts, Sciences, and Technologies(CAST).
            </p>
        </section>

        <!-- 2. The Core Workflow (Industry Standard Structure) -->
        <section class="mb-24">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Step 1: Event Creation -->
                <div class="reveal delay-1">
                    <div
                        class="bg-white p-8 rounded-2xl border border-regBorder h-full flex flex-col hover:border-goldPrimary transition-colors group">
                        <div class="text-goldPrimary mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="font-heading font-bold text-lg mb-2">Event Setup</h3>
                        <p class="text-sm text-slate-500 leading-relaxed mb-4">Initialize internship sessions with
                            unique identifiers, enabling specific tracking windows for different departments or
                            workshops.</p>
                        <div
                            class="mt-auto pt-4 text-[10px] font-black uppercase text-slate-300 group-hover:text-goldDark transition-colors">
                            Phase 01: Orchestration</div>
                    </div>
                </div>

                <!-- Step 2: Time-In/Time-Out Logging -->
                <div class="reveal delay-1" style="animation-delay: 0.2s;">
                    <div
                        class="bg-white p-8 rounded-2xl border border-regBorder h-full flex flex-col hover:border-goldPrimary transition-colors group">
                        <div class="text-goldPrimary mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="font-heading font-bold text-lg mb-2">Registration & Logging</h3>
                        <p class="text-sm text-slate-500 leading-relaxed mb-4">Enroll students into active events with
                            precision. Capture absolute 'Time-In' and 'Time-Out' data to ensure rendering accuracy.</p>
                        <div
                            class="mt-auto pt-4 text-[10px] font-black uppercase text-slate-300 group-hover:text-goldDark transition-colors">
                            Phase 02: Verification</div>
                    </div>
                </div>

                <!-- Step 3: Exported List -->
                <div class="reveal delay-1" style="animation-delay: 0.3s;">
                    <div
                        class="bg-white p-8 rounded-2xl border border-regBorder h-full flex flex-col hover:border-goldPrimary transition-colors group">
                        <div class="text-goldPrimary mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 17v-2a4 4 0 00-4-4H5m11 2a4 4 0 014 4v2m-3-3l3 3m0 0l3-3m-3 3V7"></path>
                            </svg>
                        </div>
                        <h3 class="font-heading font-bold text-lg mb-2">Data Intelligence</h3>
                        <p class="text-sm text-slate-500 leading-relaxed mb-4">Generate comprehensive attendance lists.
                            Export structured data for official documentation and performance evaluation.</p>
                        <div
                            class="mt-auto pt-4 text-[10px] font-black uppercase text-slate-300 group-hover:text-goldDark transition-colors">
                            Phase 03: Reporting</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 3. Ecosystem & Future Growth (Replacing Reliability Section) -->
        <section class="reveal delay-2">
            <div
                class="reg-card !bg-regBlue !border-none !p-10 flex flex-col md:flex-row items-center gap-10 overflow-hidden relative">
                <!-- Abstract Background Detail -->
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>

                <div class="flex-1 z-10 text-center md:text-left">
                    <h3 class="font-heading text-2xl font-bold text-white mb-4">Institutional Ecosystem</h3>
                    <p class="text-regWhite/70 text-sm leading-relaxed mb-6">
                        This system is designed as a modular core for organizational growth. Beyond attendance, the
                        architecture is prepared for integration with broader institutional lifecycles—supporting
                        long-term data archiving, student performance analytics, and administrative resource planning.
                    </p>
                    <div class="flex flex-wrap justify-center md:justify-start gap-3">
                        <span
                            class="px-3 py-1 rounded-md bg-white/10 text-[10px] font-bold text-goldSoft uppercase tracking-widest border border-white/10">Modular
                            Core</span>
                        <span
                            class="px-3 py-1 rounded-md bg-white/10 text-[10px] font-bold text-goldSoft uppercase tracking-widest border border-white/10">Future
                            Ready</span>
                        <span
                            class="px-3 py-1 rounded-md bg-white/10 text-[10px] font-bold text-goldSoft uppercase tracking-widest border border-white/10">Lifecycle
                            Support</span>
                    </div>
                </div>

                <div class="w-full md:w-auto z-10">
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 text-center">
                        <p class="text-[10px] font-black uppercase tracking-widest text-goldPrimary mb-1">Growth Scale
                        </p>
                        <p class="text-white font-heading font-bold text-lg">Institutional</p>
                        <hr class="my-3 border-white/10">
                        <p class="text-[10px] font-black uppercase tracking-widest text-goldPrimary mb-1">System Path
                        </p>
                        <p class="text-white font-heading font-bold text-lg">Evolutionary</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Footer Attribution -->
        <div class="flex items-center justify-end text-right gap-6 mt-8 delay-3 reveal">
            <a href="https://github.com/DrRickx" target="_blank" class="flex items-center gap-2 group">
                <div class="p-2 rounded-lg bg-slate-50 group-hover:bg-regBlue transition-colors">
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.627-5.373-12-12-12z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span
                        class="text-[9px] font-black uppercase text-slate-400 tracking-widest leading-none">Developer</span>
                    <span
                        class="text-xs font-bold text-regBlue group-hover:text-goldDark transition-colors">@DrRickx</span>
                </div>
            </a>
        </div>

    </main>

</body>

</html>