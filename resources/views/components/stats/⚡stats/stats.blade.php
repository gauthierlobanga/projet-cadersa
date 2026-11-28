{{-- ========== STATS & CTA – Responsive, Dark/Light ========== --}}
<section id="stats-cta" class="relative overflow-hidden bg-white py-16 dark:bg-zinc-950 sm:py-20">
    {{-- Overlay subtil (mode clair : émeraude léger ; mode sombre : émeraude profond) --}}
    <div
        class="absolute inset-0 bg-linear-to-b from-emerald-50/80 to-transparent dark:from-emerald-900/20 dark:to-transparent pointer-events-none">
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- En‑tête --}}
        <div x-cloak class="relative isolate mb-10 max-w-5xl md:mb-12" x-data="cspState" x-intersect="shown = true">
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-64 overflow-hidden lg:block"
                aria-hidden="true">
                <div
                    class="absolute inset-0 bg-[radial-gradient(circle_at_65%_50%,rgba(16,185,129,0.10),transparent_65%)]">
                </div>
                <svg class="absolute inset-0 h-full w-full text-emerald-700/15 dark:text-emerald-300/15"
                    viewBox="0 0 256 160" fill="none">
                    <circle cx="174" cy="80" r="26" stroke="currentColor" />
                    <circle cx="174" cy="80" r="48" stroke="currentColor" stroke-dasharray="2 6" />
                    <circle cx="174" cy="80" r="68" stroke="currentColor" stroke-dasharray="1 8" />
                    <path d="M126 80h96M174 32v96" stroke="currentColor" stroke-dasharray="3 6" />
                    <circle cx="174" cy="80" r="4" fill="currentColor" />
                </svg>
            </div>

            <div class="relative z-10 max-w-3xl">
                <span
                    class="inline-block border border-emerald-200/80 bg-emerald-50/80 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.16em] text-emerald-800 backdrop-blur-sm transition-all duration-300 ease-out dark:border-emerald-800/70 dark:bg-emerald-950/50 dark:text-emerald-300"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                    Quelques chiffres
                </span>
                <h2 class="mt-4 text-2xl font-semibold tracking-tight text-zinc-900 transition-all duration-300 delay-100 ease-out dark:text-white sm:text-3xl lg:text-4xl"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                    {{ $this->about->impactHeading() ?: 'Des résultats concrets' }}
                </h2>
                @if ($this->about->impactSubtitle())
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-600 transition-all duration-300 delay-200 ease-out dark:text-zinc-400 sm:text-base sm:leading-7"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                        {{ $this->about->impactSubtitle() }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Statistiques --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
            @php
                $stats = collect($this->about->getImpactStats())
                    ->map(function ($stat) {
                        return array_merge(
                            [
                                'value' => $stat['value'] ?? '',
                                'label' => $stat['label'] ?? '',
                                'icon' => $stat['icon'] ?? 'M12 14l9-5-9-5-9 5 9 5z',
                                'description' => $stat['description'] ?? '',
                            ],
                            $stat,
                        );
                    })
                    ->toArray();
            @endphp

            @foreach ($stats as $index => $stat)
                <div x-cloak x-data="animatedStat('{{ addslashes($stat['value']) }}')" x-intersect.once="shown = true"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    class="transition-all duration-300 ease-out" style="transition-delay: {{ $index * 100 }}ms">

                    <div
                        class="group relative h-full overflow-hidden rounded-md border border-zinc-200/80 bg-white/90 p-5 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-lg hover:shadow-emerald-100/30 dark:border-zinc-700/70 dark:bg-zinc-900/90 dark:hover:border-emerald-700/60 dark:hover:shadow-emerald-950/20">
                        <div
                            class="pointer-events-none absolute -right-8 -top-8 size-24 rounded-full bg-emerald-400/10 blur-2xl transition-opacity duration-300 group-hover:opacity-100 dark:bg-emerald-400/10">
                        </div>

                        {{-- En-tête : visuel à gauche, valeur à droite --}}
                        @php
                            $statImageUrl = $this->about->imageUrl($stat['image_url'] ?? null);
                        @endphp
                        <div
                            class="relative flex min-h-18 items-center justify-start gap-3 border-b border-zinc-200/80 pb-4 dark:border-zinc-700/70">
                            @if ($statImageUrl)
                                <div class="size-14 shrink-0 overflow-hidden rounded-md bg-transparent">
                                    <img src="{{ $statImageUrl }}" alt="{{ $stat['label'] }}"
                                        class="h-full w-full rounded-md object-contain" loading="lazy">
                                </div>
                            @else
                                <div
                                    class="flex size-14 shrink-0 items-center justify-center rounded border-emerald-200/70 bg-transparent text-emerald-700 transition group-hover:border-emerald-400 dark:border-emerald-800/70 dark:text-emerald-300 dark:group-hover:border-emerald-600">
                                    <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="{{ $stat['icon'] }}" />
                                    </svg>
                                </div>
                            @endif

                            <div class="min-w-0 text-left">
                                <div
                                    class="mb-1 inline-flex items-center gap-1.5 text-[10px] font-medium uppercase tracking-[0.16em] text-emerald-700 dark:text-emerald-400">
                                    <span class="size-1 rounded-full bg-emerald-500"></span>
                                    Impact
                                </div>

                                <div class="text-3xl font-semibold tracking-tight text-zinc-950 sm:text-4xl dark:text-white"
                                    x-text="shown ? formatValue(count) : targetRaw"></div>
                            </div>
                        </div>

                        {{-- Corps : titre et description --}}
                        <div class="relative flex min-h-24 flex-1 flex-col justify-start pt-4">
                            <div class="text-sm font-semibold leading-snug text-zinc-800 dark:text-zinc-100">
                                {{ $stat['label'] }}</div>

                            @if (!empty($stat['description']))
                                <p class="mt-2 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400">
                                    {{ $stat['description'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Bloc CTA --}}
        <div x-cloak class="mt-12 md:mt-16" x-data="{ shown: false }" x-intersect="shown = true"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
            class="transition-all duration-300 ease-out">
            <div
                class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50/80 backdrop-blur-md dark:border-white/10 dark:bg-white/5">
                <div class="grid gap-6 md:gap-8 p-6 sm:p-8 md:grid-cols-2 md:p-12">
                    {{-- Colonne de gauche --}}
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-zinc-900 dark:text-white">
                            {{ $this->about->impactHighlightHeading() ?: 'Prêt à donner vie à votre projet ?' }}
                        </h3>
                        <div class="mt-4 text-zinc-600 dark:text-zinc-300 text-sm md:text-base leading-relaxed">
                            @php
                                $highlightText = $this->about->impactHighlightText();
                            @endphp
                            @if ($highlightText)
                                @if (is_array($highlightText) && isset($highlightText['type']))
                                    {!! new \Tiptap\Editor()->setContent($highlightText)->getHTML() !!}
                                @else
                                    {!! $highlightText !!}
                                @endif
                            @else
                                <p>Parlons de vos besoins en agriculture durable, sécurité alimentaire, nutrition ou
                                    formation communautaire. Notre équipe vous répondra rapidement.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Colonne de droite --}}
                    <div
                        class="rounded-2xl border border-zinc-200 bg-white/80 p-5 md:p-6 flex flex-col justify-center dark:border-white/10 dark:bg-white/5">
                        <p
                            class="text-xs sm:text-sm uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-300 font-semibold">
                            Contact
                        </p>
                        <p class="mt-3 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                            {{ $this->about->impactSubtitle() ?: 'Un message suffit pour démarrer une collaboration.' }}
                        </p>

                        <nav class="mt-3 flex justify-start">
                            <div x-data="buttonAnimation" class="rounded-full bg-emerald-200 dark:bg-emerald-900">
                                <a href="{{ $this->about->impactHighlightCtaUrl()
                                    ? (Str::startsWith($this->about->impactHighlightCtaUrl(), 'http')
                                        ? $this->about->impactHighlightCtaUrl()
                                        : route($this->about->impactHighlightCtaUrl()))
                                    : route('contact') }}"
                                    wire:navigate
                                    class="group inline-flex w-full items-center justify-start rounded-full font-medium whitespace-nowrap text-stone-900 dark:text-white transition duration-300 ease-out will-change-transform hover:scale-y-102 focus:outline-none focus-visible:ring focus-visible:ring-emerald-500/50 focus-visible:ring-inset h-13 gap-2.5 pr-1.25 pl-5 bg-emerald-200 hover:bg-emerald-100 dark:bg-emerald-900 dark:hover:bg-emerald-800">
                                    <span data-text class="grow">
                                        {{ $this->about->impactHighlightCtaLabel() ?: 'Me contacter' }}
                                    </span>
                                    <div data-icon
                                        class="relative isolate grid shrink-0 place-items-center overflow-hidden rounded-full size-11 bg-white text-stone-900 dark:bg-zinc-800 dark:text-zinc-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.25" viewBox="0 0 28 22"
                                            fill="none">
                                            <path class="fill-current"
                                                d="M1 10H5.96046e-08V12H1V10ZM27 12C27.5523 12 28 11.5523 28 11C28 10.4477 27.5523 10 27 10V12ZM18 1V5.96046e-08H16V1H18ZM26.4207 11.7774C26.9055 12.0419 27.5129 11.8632 27.7774 11.3783C28.0419 10.8935 27.8632 10.286 27.3783 10.0216L26.4207 11.7774ZM15.9999 20.8995V21.8995H17.9999V20.8995H15.9999ZM1 12H26.8994V10H1V12ZM26.8994 12H27V10H26.8994V12ZM16 1C16 2.47241 16.7953 3.87873 17.7716 5.0769C18.7678 6.29956 20.0716 7.44977 21.3383 8.42854C22.6109 9.41186 23.8784 10.2469 24.825 10.835C25.2993 11.1295 25.6952 11.3635 25.9738 11.5245C26.1131 11.605 26.2233 11.6674 26.2993 11.71C26.3374 11.7314 26.3669 11.7478 26.3873 11.7591C26.3975 11.7647 26.4055 11.7691 26.411 11.7721C26.4138 11.7737 26.416 11.7749 26.4176 11.7758C26.4184 11.7762 26.4191 11.7765 26.4196 11.7768C26.4199 11.777 26.4201 11.7771 26.4202 11.7772C26.4205 11.7773 26.4207 11.7774 26.8995 10.8995C27.3783 10.0216 27.3784 10.0217 27.3785 10.0217C27.3785 10.0217 27.3785 10.0217 27.3785 10.0217C27.3784 10.0216 27.3781 10.0215 27.3777 10.0213C27.3769 10.0208 27.3756 10.0201 27.3736 10.019C27.3697 10.0168 27.3634 10.0134 27.3549 10.0087C27.3378 9.99926 27.3118 9.98479 27.2773 9.96547C27.2084 9.92682 27.1058 9.86878 26.9745 9.79288C26.7117 9.64102 26.3342 9.41799 25.8804 9.13606C24.9708 8.57104 23.7635 7.77501 22.5612 6.84596C21.353 5.91235 20.182 4.86894 19.322 3.81356C18.4422 2.73371 18 1.77759 18 1H16ZM26.8994 11C26.5248 10.0728 26.5245 10.0729 26.5242 10.0731C26.524 10.0731 26.5237 10.0733 26.5234 10.0734C26.5228 10.0736 26.522 10.0739 26.5211 10.0743C26.5193 10.0751 26.5169 10.076 26.5138 10.0773C26.5078 10.0797 26.4994 10.0832 26.4888 10.0876C26.4674 10.0964 26.4369 10.1091 26.3979 10.1257C26.3199 10.1587 26.2077 10.2071 26.0662 10.2703C25.7834 10.3967 25.3826 10.5825 24.903 10.824C23.9463 11.3055 22.6639 12.0142 21.3751 12.919C20.0914 13.8201 18.7665 14.94 17.7546 16.2535C16.7415 17.5685 15.9999 19.1342 15.9999 20.8995H17.9999C17.9999 19.715 18.4958 18.5685 19.3389 17.4742C20.1831 16.3784 21.333 15.3922 22.5242 14.5559C23.7103 13.7232 24.9028 13.0632 25.8022 12.6104C26.2507 12.3846 26.6233 12.2119 26.8818 12.0965C27.011 12.0388 27.1115 11.9955 27.1785 11.967C27.212 11.9528 27.2371 11.9424 27.2533 11.9357C27.2613 11.9324 27.2671 11.93 27.2706 11.9286C27.2724 11.9279 27.2735 11.9274 27.2741 11.9271C27.2744 11.927 27.2745 11.927 27.2745 11.927C27.2745 11.927 27.2744 11.927 27.2744 11.927C27.2742 11.9271 27.274 11.9272 26.8994 11Z" />
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
