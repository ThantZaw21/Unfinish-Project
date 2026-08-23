<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieVault — Premier Cinema Experience</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            500: '#E50914',
                            600: '#B80710',
                            glow: 'rgba(229, 9, 20, 0.15)'
                        },
                        surface: {
                            DEFAULT: '#0A0A0B',
                            card: '#121215',
                            border: 'rgba(255, 255, 255, 0.08)'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #E50914;
        }
    </style>
</head>

<body
    class="bg-[#0A0A0B] text-slate-100 font-sans antialiased selection:bg-brand-500 selection:text-white min-h-screen flex flex-col">

    <!-- =====================================================
         NAVBAR
    ====================================================== -->
    <header class="fixed top-0 inset-x-0 z-50 px-4 py-4 sm:px-8">
        <nav
            class="mx-auto max-w-7xl h-14 px-5 rounded-2xl bg-[#0A0A0B]/70 backdrop-blur-xl border border-white/10 flex items-center justify-between shadow-2xl">

            <a href="#" class="flex items-center gap-2 group">
                <div
                    class="h-8 w-8 rounded-lg bg-gradient-to-tr from-brand-600 to-brand-500 flex items-center justify-center shadow-lg shadow-brand-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" class="w-4 h-4 text-white">
                        <path d="M4 4h16v4H4z" />
                        <path d="M4 8v12h16V8" />
                        <path d="m8 4 2 4" />
                        <path d="m13 4 2 4" />
                        <path d="m18 4 2 4" />
                    </svg>
                </div>
                <span class="text-base font-extrabold tracking-tight">Movie<span
                        class="text-brand-500">Vault</span></span>
            </a>

            <div class="hidden md:flex items-center gap-7 text-xs font-semibold tracking-wide uppercase text-slate-400">
                <a href="#" class="text-white hover:text-brand-500 transition">Home</a>
                <a href="#movies" class="hover:text-white transition">Trending</a>
                <a href="#continue" class="hover:text-white transition">Continue</a>
                <a href="#genres" class="hover:text-white transition">Genres</a>
            </div>

            <div class="flex items-center gap-3">
                <button class="p-2 text-slate-400 hover:text-white transition rounded-lg hover:bg-white/5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </button>

                <div class="h-5 w-[1px] bg-white/10 hidden sm:block"></div>

                <div
                    class="flex items-center gap-2.5 pl-1 py-1 pr-3 rounded-full bg-white/5 border border-white/10 hover:border-white/20 transition cursor-pointer">
                    <span class="text-xs font-semibold text-slate-200">
                        <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>
                </div>
            </div>
        </nav>
    </header>

    <!-- =====================================================
         HERO SECTION (Website Description & Features)
    ====================================================== -->
    <section
        class="relative min-h-[85vh] flex items-center justify-center pt-28 pb-16 px-4 sm:px-8 overflow-hidden bg-[#0A0A0B]">

        <div
            class="absolute -top-24 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-gradient-to-tr from-brand-500/20 via-red-600/10 to-transparent rounded-full blur-[140px] pointer-events-none">
        </div>

        <div class="relative z-10 max-w-7xl w-full mx-auto text-center space-y-8">

            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500/10 border border-brand-500/30 text-brand-500 text-xs font-bold tracking-wider uppercase backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                Next-Gen Cinema Streaming
            </div>

            <h1
                class="text-5xl sm:text-7xl lg:text-8xl font-black tracking-tighter uppercase leading-[0.95] text-white max-w-5xl mx-auto">
                YOUR ULTIMATE <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 via-red-400 to-amber-300">
                    CINEMATIC VAULT
                </span>
            </h1>

            <p class="text-slate-400 text-base sm:text-xl leading-relaxed max-w-2xl mx-auto font-normal">
                Stream thousands of blockbuster movies, indie gems, and high-definition series in Ultra HD with zero ads
                and instant cross-device playback.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <button
                    class="px-8 py-4 rounded-xl bg-gradient-to-r from-brand-500 to-brand-600 text-white font-bold text-sm tracking-wide transition duration-300 flex items-center gap-3 shadow-[0_0_25px_rgba(229,9,20,0.4)] hover:scale-[1.02]">
                    EXPLORE CATALOG
                </button>
                <button
                    class="px-6 py-4 rounded-xl bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold text-sm backdrop-blur-xl transition duration-300 hover:scale-[1.02]">
                    VIEW FEATURES
                </button>
            </div>

            <!-- Website Feature Badges -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto pt-8 border-t border-white/10">
                <div class="p-4 rounded-xl bg-surface-card border border-surface-border text-center space-y-1">
                    <p class="text-xl font-bold text-white">10,000+</p>
                    <p class="text-xs text-slate-400">Movies & Series</p>
                </div>
                <div class="p-4 rounded-xl bg-surface-card border border-surface-border text-center space-y-1">
                    <p class="text-xl font-bold text-white">4K UHD</p>
                    <p class="text-xs text-slate-400">HDR Quality</p>
                </div>
                <div class="p-4 rounded-xl bg-surface-card border border-surface-border text-center space-y-1">
                    <p class="text-xl font-bold text-white">0% Ads</p>
                    <p class="text-xs text-slate-400">Uninterrupted Play</p>
                </div>
                <div class="p-4 rounded-xl bg-surface-card border border-surface-border text-center space-y-1">
                    <p class="text-xl font-bold text-white">Instant Sync</p>
                    <p class="text-xs text-slate-400">Multi-Device Access</p>
                </div>
            </div>

        </div>
    </section>

    <!-- =====================================================
         MAIN CONTENT AREA
    ====================================================== -->
    <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 space-y-20 pb-20 w-full">

        <!-- TRENDING MOVIES SECTION -->
        <section id="movies" class="space-y-6">
            <div class="flex items-end justify-between border-b border-surface-border pb-4">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">Released Movies</h2>
                    <p class="text-xs text-slate-400 mt-1">Curated highly-rated releases for this week</p>
                </div>
                <!-- <a href="#"
                    class="text-xs font-semibold text-brand-500 hover:text-brand-600 transition flex items-center gap-1">
                    View All <span>→</span>
                </a> -->
            </div>
            <div class="flex gap-6 overflow-x-auto pb-4 custom-scrollbar">

                <?php foreach ($movies as $movie): ?>

                    <div
                        class="group min-w-[220px] max-w-[220px] bg-surface-card rounded-2xl border border-surface-border overflow-hidden hover:border-brand-500/50 transition duration-300 hover:-translate-y-1 cursor-pointer">

                        <div class="relative h-72 overflow-hidden">

                            <img src="<?= htmlspecialchars($movie->getImage()) ?>"
                                alt="<?= htmlspecialchars($movie->getTitle()) ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            <div class="absolute inset-0 bg-gradient-to-t from-surface-card via-transparent to-transparent">
                            </div>

                            <span
                                class="absolute top-3 right-3 text-xs font-bold px-2 py-1 rounded-md bg-black/60 backdrop-blur-md text-amber-400 border border-white/10">
                                ★ <?= htmlspecialchars($movie->getRating()) ?>
                            </span>

                        </div>

                        <div class="p-4">

                            <h3 class="font-bold text-sm truncate">
                                <?= htmlspecialchars($movie->getTitle()) ?>
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                <?= htmlspecialchars($movie->getGenre()) ?>
                                ·
                                <?= htmlspecialchars($movie->getReleaseYear()) ?>
                            </p>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- CONTINUE WATCHING -->
        <section id="continue" class="space-y-6">
            <div class="border-b border-surface-border pb-4">
                <h2 class="text-2xl font-bold tracking-tight">Continue Watching</h2>
                <p class="text-xs text-slate-400 mt-1">Pick up right where you left off</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Item 1 -->
                <div
                    class="group bg-surface-card rounded-2xl border border-surface-border p-4 hover:border-white/20 transition duration-300 flex flex-col justify-between">
                    <div class="relative h-40 rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=500&q=85"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition"></div>
                        <button
                            class="absolute inset-0 m-auto w-10 h-10 rounded-full bg-brand-500 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 shadow-lg scale-90 group-hover:scale-100">
                            ▶
                        </button>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-sm font-semibold mb-1">
                            <h3>The Forgotten City</h3>
                            <span class="text-xs text-slate-400">68%</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-3">Adventure · 2026</p>
                        <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full bg-brand-500 rounded-full" style="width: 68%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div
                    class="group bg-surface-card rounded-2xl border border-surface-border p-4 hover:border-white/20 transition duration-300 flex flex-col justify-between">
                    <div class="relative h-40 rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=500&q=85"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition"></div>
                        <button
                            class="absolute inset-0 m-auto w-10 h-10 rounded-full bg-brand-500 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 shadow-lg scale-90 group-hover:scale-100">
                            ▶
                        </button>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-sm font-semibold mb-1">
                            <h3>Last Night</h3>
                            <span class="text-xs text-slate-400">42%</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-3">Drama · 2025</p>
                        <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full bg-brand-500 rounded-full" style="width: 42%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div
                    class="group bg-surface-card rounded-2xl border border-surface-border p-4 hover:border-white/20 transition duration-300 flex flex-col justify-between">
                    <div class="relative h-40 rounded-xl overflow-hidden mb-4">
                        <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=500&q=85"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition"></div>
                        <button
                            class="absolute inset-0 m-auto w-10 h-10 rounded-full bg-brand-500 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 shadow-lg scale-90 group-hover:scale-100">
                            ▶
                        </button>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-sm font-semibold mb-1">
                            <h3>Into The Wild</h3>
                            <span class="text-xs text-slate-400">81%</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-3">Documentary · 2024</p>
                        <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full bg-brand-500 rounded-full" style="width: 81%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- GENRES -->
        <section id="genres" class="space-y-6">
            <div class="border-b border-surface-border pb-4">
                <h2 class="text-2xl font-bold tracking-tight">Explore Genres</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Action</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Comedy</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Horror</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Sci-Fi</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Romance</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Mystery</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Animation</a>
                <a href="#"
                    class="px-5 py-2.5 rounded-xl bg-surface-card border border-surface-border text-sm font-medium hover:border-brand-500 hover:bg-brand-500/10 hover:text-white transition duration-300">Documentary</a>
            </div>
        </section>

    </main>

    <!-- =====================================================
         FOOTER
    ====================================================== -->
    <footer class="mt-auto border-t border-surface-border bg-black/40 py-8">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="font-bold text-sm text-slate-300">
                Movie<span class="text-brand-500">Vault</span>
            </div>
            <p>© 2026 MovieVault. Designed with precision.</p>
        </div>
    </footer>

</body>

</html>