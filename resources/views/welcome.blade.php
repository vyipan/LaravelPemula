<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Sinau Laravel</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap');
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    code, .font-mono { font-family: 'Fira Code', monospace; }

    .reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .delay-100 { transition-delay: 0.1s; }
    .delay-200 { transition-delay: 0.2s; }
    .delay-300 { transition-delay: 0.3s; }
    .delay-400 { transition-delay: 0.4s; }
    .delay-500 { transition-delay: 0.5s; }

    .hero-bg {
      background-color: #fff;
      background-image:
        radial-gradient(ellipse at 20% 50%, rgba(132,204,22,0.08) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(132,204,22,0.06) 0%, transparent 50%);
    }
    .dark .hero-bg {
      background-color: #111827;
      background-image:
        radial-gradient(ellipse at 20% 50%, rgba(132,204,22,0.07) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(132,204,22,0.05) 0%, transparent 50%);
    }
    .btn-glow:hover { box-shadow: 0 0 20px rgba(101,163,13,0.45); }
    .navbar-blur { backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }

    @keyframes marquee { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
    .marquee-track { animation: marquee 22s linear infinite; display:flex; width:max-content; }
    .marquee-track:hover { animation-play-state: paused; }

    .testi-card:hover { transform: translateY(-4px); }

    @keyframes shimmer { 0%{background-position:-200% center} 100%{background-position:200% center} }
    .stat-num {
      background: linear-gradient(90deg,#65a30d,#a3e635,#65a30d);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shimmer 3s linear infinite;
    }
  </style>
</head>

<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">

  <!-- NAVBAR -->
  <header class="fixed top-0 left-0 right-0 z-50 navbar-blur bg-white/80 dark:bg-gray-900/80 border-b border-gray-100 dark:border-gray-800 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">

        <a href="#" class="flex items-center gap-2">
          <div class="w-8 h-8 bg-lime-600 dark:bg-lime-500 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
            </svg>
          </div>
          <span class="font-bold text-lg tracking-tight">Sinau<span class="text-lime-600 dark:text-lime-400">Laravel</span></span>
        </a>

        <nav class="hidden md:flex items-center gap-8">
          <a href="#features" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-lime-600 dark:hover:text-lime-400 transition-colors">Features</a>
          <a href="#testimonials" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-lime-600 dark:hover:text-lime-400 transition-colors">Testimonials</a>
          <a href="#pricing" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-lime-600 dark:hover:text-lime-400 transition-colors">Pricing</a>
          <a href="https://www.youtube.com/watch?v=7mrwndoqyMk" target="_blank" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-lime-600 dark:hover:text-lime-400 transition-colors">Docs</a>
        </nav>

        <div class="flex items-center gap-3">
          <button id="darkToggle" aria-label="Toggle dark mode"
            class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <svg class="w-4 h-4 text-gray-600 dark:text-gray-400 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M18.364 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
            </svg>
            <svg class="w-4 h-4 text-gray-600 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
            </svg>
          </button>
          <a href="#" class="hidden sm:inline-flex px-4 py-2 text-sm font-semibold bg-lime-600 dark:bg-lime-500 text-white rounded-lg hover:bg-lime-700 dark:hover:bg-lime-600 btn-glow transition-all duration-300">
            Get Started
          </a>
        </div>

      </div>
    </div>
  </header>


  <!-- HERO -->
  <section class="relative hero-bg min-h-[92vh] flex items-center pt-16 transition-colors duration-300">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-20">
      <div class="max-w-3xl mx-auto text-center">

        <div class="reveal inline-flex items-center gap-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors duration-300 rounded-full px-4 py-2 mb-8 cursor-default">
          <span class="w-2 h-2 bg-lime-500 rounded-full animate-pulse"></span>
          <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Version 3.0 is coming</span>
        </div>

        <h1 class="reveal delay-100 text-4xl sm:text-5xl md:text-6xl font-extrabold text-gray-900 dark:text-white mb-6 leading-tight tracking-tight">
          Build better the website
          <br>
          <span class="text-lime-600 dark:text-lime-400">faster than ever</span>
        </h1>

        <p class="reveal delay-200 text-lg sm:text-xl text-gray-500 dark:text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed">
          please donate before using the tools
        </p>

        <div class="reveal delay-300 flex flex-col sm:flex-row gap-4 justify-center mb-14">
          <button class="px-8 py-3 bg-lime-600 dark:bg-lime-500 text-white font-semibold rounded-xl hover:bg-lime-700 dark:hover:bg-lime-600 btn-glow transition-all duration-300 shadow-sm">
            Start free for 1 hour
          </button>
          <button class="px-8 py-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold rounded-xl border border-gray-200 dark:border-gray-700 hover:border-lime-400 dark:hover:border-lime-600 transition-all duration-300 shadow-sm">
            <span class="flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 10v4a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <a href="https://www.youtube.com/watch?v=7mrwndoqyMk" target="_blank">Watch demo video</a>
            </span>
          </button>
        </div>

        <!-- Skeleton Table -->
        <div class="reveal delay-400 w-full bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden animate-pulse">
          <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
            <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-1/4"></div>
          </div>
          <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <div class="px-6 py-4 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700"></div>
                <div class="space-y-2"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-32"></div><div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-24"></div></div>
              </div>
              <div class="space-y-2"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-20"></div><div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-16"></div></div>
              <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-24"></div>
            </div>
            <div class="px-6 py-4 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700"></div>
                <div class="space-y-2"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-28"></div><div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-20"></div></div>
              </div>
              <div class="space-y-2"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-24"></div><div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-20"></div></div>
              <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-24"></div>
            </div>
            <div class="px-6 py-4 flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700"></div>
                <div class="space-y-2"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-36"></div><div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-28"></div></div>
              </div>
              <div class="space-y-2"><div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-16"></div><div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-12"></div></div>
              <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-24"></div>
            </div>
          </div>
          <div class="border-t border-gray-100 dark:border-gray-700 px-6 py-4 flex items-center justify-between">
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-32"></div>
            <div class="flex space-x-2">
              <div class="w-8 h-8 bg-gray-200 dark:bg-gray-700 rounded"></div>
              <div class="w-8 h-8 bg-gray-200 dark:bg-gray-700 rounded"></div>
              <div class="w-8 h-8 bg-gray-200 dark:bg-gray-700 rounded"></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- STATS -->
  <section class="py-20 px-6 bg-white dark:bg-gray-900 border-y border-gray-100 dark:border-gray-800">
    <div class="max-w-6xl mx-auto">
      <div class="text-center max-w-2xl mx-auto mb-14 reveal">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">Our Growth in Numbers</h2>
        <p class="text-gray-500 dark:text-gray-400">Numbers that speak for our commitment to quality and community.</p>
      </div>
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="text-center reveal delay-100"><div class="text-5xl font-extrabold stat-num mb-2">250+</div><div class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Projects Completed</div></div>
        <div class="text-center reveal delay-200"><div class="text-5xl font-extrabold stat-num mb-2">$10M</div><div class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Revenue Generated</div></div>
        <div class="text-center reveal delay-300"><div class="text-5xl font-extrabold stat-num mb-2">15+</div><div class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Awards Won</div></div>
        <div class="text-center reveal delay-400"><div class="text-5xl font-extrabold stat-num mb-2">5</div><div class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Years Experience</div></div>
      </div>
    </div>
  </section>


  <!-- MARQUEE -->
  <div class="bg-gray-50 dark:bg-gray-950 border-b border-gray-100 dark:border-gray-800 py-5 overflow-hidden">
    <div class="marquee-track">
      <div class="flex items-center gap-12 px-6">
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Livewire</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Filament</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Inertia.js</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Tailwind CSS</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Alpine.js</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Sanctum</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Horizon</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Telescope</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Pest PHP</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Volt</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
      </div>
      <div class="flex items-center gap-12 px-6" aria-hidden="true">
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Livewire</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Filament</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Inertia.js</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Tailwind CSS</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Alpine.js</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Sanctum</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Horizon</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Telescope</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Pest PHP</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
        <span class="text-gray-300 dark:text-gray-700 font-bold text-xl">Volt</span><span class="w-1 h-1 rounded-full bg-lime-400"></span>
      </div>
    </div>
  </div>


  <!-- FEATURES -->
  <section id="features" class="bg-gray-50 dark:bg-gray-950 py-24 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
      <div class="text-center max-w-2xl mx-auto mb-16 reveal">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-lime-600 dark:text-lime-400 mb-3">Why Choose Us</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">Everything you need to ship faster</h2>
        <p class="text-gray-500 dark:text-gray-400 text-lg">Powerful tools designed to make your Laravel development experience smooth, fun, and productive.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        <div class="reveal delay-100 group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 hover:border-lime-400 dark:hover:border-lime-600 hover:shadow-xl hover:shadow-lime-100/60 dark:hover:shadow-lime-900/20 transition-all duration-300">
          <div class="w-11 h-11 bg-lime-100 dark:bg-lime-900/40 rounded-xl flex items-center justify-center mb-5 group-hover:bg-lime-200 dark:group-hover:bg-lime-800/50 transition-colors duration-300">
            <svg class="w-6 h-6 text-lime-600 dark:text-lime-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Blazing Fast</h3>
          <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">Optimized for performance from the ground up. No bloat, no unnecessary overhead — just pure speed.</p>
        </div>

        <div class="reveal delay-200 group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 hover:border-lime-400 dark:hover:border-lime-600 hover:shadow-xl hover:shadow-lime-100/60 dark:hover:shadow-lime-900/20 transition-all duration-300">
          <div class="w-11 h-11 bg-lime-100 dark:bg-lime-900/40 rounded-xl flex items-center justify-center mb-5 group-hover:bg-lime-200 dark:group-hover:bg-lime-800/50 transition-colors duration-300">
            <svg class="w-6 h-6 text-lime-600 dark:text-lime-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Fully Customizable</h3>
          <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">Tweak every detail to match your vision. Built with flexibility in mind so you're never boxed in.</p>
        </div>

        <div class="reveal delay-300 group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 hover:border-lime-400 dark:hover:border-lime-600 hover:shadow-xl hover:shadow-lime-100/60 dark:hover:shadow-lime-900/20 transition-all duration-300">
          <div class="w-11 h-11 bg-lime-100 dark:bg-lime-900/40 rounded-xl flex items-center justify-center mb-5 group-hover:bg-lime-200 dark:group-hover:bg-lime-800/50 transition-colors duration-300">
            <svg class="w-6 h-6 text-lime-600 dark:text-lime-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Secure by Default</h3>
          <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">Security best practices baked right in. Ship confidently knowing your app is protected from day one.</p>
        </div>

        <div class="reveal delay-100 group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 hover:border-lime-400 dark:hover:border-lime-600 hover:shadow-xl hover:shadow-lime-100/60 dark:hover:shadow-lime-900/20 transition-all duration-300">
          <div class="w-11 h-11 bg-lime-100 dark:bg-lime-900/40 rounded-xl flex items-center justify-center mb-5 group-hover:bg-lime-200 dark:group-hover:bg-lime-800/50 transition-colors duration-300">
            <svg class="w-6 h-6 text-lime-600 dark:text-lime-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Team Collaboration</h3>
          <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">Work seamlessly with your team. Role management, shared workspaces, and real-time updates included.</p>
        </div>

        <div class="reveal delay-200 group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 hover:border-lime-400 dark:hover:border-lime-600 hover:shadow-xl hover:shadow-lime-100/60 dark:hover:shadow-lime-900/20 transition-all duration-300">
          <div class="w-11 h-11 bg-lime-100 dark:bg-lime-900/40 rounded-xl flex items-center justify-center mb-5 group-hover:bg-lime-200 dark:group-hover:bg-lime-800/50 transition-colors duration-300">
            <svg class="w-6 h-6 text-lime-600 dark:text-lime-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Analytics & Insights</h3>
          <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">Understand your users with built-in analytics. Make smarter decisions backed by real data.</p>
        </div>

        <div class="reveal delay-300 group bg-lime-600 dark:bg-lime-500 rounded-2xl p-6 hover:bg-lime-700 dark:hover:bg-lime-600 hover:shadow-xl hover:shadow-lime-300/40 transition-all duration-300">
          <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center mb-5">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
          </div>
          <h3 class="text-lg font-bold text-white mb-2">Laravel Ready</h3>
          <p class="text-white/80 text-sm leading-relaxed">Pre-configured for Laravel with best practices, folder structure, and starter kits — hit the ground running.</p>
        </div>

      </div>
    </div>
  </section>


  <!-- TESTIMONIALS -->
  <section id="testimonials" class="bg-white dark:bg-gray-900 py-24 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
      <div class="text-center max-w-2xl mx-auto mb-16 reveal">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-lime-600 dark:text-lime-400 mb-3">Testimonials</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">Loved by developers</h2>
        <p class="text-gray-500 dark:text-gray-400">Hear what real Laravel developers say about their experience.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="reveal delay-100 testi-card bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 transition-all duration-300">
          <div class="flex gap-1 mb-4">
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          </div>
          <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed mb-5">"This is hands down the best Laravel learning resource I've found. The code quality is top-notch and the explanations are super clear. Highly recommended!"</p>
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-lime-200 dark:bg-lime-900 flex items-center justify-center font-bold text-lime-700 dark:text-lime-300 text-sm">AW</div>
            <div><div class="text-sm font-semibold text-gray-900 dark:text-white">Andi Wijaya</div><div class="text-xs text-gray-400">Full-stack Developer, Jakarta</div></div>
          </div>
        </div>

        <div class="reveal delay-200 testi-card bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 transition-all duration-300">
          <div class="flex gap-1 mb-4">
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          </div>
          <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed mb-5">"Sinau Laravel saved me months of trial and error. The starter kit is production-ready and everything just works out of the box. 10/10 would recommend."</p>
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-lime-200 dark:bg-lime-900 flex items-center justify-center font-bold text-lime-700 dark:text-lime-300 text-sm">RP</div>
            <div><div class="text-sm font-semibold text-gray-900 dark:text-white">Rizky Pratama</div><div class="text-xs text-gray-400">Backend Engineer, Surabaya</div></div>
          </div>
        </div>

        <div class="reveal delay-300 testi-card bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 transition-all duration-300">
          <div class="flex gap-1 mb-4">
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg class="w-4 h-4 text-lime-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          </div>
          <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed mb-5">"The Livewire + Filament integration is a game-changer. I built a full admin dashboard in a weekend. The code is clean, maintainable, and well-documented."</p>
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-lime-200 dark:bg-lime-900 flex items-center justify-center font-bold text-lime-700 dark:text-lime-300 text-sm">DP</div>
            <div><div class="text-sm font-semibold text-gray-900 dark:text-white">Dewi Putri</div><div class="text-xs text-gray-400">Laravel Developer, Bandung</div></div>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- CTA BANNER -->
  <section class="bg-lime-600 dark:bg-lime-700 py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-lime-500/30 blur-2xl pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-lime-500/30 blur-2xl pointer-events-none"></div>
    <div class="max-w-3xl mx-auto text-center relative reveal">
      <span class="inline-block bg-white/20 text-white text-xs font-bold uppercase tracking-widest rounded-full px-4 py-1.5 mb-6">Limited Time</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4 leading-tight">Start building today.<br>First hour is on us.</h2>
      <p class="text-lime-100 text-lg mb-8">Join thousands of developers who already ship faster with SinauLaravel. No credit card required.</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="#" class="px-8 py-3 bg-white text-lime-700 font-bold rounded-xl hover:bg-lime-50 transition-colors duration-300 shadow-lg">Start for free →</a>
        <a href="https://www.youtube.com/watch?v=7mrwndoqyMk" target="_blank" class="px-8 py-3 bg-white/10 border border-white/30 text-white font-semibold rounded-xl hover:bg-white/20 transition-colors duration-300">Watch the demo</a>
      </div>
    </div>
  </section>


  <!-- FOOTER -->
  <footer class="bg-gray-950 text-gray-400 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">

        <div class="md:col-span-2">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 bg-lime-600 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
            </div>
            <span class="font-bold text-lg text-white">Sinau<span class="text-lime-400">Laravel</span></span>
          </div>
          <p class="text-sm text-gray-500 leading-relaxed max-w-xs">Learn Laravel the right way. Practical, real-world projects built with modern best practices.</p>
          <div class="flex items-center gap-3 mt-5">
            <a href="#" class="w-9 h-9 rounded-lg bg-gray-800 hover:bg-gray-700 flex items-center justify-center transition-colors">
              <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
            </a>
            <a href="https://www.youtube.com/watch?v=7mrwndoqyMk" target="_blank" class="w-9 h-9 rounded-lg bg-gray-800 hover:bg-gray-700 flex items-center justify-center transition-colors">
              <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
          </div>
        </div>

        <div>
          <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-wider">Product</h4>
          <ul class="space-y-3 text-sm">
            <li><a href="#features" class="hover:text-lime-400 transition-colors">Features</a></li>
            <li><a href="#pricing" class="hover:text-lime-400 transition-colors">Pricing</a></li>
            <li><a href="#" class="hover:text-lime-400 transition-colors">Changelog</a></li>
            <li><a href="#" class="hover:text-lime-400 transition-colors">Roadmap</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-wider">Resources</h4>
          <ul class="space-y-3 text-sm">
            <li><a href="https://www.youtube.com/watch?v=7mrwndoqyMk" target="_blank" class="hover:text-lime-400 transition-colors">Documentation</a></li>
            <li><a href="#" class="hover:text-lime-400 transition-colors">Blog</a></li>
            <li><a href="#" class="hover:text-lime-400 transition-colors">Community</a></li>
            <li><a href="#" class="hover:text-lime-400 transition-colors">Support</a></li>
          </ul>
        </div>

      </div>
      <div class="border-t border-gray-800 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs text-gray-600">© 2024 SinauLaravel. All rights reserved.</p>
        <div class="flex items-center gap-1 text-xs text-gray-600">
          Built with <svg class="w-3 h-3 text-red-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg> using Laravel & Tailwind CSS
        </div>
      </div>
    </div>
  </footer>


  <script>
    // Dark mode
    const toggle = document.getElementById('darkToggle');
    const html = document.documentElement;
    if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      html.classList.add('dark');
    }
    toggle.addEventListener('click', () => {
      html.classList.toggle('dark');
      localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
    });

    // Scroll reveal
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    revealEls.forEach(el => observer.observe(el));
  </script>

</body>
</html>