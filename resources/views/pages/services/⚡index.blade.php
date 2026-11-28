<?php

use Livewire\Component;
use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

new #[Layout('layouts::main')] class extends Component {
    #[Computed]
    public function services()
    {
        return Service::query()->with('media')->where('is_active', true)->orderBy('sort_order')->get();
    }

};
?>

<div class="min-h-screen bg-zinc-50 dark:bg-zinc-950">
    {{-- Hero des domaines d'action --}}
    <section wire:cloak class="relative isolate overflow-hidden bg-[#fbfcfb] py-16 dark:bg-zinc-950 sm:py-20 lg:py-24"
        x-data="{ shown: false }" x-intersect.once="shown = true">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -right-40 -top-44 size-[34rem] rounded-full bg-emerald-100/70 blur-3xl dark:bg-emerald-950/40"></div>
            <div class="absolute -bottom-52 left-1/4 size-[28rem] rounded-full bg-teal-50/90 blur-3xl dark:bg-teal-950/30"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="flex flex-col items-start gap-6 lg:col-span-7 lg:py-8">
                    <div class="inline-flex items-center gap-2 border border-emerald-200 bg-white/85 px-3 py-1.5 text-xs font-medium tracking-wide text-emerald-800 backdrop-blur-sm transition-all duration-300 dark:border-emerald-900 dark:bg-zinc-900/80 dark:text-emerald-300"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-3'">
                        @svg('heroicon-o-sparkles', 'size-4 text-emerald-700 dark:text-emerald-400')
                        Services
                    </div>
                    <h1 class="max-w-2xl text-pretty text-4xl font-semibold tracking-tight text-zinc-950 transition-all duration-500 delay-100 ease-[cubic-bezier(0.16,1,0.3,1)] dark:text-zinc-50 sm:text-5xl lg:text-6xl"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                        Nos domaines <span class="bg-linear-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent dark:from-emerald-400 dark:to-teal-300">d’action</span>
                    </h1>
                    <p class="max-w-xl text-base leading-7 text-zinc-600 transition-all duration-500 delay-200 ease-[cubic-bezier(0.16,1,0.3,1)] dark:text-zinc-400 sm:text-lg sm:leading-8"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                        CADERSA accompagne les communautés dans le développement rural, la sécurité alimentaire,
                        l’agriculture durable, la nutrition et le renforcement des capacités locales.
                    </p>

                    <a href="#services-list"
                        class="group inline-flex items-center gap-3 border border-emerald-700 bg-emerald-700 px-5 py-3 text-sm font-medium text-white transition-colors hover:border-emerald-800 hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2 dark:border-emerald-500 dark:bg-emerald-500 dark:text-zinc-950 dark:hover:bg-emerald-400">
                        Explorer les services
                        <svg class="size-4 transition-transform duration-200 group-hover:translate-y-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7 7 7 7-7" />
                        </svg>
                    </a>
                </div>

                <div class="w-full lg:col-span-5 transition-all duration-500 delay-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
                    <div class="relative mx-auto aspect-[4/3] w-full max-w-[34rem] overflow-hidden border border-emerald-950/10 bg-[#f2f7f4] dark:border-white/10 dark:bg-zinc-900"
                        aria-hidden="true">
                        <div class="absolute -right-12 -top-16 size-56 rotate-12 border border-emerald-700/15 dark:border-emerald-300/15"></div>
                        <div class="absolute -bottom-20 -left-16 size-64 -rotate-12 border border-teal-700/15 dark:border-teal-300/15"></div>

                        <svg class="absolute inset-0 h-full w-full text-emerald-700/30 dark:text-emerald-300/25" viewBox="0 0 520 400" fill="none">
                            <path d="M115 103 260 200 405 103M115 297l145-97 145 97" stroke="currentColor" stroke-width="1.5" />
                            <path d="M115 103v194M405 103v194" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 7" />
                            <circle cx="115" cy="103" r="5" fill="#059669" />
                            <circle cx="405" cy="103" r="5" fill="#0f766e" />
                            <circle cx="115" cy="297" r="5" fill="#0f766e" />
                            <circle cx="405" cy="297" r="5" fill="#059669" />
                        </svg>

                        <div class="absolute left-1/2 top-1/2 z-10 grid size-32 -translate-x-1/2 -translate-y-1/2 place-items-center border border-emerald-800/15 bg-white/95 shadow-xl shadow-emerald-950/10 dark:border-emerald-200/15 dark:bg-zinc-950/95">
                            <div class="flex flex-col items-center gap-2 text-center">
                                <span class="grid size-11 place-items-center bg-emerald-700 text-white dark:bg-emerald-500 dark:text-zinc-950">
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8m0 0C8 13 5 10 5 5c5 0 8 3 7 8Zm0 0c0-5 3-8 8-8 0 5-3 8-8 8Z" />
                                    </svg>
                                </span>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-700 dark:text-zinc-200">CADERSA</span>
                            </div>
                        </div>

                        <div class="absolute left-[5%] top-[9%] border border-zinc-200 bg-white/95 px-2.5 py-2 text-[10px] font-medium text-zinc-700 shadow-sm dark:border-zinc-700 dark:bg-zinc-950/95 dark:text-zinc-200 sm:left-[7%] sm:px-3 sm:text-xs">
                            Agriculture durable
                        </div>
                        <div class="absolute right-[5%] top-[9%] border border-zinc-200 bg-white/95 px-2.5 py-2 text-[10px] font-medium text-zinc-700 shadow-sm dark:border-zinc-700 dark:bg-zinc-950/95 dark:text-zinc-200 sm:right-[7%] sm:px-3 sm:text-xs">
                            Sécurité alimentaire
                        </div>
                        <div class="absolute bottom-[9%] left-[5%] border border-zinc-200 bg-white/95 px-2.5 py-2 text-[10px] font-medium text-zinc-700 shadow-sm dark:border-zinc-700 dark:bg-zinc-950/95 dark:text-zinc-200 sm:left-[7%] sm:px-3 sm:text-xs">
                            Nutrition
                        </div>
                        <div class="absolute bottom-[9%] right-[5%] border border-zinc-200 bg-white/95 px-2.5 py-2 text-[10px] font-medium text-zinc-700 shadow-sm dark:border-zinc-700 dark:bg-zinc-950/95 dark:text-zinc-200 sm:right-[7%] sm:px-3 sm:text-xs">
                            Capacités locales
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Grille des services (style carte inspiré du blog) --}}
    <section id="services-list" class="px-5 py-8 xs:px-8 md:p-10 mx-auto max-w-7xl lg:px-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse ($this->services as $service)
                <a href="{{ route('services.show', $service) }}" wire:navigate
                    class="gsap-reveal group relative flex flex-col border border-zinc-200/50 bg-white transition-all duration-500 ease-out
                           hover:-translate-y-1 hover:border-emerald-300 hover:shadow hover:shadow-emerald-100/30
                           dark:border-zinc-700/60 dark:bg-zinc-900 dark:hover:border-emerald-700 dark:hover:shadow-emerald-900/20">
                    {{-- Image --}}
                    @if ($service->hasMedia('image'))
                        <div
                            class="overflow-hidden ring-1 ring-zinc-200 transition duration-500 ease-out group-hover:ring-emerald-300 dark:ring-zinc-700 dark:group-hover:ring-emerald-700">
                            <img loading="eager" decoding="async"
                                src="{{ $service->getFirstMediaUrl('image', 'card') }}" alt="{{ $service->title }}"
                                class="aspect-video w-full object-cover transition duration-300 ease-out group-hover:scale-105"
                                loading="eager" />
                        </div>
                    @else
                        <div
                            class="flex aspect-video w-full items-center justify-center bg-zinc-100 text-zinc-400 dark:bg-zinc-800">
                            <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col gap-2 p-4">
                        <p
                            class="line-clamp-1 font-outfit font-medium text-zinc-900 transition-colors duration-300 group-hover:text-emerald-600 dark:text-white dark:group-hover:text-emerald-400">
                            {{ $service->title }}
                        </p>
                        <p class="line-clamp-2 text-sm text-zinc-500 dark:text-zinc-400">
                            {{ $service->short_excerpt ?? $service->getPlainTextContent(120) }}</p>
                        <div class="mt-5 flex items-center justify-between gap-3">
                            <div
                                class="flex shrink-0 items-center gap-1 text-sm font-medium text-emerald-600 opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:gap-2 dark:text-emerald-400">
                                Découvrir
                                <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center text-zinc-500">Aucun service disponible pour le moment.
                </div>
            @endforelse
        </div>
    </section>
</div>
