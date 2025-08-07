<?php

use Livewire\Volt\Component;
use App\Models\HeroSlide;
use Illuminate\Support\Facades\Cache;

new class extends Component {
    public $slides = [];
    public $count = 0;

    public function mount()
    {
        $this->slides = Cache::remember('hero-slides', now()->addDay(), function () {
            return HeroSlide::active()
                ->ordered()
                ->select(['bg_image', 'heading', 'sub_heading', 'description', 'button_text', 'button_link'])
                ->get()
                ->toArray();
        });

        $this->count = count($this->slides);
    }
}; ?>

@push('head')
    @isset($slides[0]['bg_image'])
        <link rel="preload" href="{{ $slides[0]['bg_image'] }}" as="image" fetchpriority="high">
    @endisset
@endpush

<section class="relative py-3.5 sm:py-5 md:py-6 xl:py-8" aria-label="Hero carousel">
    <div x-data="heroCarousel({{ $count }})" class="container group">
        <div class="relative overflow-hidden">
            <!-- Slides Container -->
            <div class="flex transition-transform duration-500 ease-in-out aspect-16/8"
                x-bind:style="`transform: translateX(-${currentIndex * 100}%);`" aria-live="polite">

                @forelse($slides as $slide)
                    <div class="w-full flex-shrink-0 relative" role="group" aria-roledescription="slide"
                        aria-label="Slide {{ $loop->iteration }}">

                        <!-- Optimized Image Loading -->
                        <img src="{{ $slide['bg_image'] }}" alt=""
                            class="absolute inset-0 w-full h-full object-cover object-center"
                            @if ($loop->first) loading="eager" fetchpriority="high" decoding="sync" @endif
                            @if (!$loop->first) loading="lazy" @endif>

                        <!-- Slide Content -->
                        <div class="container h-full flex items-center relative z-10">
                            <div class="max-w-screen-lg space-y-3.5">
                                @if ($slide['sub_heading'])
                                    <h2 class="h5">{{ $slide['sub_heading'] }}</h2>
                                @endif

                                <h1 class="h2 font-lora">{{ $slide['heading'] }}</h1>

                                @if ($slide['description'])
                                    <p class="des">{{ $slide['description'] }}</p>
                                @endif

                                @if ($slide['button_text'] && $slide['button_link'])
                                    <a href="{{ $slide['button_link'] }}"
                                        class="inline-flex items-center btn btn-primary px-8 py-2.5 hover:bg-opacity-90 transition-colors">
                                        {{ $slide['button_text'] }}
                                        <span class="ml-3.5" aria-hidden="true">⇨</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Content -->
                    <div class="w-full h-full flex-shrink-0 bg-light flex-center">
                        <p class="text-lg">No slides available</p>
                    </div>
                @endforelse
            </div>

            <!-- Navigation (only show if multiple slides) -->
            @if ($count > 1)
                <div class="absolute inset-0 w-full flex-between pointer-events-none">
                    <button x-on:click="previous()"
                        class="pointer-events-auto ml-2.5 p-2.5 py-2 rounded-xs bg-primary text-white bg-opacity-85 hover:bg-opacity-100 transition-all opacity-0 group-hover:opacity-100"
                        aria-label="Previous slide">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 12L10 6M4 12L10 18M4 12H14.5M20 12H17.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>

                    <button x-on:click="next()"
                        class="pointer-events-auto mr-2.5 p-2.5 py-2 rounded-xs bg-primary text-white bg-opacity-85 hover:bg-opacity-100 transition-all opacity-0 group-hover:opacity-100"
                        aria-label="Next slide">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 12H6.5M20 12L14 6M20 12L14 18M20 12H9.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>

                <!-- Indicators -->
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-1.5" role="tablist">
                    @foreach (range(0, $count - 1) as $i)
                        <button x-on:click="goTo({{ $i }})"
                            class="h-2 rounded-full transition-all duration-300"
                            :class="currentIndex === {{ $i }} ? 'w-6 bg-primary' :
                                'w-3 bg-white/50 hover:bg-white/70'"
                            role="tab" :aria-selected="currentIndex === {{ $i }}"
                            :tabindex="currentIndex === {{ $i }} ? '0' : '-1'">
                            <span class="sr-only">Go to slide {{ $i + 1 }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('heroCarousel', (count) => ({
                currentIndex: 0,
                interval: null,
                autoplayInterval: 5000,
                reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

                init() {
                    if (count <= 1) return;

                    // Event listeners
                    this.$el.addEventListener('mouseenter', () => this.pause());
                    this.$el.addEventListener('mouseleave', () => this.resume());
                    document.addEventListener('visibilitychange', () =>
                        document.visibilityState === 'visible' ? this.resume() : this.pause()
                    );

                    this.resume();
                },

                next() {
                    this.currentIndex = (this.currentIndex + 1) % count;
                },

                previous() {
                    this.currentIndex = (this.currentIndex - 1 + count) % count;
                },

                goTo(index) {
                    if (index >= 0 && index < count) {
                        this.currentIndex = index;
                    }
                },

                autoplay() {
                    if (this.reducedMotion || document.visibilityState === 'hidden') return;
                    this.interval = setInterval(() => this.next(), this.autoplayInterval);
                },

                pause() {
                    clearInterval(this.interval);
                },

                resume() {
                    if (!this.interval && !this.reducedMotion) {
                        this.autoplay();
                    }
                }
            }));
        });
    </script>
@endpush
