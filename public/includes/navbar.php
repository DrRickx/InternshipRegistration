<?php
// Dynamic Path Logic
$base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$project_path = (strpos($base_url, 'public') !== false) ? dirname($base_url) : $base_url;
$current_page = basename($_SERVER['PHP_SELF']);

$nav_items = [
    'events.php' => 'Events',
    'students.php' => 'Students',
    'about.php' => 'About'
];
?>

<style>
    #mobile-menu {
        transition: max-height 0.3s ease-in-out, opacity 0.2s ease-in-out;
        max-height: 0;
        opacity: 0;
        overflow: hidden;
    }

    #mobile-menu.open {
        max-height: 300px;
        opacity: 1;
    }
</style>

<nav class="bg-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <!-- LEFT SIDE: Branding -->
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                <!-- Brand Name -->
                <a href="home.php" class="group block">
                    <h1
                        class="font-heading text-xl md:text-2xl font-extrabold tracking-tight text-regBlue leading-none">
                        CAST <span class="text-goldPrimary">Internship</span>
                    </h1>
                    <p
                        class="text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em] mt-0.5 group-hover:text-regBlue transition-colors">
                        Organization
                    </p>
                </a>

                <!-- Divider (Hidden on mobile) -->
                <div class="hidden md:block h-10 w-[2px] bg-slate-200"></div>

                <!-- Subtitle System Info -->
                <div class="flex flex-col justify-center">
                    <span class="text-xs md:text-sm font-medium text-slate-600 leading-tight">
                        Real-Time Attendance <span class="text-regBlue/80">& Monitoring</span>
                    </span>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">System Active</span>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE: Desktop Navigation (Hidden on small screens) -->
            <!-- Fixed: Added 'space-x-8' to separate the links -->
            <div class="hidden md:flex items-center space-x-8">
                <?php foreach ($nav_items as $url => $label):
                    $active = ($current_page == $url);
                    ?>
                    <a href="<?= $url ?>" class="group flex flex-col items-center">
                        <span
                            class="text-sm font-semibold transition-colors duration-200 <?= $active ? 'text-regBlue' : 'text-slate-600 hover:text-regBlue' ?>">
                            <?= $label ?>
                        </span>
                        <div
                            class="h-0.5 w-full bg-goldPrimary transition-all duration-300 <?= $active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' ?>">
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- BURGER BUTTON (Hidden on desktop) -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-toggle" type="button" class="p-2 text-regBlue focus:outline-none">
                    <svg id="hamburger-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 hidden" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobile-menu" class="md:hidden border-t border-slate-50">
            <div class="flex flex-col space-y-1 py-4">
                <?php foreach ($nav_items as $url => $label):
                    $active = ($current_page == $url);
                    ?>
                    <a href="<?= $url ?>"
                        class="px-4 py-3 rounded-lg text-base font-bold transition-colors <?= $active ? 'bg-blue-50 text-regBlue' : 'text-slate-600 hover:bg-slate-50' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('mobile-menu-toggle');
        const menu = document.getElementById('mobile-menu');
        const hamIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        btn.addEventListener('click', () => {
            const isOpen = menu.classList.contains('open');
            if (!isOpen) {
                menu.classList.add('open');
                hamIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                menu.classList.remove('open');
                hamIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        });
    });
</script>