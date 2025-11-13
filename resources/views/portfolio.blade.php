<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Portfolio') }}</title>
    <meta name="description" content="Portfolio {{ config('app.author', 'Developer') }} – modern, rapi, responsif dengan efek animasi.">
    <meta property="og:title" content="{{ config('app.name', 'Portfolio') }}">
    <meta property="og:description" content="Portfolio {{ config('app.author', 'Developer') }} – modern, rapi, responsif dengan efek animasi.">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
      @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
  </head>
  <body class="bg-[#0a0a0a] text-zinc-100 antialiased selection:bg-zinc-800 relative overflow-x-clip">
    <!-- Scroll progress bar -->
    <div id="scroll-progress" class="fixed top-0 left-0 h-0.5 bg-gradient-to-r from-cyan-400 to-violet-400 origin-left scale-x-0 z-[60]"></div>
    <!-- Decorative background gradients -->
    <div aria-hidden="true" class="pointer-events-none absolute -z-10 inset-0">
      <div class="absolute -top-40 -right-24 w-[40rem] h-[40rem] rounded-full blur-3xl opacity-25"
           data-parallax="0.05"
           style="background: radial-gradient(60% 60% at 50% 50%, #22d3ee55 0%, transparent 70%);"></div>
      <div class="absolute -bottom-40 -left-24 w-[36rem] h-[36rem] rounded-full blur-3xl opacity-25"
           data-parallax="0.03"
           style="background: radial-gradient(60% 60% at 50% 50%, #a78bfa55 0%, transparent 70%);"></div>
      <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[60rem] h-[24rem] blur-3xl opacity-[0.15]"
           data-parallax="0.02"
           style="background: conic-gradient(from 180deg at 50% 50%, #22d3ee33, #a78bfa33, #22d3ee33);"></div>
    </div>
    <header class="sticky top-0 z-50 backdrop-blur supports-[backdrop-filter]:bg-black/40 bg-black/30 border-b border-white/5">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
        <a href="#hero" class="font-semibold tracking-tight">{{ config('app.name', 'My Portfolio') }}</a>
        <button class="sm:hidden inline-flex items-center gap-2 px-3 py-2 rounded border border-white/10" data-nav-toggle aria-expanded="false" aria-controls="nav">Menu</button>
        <nav id="nav" data-nav class="hidden sm:flex items-center gap-6 text-sm
          absolute inset-x-0 top-full bg-black/70 backdrop-blur border-t border-white/10 flex-col p-4
          sm:static sm:bg-transparent sm:border-0 sm:p-0 sm:flex-row">
          <a href="#about" class="w-full sm:w-auto px-2 py-2 rounded hover:bg-white/5 hover:text-white">About</a>
          <a href="#skills" class="w-full sm:w-auto px-2 py-2 rounded hover:bg-white/5 hover:text-white">Skills</a>
          <a href="#projects" class="w-full sm:w-auto px-2 py-2 rounded hover:bg-white/5 hover:text-white">Projects</a>
          <a href="#experience" class="w-full sm:w-auto px-2 py-2 rounded hover:bg-white/5 hover:text-white">Experience</a>
          <a href="#contact" class="w-full sm:w-auto px-3 py-2 rounded bg-gradient-to-r from-cyan-400/90 to-violet-400/90 text-black font-medium hover:from-cyan-300 hover:to-violet-300 transition text-center">Contact</a>
        </nav>
      </div>
    </header>

    <main>
      <!-- Hero -->
      <section id="hero" class="relative overflow-hidden scroll-mt-24">
        <div class="absolute inset-0 bg-gradient-to-b from-zinc-800/20 to-transparent pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-22 lg:py-28 min-h-[92vh] flex items-center">
          <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div data-reveal class="opacity-0 translate-y-8">
              <p class="text-[11px] uppercase tracking-[0.22em] text-zinc-400/90 mb-3">Available for freelance</p>
              <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold leading-[1.05] tracking-[-0.01em]">
                <span class="text-white/90">Halo, saya</span>
                <br class="hidden sm:block" />
                <span class="gradient-text-anim text-glow">{{ config('app.author', 'Nama Kamu') }}</span>
              </h1>
              <p class="mt-5 text-zinc-300/90 max-w-xl text-base sm:text-lg">Saya seorang siswa kelas 12 jurusan RPL.</p>
              <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="#projects" class="px-6 py-3 rounded-md bg-gradient-to-r from-cyan-400 to-violet-400 text-black font-semibold shadow-sm hover:from-cyan-300 hover:to-violet-300 transition hover-lift">Lihat Proyek</a>
                <a href="#contact" class="px-6 py-3 rounded-md border border-white/10 hover:border-white/30 bg-white/[0.02] hover:bg-white/[0.04] transition">Hubungi Saya</a>
              </div>
              <div class="mt-9 flex items-center gap-5 text-zinc-400 text-sm sm:text-base">
                <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-400 animate-pulse"></span> Tersedia remote</span>
                <span class="opacity-50">•</span>
                <span>Estimasi 1–2 minggu per proyek</span>
              </div>
            </div>
            <div class="relative" data-reveal>
              <div class="opacity-0 translate-y-8">
                <div class="relative flex flex-col items-center">
                  <!-- Glow halos -->
                  <div aria-hidden class="pointer-events-none absolute -z-10 inset-0 flex items-center justify-center" data-parallax="0.05">
                    <div class="w-60 h-60 sm:w-80 sm:h-80 rounded-full blur-3xl opacity-30"
                         style="background: radial-gradient(60% 60% at 50% 50%, #22d3ee66 0%, transparent 70%); mask-image: radial-gradient(closest-side, #000 65%, transparent 100%); -webkit-mask-image: radial-gradient(closest-side, #000 65%, transparent 100%);"></div>
                  </div>
                  <div aria-hidden class="pointer-events-none absolute -z-10 inset-0 flex items-center justify-center" data-parallax="0.03">
                    <div class="w-72 h-72 sm:w-[28rem] sm:h-[28rem] rounded-full blur-3xl opacity-20"
                         style="background: radial-gradient(60% 60% at 50% 50%, #a78bfa66 0%, transparent 75%); mask-image: radial-gradient(closest-side, #000 60%, transparent 100%); -webkit-mask-image: radial-gradient(closest-side, #000 60%, transparent 100%);"></div>
                  </div>

                  <!-- Circular avatar only -->
                  <div class="w-56 h-56 sm:w-72 sm:h-72 rounded-full ring-1 ring-white/15 shadow-[0_0_26px_0_rgba(167,139,250,0.22)] overflow-hidden bg-zinc-900/30">
                    <img
                      src="{{
                        config('app.profile_image')
                          ?: (file_exists(public_path('images/profile.jpg')) ? asset('images/profile.jpg')
                          : (file_exists(public_path('images/profile.png')) ? asset('images/profile.png')
                          : (file_exists(public_path('images/profile.webp')) ? asset('images/profile.webp')
                          : '')))
                      }}"
                      alt="Foto Profil"
                      class="w-full h-full object-cover"
                      onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'"
                    >
                    <div class="hidden w-full h-full items-center justify-center text-center p-6 bg-zinc-800/30">
                      <div>
                        <div class="text-sm text-zinc-300">Foto profil belum diunggah</div>
                        <div class="text-xs text-zinc-500 mt-1">Letakkan file di <code>public/images/profile.jpg</code> / <code>.png</code> / <code>.webp</code></div>
                      </div>
                    </div>
                  </div>

                  <p class="mt-4 text-[11px] sm:text-xs text-zinc-400">Siap bekerja sama</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="about" class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 scroll-mt-32">
        <div class="mb-8 text-center" data-reveal>
          <h2 class="text-3xl font-semibold">About Me</h2>
          <div class="mx-auto mt-2 h-1 w-24 bg-gradient-to-r from-cyan-400 to-violet-400 rounded"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-8 items-start">
          <!-- Left: Photo card square -->
          <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-4" data-reveal>
            <div class="aspect-square overflow-hidden rounded-xl ring-1 ring-white/10 bg-black/20">
              <img
                src="{{
                  config('app.profile_image')
                    ?: (file_exists(public_path('images/profile.jpg')) ? asset('images/profile.jpg')
                    : (file_exists(public_path('images/profile.png')) ? asset('images/profile.png')
                    : (file_exists(public_path('images/profile.webp')) ? asset('images/profile.webp')
                    : '')))
                }}"
                alt="Foto Profil"
                class="w-full h-full object-cover"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'"
              >
              <div class="hidden w-full h-full items-center justify-center text-center p-6 bg-zinc-800/30">
                <div>
                  <div class="text-sm text-zinc-300">Foto profil belum diunggah</div>
                  <div class="text-xs text-zinc-500 mt-1">Letakkan file di <code>public/images/profile.jpg</code> / <code>.png</code> / <code>.webp</code></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Text content -->
          <div class="space-y-5" data-reveal>
            <p class="text-zinc-300 leading-relaxed">Halo, saya <span class="font-semibold text-white">{{ config('app.author', 'Favian Rafif Nashih') }}</span> — seorang <span class="font-medium text-white">siswa kelas 12 jurusan RPL</span> di <span class="font-medium text-white">SMK Muhammadiyah 1 Bantul</span>.</p>
            <p class="text-zinc-300 leading-relaxed">Saya fokus membangun website yang <span class="text-white">modern</span>, <span class="text-white">rapi</span>, <span class="text-white">responsif</span>, dan menyenangkan digunakan, dengan perhatian pada <span class="text-white">UX</span>, <span class="text-white">performa</span>, dan <span class="text-white">animasi</span>.</p>

            <div>
              <div class="mb-2 font-medium text-white">What I Do</div>
              <ul class="space-y-2 text-zinc-300 list-disc list-inside">
                <li>Web Design & Development</li>
                <li>UI/UX Design</li>
                <li>Branding Basics</li>
              </ul>
            </div>

            <div class="flex flex-wrap gap-2 pt-2">
              <span class="px-3 py-1 text-xs rounded-full bg-white/5 ring-1 ring-white/10">Kelas 12 • RPL</span>
              <span class="px-3 py-1 text-xs rounded-full bg-white/5 ring-1 ring-white/10">SMK Muhammadiyah 1 Bantul</span>
              <span class="px-3 py-1 text-xs rounded-full bg-white/5 ring-1 ring-white/10">Web Development</span>
            </div>

            <div class="pt-3 flex flex-wrap gap-3">
              <a href="#projects" class="px-4 py-2 rounded-md bg-gradient-to-r from-cyan-400 to-violet-400 text-black text-sm font-medium">Lihat Proyek</a>
              <a href="#contact" class="px-4 py-2 rounded-md border border-white/10 text-sm hover:border-white/30">Hubungi Saya</a>
            </div>
          </div>
        </div>
      </section>

      <!-- Skills -->
      <section id="skills" class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 scroll-mt-24">
        <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6 sm:p-8 bg-aurora">
          <div class="mb-8 text-center" data-reveal>
            <h2 class="text-3xl font-semibold">Skills & Expertise</h2>
            <div class="mx-auto mt-2 h-1 w-24 bg-gradient-to-r from-cyan-400 to-violet-400 rounded"></div>
          </div>
          @php($cats = [
            [
              'icon' => '<path d="M12 2l8 4v6c0 5-4 8-8 10C8 20 4 17 4 12V6l8-4Z" opacity=".15"/><path d="M12 2l8 4m-8-4L4 6m8-4v6"/>',
              'title' => 'Development',
              'desc' => 'Bangun aplikasi web yang modern, rapi, dan performa tinggi.',
              'chips' => ['Laravel','PHP','MySQL','Tailwind','JavaScript']
            ],
            [
              'icon' => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 10h8M8 14h5"/>',
              'title' => 'UI Design',
              'desc' => 'Mendesain antarmuka yang intuitif dan konsisten dengan sistem desain.',
              'chips' => ['Wireframing','Components','Accessibility']
            ],
            [
              'icon' => '<rect x="5" y="3" width="14" height="18" rx="3"/><path d="M9 7h6M9 11h6M9 15h6"/>',
              'title' => 'UI/UX',
              'desc' => 'Merancang pengalaman pengguna yang jelas dan mudah dipahami.',
              'chips' => ['UX Writing','Prototyping','Testing']
            ],
            [
              'icon' => '<rect x="6" y="4" width="12" height="16" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>',
              'title' => 'Mobile-first',
              'desc' => 'Fokus desain responsif dan siap mobile untuk semua perangkat.',
              'chips' => ['Responsive','PWA','Performance']
            ],
          ])
          <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4" data-reveal data-stagger data-stagger-base="90">
            @foreach ($cats as $c)
              <article class="group rounded-2xl ring-1 ring-white/10 bg-white/[0.04] backdrop-blur-sm p-5 opacity-0 translate-y-8 hover-lift card-sheen" data-item>
                <div class="flex items-start gap-3">
                  <div class="shrink-0 p-2 rounded-lg bg-white/5 ring-1 ring-white/10 text-zinc-200">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5">{!! $c['icon'] !!}</svg>
                  </div>
                  <div>
                    <h3 class="font-semibold">{{ $c['title'] }}</h3>
                    <p class="mt-1 text-sm text-zinc-400">{{ $c['desc'] }}</p>
                  </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                  @foreach ($c['chips'] as $chip)
                    <span class="px-2 py-0.5 text-[11px] rounded-full bg-white/5 ring-1 ring-white/10 text-zinc-300">{{ $chip }}</span>
                  @endforeach
                </div>
              </article>
            @endforeach
          </div>
        </div>
      </section>

      <!-- Projects -->
      <section id="projects" class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 scroll-mt-24">
        <div class="rounded-2xl bg-white/[0.03] ring-1 ring-white/10 p-6 sm:p-8 bg-aurora">
        <div class="flex items-end justify-between mb-6">
          <h2 class="text-2xl font-semibold" data-reveal>Proyek Pilihan</h2>
          <a href="#contact" class="text-sm text-zinc-400 hover:text-white/90" data-reveal>Butuh projek serupa?</a>
        </div>
        <div class="mb-5 flex flex-wrap gap-2" data-reveal>
          <button class="px-3 py-1.5 text-xs rounded bg-white/5 ring-1 ring-white/10 hover:bg-white/10" data-filter="all">All</button>
          <button class="px-3 py-1.5 text-xs rounded bg-white/5 ring-1 ring-white/10 hover:bg-white/10" data-filter="laravel">Laravel</button>
          <button class="px-3 py-1.5 text-xs rounded bg-white/5 ring-1 ring-white/10 hover:bg-white/10" data-filter="tailwind">Tailwind</button>
          <button class="px-3 py-1.5 text-xs rounded bg-white/5 ring-1 ring-white/10 hover:bg-white/10" data-filter="javascript">JavaScript</button>
        </div>
        <div class="grid md:grid-cols-2 gap-6" data-reveal data-stagger data-stagger-base="90" data-projects>
          @php($projects = [
            [
              'title' => 'E‑Commerce Platform',
              'desc' => 'Platform e-commerce modern dengan checkout mulus.',
              'tags' => ['laravel','tailwind'],
              'chips' => ['Laravel','Livewire','Tailwind'],
              'img' => 'images/project1',
              'view' => '#', 'code' => '#'
            ],
            [
              'title' => 'Mobile Banking UI',
              'desc' => 'Antarmuka mobile banking intuitif dengan keamanan lebih.',
              'tags' => ['javascript','tailwind'],
              'chips' => ['JavaScript','UI/UX','Figma'],
              'img' => 'images/project2',
              'view' => '#', 'code' => '#'
            ],
            [
              'title' => 'Creative Portfolio',
              'desc' => 'Portfolio minimalis untuk memamerkan karya.',
              'tags' => ['laravel'],
              'chips' => ['Blade','Animation','Design'],
              'img' => 'images/project3',
              'view' => '#', 'code' => '#'
            ],
            [
              'title' => 'Dashboard Analytics',
              'desc' => 'Dashboard metrik dengan grafik interaktif.',
              'tags' => ['javascript'],
              'chips' => ['Chart.js','SPA','API'],
              'img' => 'images/project4',
              'view' => '#', 'code' => '#'
            ],
          ])
          @foreach ($projects as $p)
            <article class="group relative rounded-xl overflow-hidden card-glass card-sheen hover-lift transition opacity-0 translate-y-8" data-item data-tags="{{ implode(',', $p['tags']) }}">
              <div class="aspect-[16/10] bg-gradient-to-br from-zinc-800 to-zinc-900 overflow-hidden">
                @php($imgSrc = null)
                @foreach (['.jpg','.jpeg','.png','.webp'] as $ext)
                  @php($candidate = public_path($p['img'].$ext))
                  @if (file_exists($candidate))
                    @php($imgSrc = asset($p['img'].$ext))
                    @break
                  @endif
                @endforeach
                @if ($imgSrc)
                  <img src="{{ $imgSrc }}" alt="{{ $p['title'] }}" class="w-full h-full object-cover" loading="lazy">
                @else
                  <div class="w-full h-full"></div>
                @endif
              </div>
              <div class="p-5 relative">
                <h3 class="font-semibold group-hover:underline">{{ $p['title'] }}</h3>
                <p class="mt-1 text-sm text-zinc-400">{{ $p['desc'] }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-zinc-400">
                  @foreach ($p['chips'] as $chip)
                    <span class="px-2 py-0.5 rounded bg-white/5 ring-1 ring-white/10">{{ $chip }}</span>
                  @endforeach
                </div>
                <div class="mt-4 flex items-center gap-2">
                  <a href="{{ $p['view'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-white/5 ring-1 ring-white/10 text-sm hover:bg-white/10">View</a>
                  <a href="{{ $p['code'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-white/5 ring-1 ring-white/10 text-sm hover:bg-white/10">Code</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
        </div>
      </section>

      <!-- Experience -->
      <section id="experience" class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 scroll-mt-24">
        <h2 class="text-2xl font-semibold mb-8" data-reveal>Pengalaman</h2>
        <div class="space-y-6" data-reveal data-stagger data-stagger-base="80">
          @foreach ([
            ['role' => 'Frontend Developer', 'company' => 'ABC Studio', 'year' => '2023–Sekarang'],
            ['role' => 'Web Developer', 'company' => 'Freelance', 'year' => '2021–2023'],
          ] as $exp)
            <div class="p-5 rounded-xl bg-white/5 ring-1 ring-white/10 opacity-0 translate-y-8" data-item>
                <div class="flex items-center justify-between">
                  <div>
                    <p class="font-medium">{{ $exp['role'] }}</p>
                    <p class="text-sm text-zinc-400">{{ $exp['company'] }}</p>
                  </div>
                  <span class="text-xs text-zinc-400">{{ $exp['year'] }}</span>
                </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- Contact -->
      <section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 scroll-mt-24">
        <div class="mb-10 text-center" data-reveal>
          <h2 class="text-3xl font-semibold">Get In Touch</h2>
          <div class="mx-auto mt-2 h-1 w-20 bg-gradient-to-r from-cyan-400 to-violet-400 rounded"></div>
          <p class="mt-4 text-zinc-400">Punya pertanyaan atau ingin kerja sama? Silakan hubungi saya.</p>
        </div>

        @php($social = config('app.social'))
        @php($emailPublic = $social['email'] ?? null)
        @php($wa = $social['whatsapp'] ?? null)
        @php($ig = $social['instagram'] ?? null)
        @php($gh = $social['github'] ?? null)

        <div class="grid md:grid-cols-2 gap-6" data-reveal>
          <!-- Left: Info cards -->
          <div class="space-y-4">
            @if ($emailPublic)
            <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-4 flex items-start gap-3">
              <div class="shrink-0 p-2 rounded-lg bg-white/5 ring-1 ring-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-cyan-300" fill="currentColor"><path d="M2 4h20a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm0 2v.01L12 13l10-6.99V6H2zm20 12V8l-10 7L2 8v10h20z"/></svg>
              </div>
              <div>
                <div class="text-sm text-zinc-400">Email</div>
                <a href="mailto:{{ $emailPublic }}" class="font-medium hover:underline">{{ $emailPublic }}</a>
              </div>
            </div>
            @endif

            @if ($wa)
            <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-4 flex items-start gap-3">
              <div class="shrink-0 p-2 rounded-lg bg-white/5 ring-1 ring-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-emerald-300" fill="currentColor"><path d="M20.52 3.48A11.94 11.94 0 0 0 12.02 0C5.4 0 .04 5.36.04 11.98c0 2.11.56 4.16 1.62 5.97L0 24l6.2-1.63a11.95 11.95 0 0 0 5.83 1.52h.01c6.62 0 12-5.36 12-11.98a11.93 11.93 0 0 0-3.52-8.43z"/><path d="M17.57 14.7c-.3-.15-1.78-.88-2.06-.98-.27-.1-.47-.15-.67.15-.2.3-.77.98-.94 1.18-.17.2-.35.23-.65.08-.3-.15-1.25-.46-2.38-1.47a8.9 8.9 0 0 1-1.65-2.03c-.17-.3 0-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.08-.8.38-.27.3-1.04 1.02-1.04 2.47 0 1.45 1.06 2.86 1.2 3.06.15.2 2.09 3.19 5.06 4.48.71.31 1.26.5 1.7.64.71.23 1.35.2 1.86.12.57-.08 1.78-.73 2.03-1.43.24-.7.24-1.28.17-1.42-.08-.15-.27-.23-.57-.38z"/></svg>
              </div>
              <div>
                <div class="text-sm text-zinc-400">WhatsApp</div>
                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $wa) }}" target="_blank" rel="noopener" class="font-medium hover:underline">{{ $wa }}</a>
              </div>
            </div>
            @endif

            <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-4 flex items-start gap-3">
              <div class="shrink-0 p-2 rounded-lg bg-white/5 ring-1 ring-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-violet-300" fill="currentColor"><path d="M12 2C7 2 3 6 3 11c0 6.1 6.8 10.5 8.6 11.6.26.15.54.15.8 0C14.2 21.5 21 17.1 21 11c0-5-4-9-9-9zm0 11.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
              </div>
              <div>
                <div class="text-sm text-zinc-400">Lokasi</div>
                <div class="font-medium">Indonesia</div>
              </div>
            </div>

            
          </div>

          <!-- Right: Form -->
          <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6 sm:p-8">
            @if (session('status'))
              <div class="mb-4 p-3 rounded bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/20" data-toast>{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
              @csrf
              <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
              <div class="grid sm:grid-cols-2 gap-4">
                <input type="text" name="name" placeholder="Nama" value="{{ old('name') }}" class="w-full px-4 py-3 rounded bg-white/5 ring-1 ring-white/10 focus:outline-none focus:ring-white/30 @error('name') ring-red-500/40 @enderror" required>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded bg-white/5 ring-1 ring-white/10 focus:outline-none focus:ring-white/30 @error('email') ring-red-500/40 @enderror" required>
              </div>
              <input type="text" name="subject" placeholder="Subjek (opsional)" value="{{ old('subject') }}" class="w-full px-4 py-3 rounded bg-white/5 ring-1 ring-white/10 focus:outline-none focus:ring-white/30 @error('subject') ring-red-500/40 @enderror">
              <textarea name="message" rows="5" placeholder="Pesan" class="w-full px-4 py-3 rounded bg-white/5 ring-1 ring-white/10 focus:outline-none focus:ring-white/30 @error('message') ring-red-500/40 @enderror" required>{{ old('message') }}</textarea>
              @if ($errors->any())
                <ul class="text-red-400 text-sm list-disc pl-5 space-y-1">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              @endif
              <button type="submit" class="w-full px-5 py-3 rounded bg-white text-black font-medium hover:bg-zinc-200 transition">Kirim Pesan</button>
            </form>
          </div>
        </div>
      </section>
    </main>

    <footer class="border-t border-white/5 py-10 text-center text-sm text-zinc-500">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="mb-4 flex items-center justify-center gap-4">
          @php($social = config('app.social'))
          @php($gh = $social['github'] ?? null)
          @php($ig = $social['instagram'] ?? null)
          @php($em = $social['email'] ?? null)
          @php($wa = $social['whatsapp'] ?? null)
          <a href="{{ $gh ?: '#' }}" target="_blank" rel="noopener" class="p-2 rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-white/10" aria-label="GitHub">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-zinc-300" fill="currentColor"><path d="M12 .5a12 12 0 0 0-3.79 23.4c.6.11.82-.26.82-.58v-2.03c-3.34.73-4.04-1.61-4.04-1.61-.55-1.41-1.33-1.78-1.33-1.78-1.09-.75.08-.74.08-.74 1.2.08 1.83 1.23 1.83 1.23 1.07 1.83 2.8 1.3 3.48.99.11-.78.42-1.3.76-1.6-2.66-.3-5.47-1.33-5.47-5.93 0-1.31.47-2.38 1.23-3.22-.12-.3-.54-1.52.12-3.17 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.28-1.55 3.29-1.23 3.29-1.23.66 1.65.24 2.87.12 3.17.77.84 1.23 1.91 1.23 3.22 0 4.61-2.81 5.62-5.49 5.92.43.37.82 1.1.82 2.22v3.29c0 .32.22.7.83.58A12 12 0 0 0 12 .5Z"/></svg>
          </a>
          <a href="{{ $ig ?: 'https://instagram.com/p14nn._' }}" target="_blank" rel="noopener" class="p-2 rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-white/10" aria-label="Instagram">
            <!-- Instagram glyph -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-zinc-300" fill="currentColor">
              <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7z"/>
              <path d="M12 7.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5z"/>
              <circle cx="17.5" cy="6.5" r="1.2"/>
            </svg>
          </a>
          <a href="{{ $em ? 'mailto:'.$em : '#' }}" class="p-2 rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-white/10" aria-label="Email">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-zinc-300" fill="currentColor"><path d="M2 4h20a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm0 2v.01L12 13l10-6.99V6H2zm20 12V8l-10 7L2 8v10h20z"/></svg>
          </a>
          <a href="{{ $wa ? 'https://wa.me/'.preg_replace('/\D+/', '', $wa) : '#' }}" target="_blank" rel="noopener" class="p-2 rounded-full bg-white/5 ring-1 ring-white/10 hover:bg-white/10" aria-label="WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 text-zinc-300" fill="currentColor"><path d="M20.52 3.48A11.94 11.94 0 0 0 12.02 0C5.4 0 .04 5.36.04 11.98c0 2.11.56 4.16 1.62 5.97L0 24l6.2-1.63a11.95 11.95 0 0 0 5.83 1.52h.01c6.62 0 12-5.36 12-11.98a11.93 11.93 0 0 0-3.52-8.43zM12.03 22c-1.9 0-3.77-.51-5.39-1.46l-.39-.23-3.68.97.98-3.59-.25-.39A9.98 9.98 0 0 1 2.04 12C2.04 6.49 6.52 2 12.03 2c2.67 0 5.18 1.04 7.07 2.93A9.93 9.93 0 0 1 22.03 12c0 5.51-4.48 10-10 10zm5.54-7.3c-.3-.15-1.78-.88-2.06-.98-.27-.1-.47-.15-.67.15-.2.3-.77.98-.94 1.18-.17.2-.35.23-.65.08-.3-.15-1.25-.46-2.38-1.47a8.9 8.9 0 0 1-1.65-2.03c-.17-.3 0-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.08-.8.38-.27.3-1.04 1.02-1.04 2.47 0 1.45 1.06 2.86 1.2 3.06.15.2 2.09 3.19 5.06 4.48.71.31 1.26.5 1.7.64.71.23 1.35.2 1.86.12.57-.08 1.78-.73 2.03-1.43.24-.7.24-1.28.17-1.42-.08-.15-.27-.23-.57-.38z"/></svg>
          </a>
        </div>
        © {{ date('Y') }} {{ config('app.author', 'Nama Kamu') }}. All rights reserved.
      </div>
    </footer>
    <!-- Back to top button -->
    <button id="back-to-top" aria-label="Back to top" class="fixed bottom-5 right-5 size-10 rounded-full bg-white/10 ring-1 ring-white/15 backdrop-blur hover:bg-white/20 hidden">↑</button>
  </body>
</html>
