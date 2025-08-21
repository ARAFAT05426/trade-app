<?php

use Livewire\Volt\Component;

new class extends Component {
    public $stats = [['number' => '500+', 'label' => 'Premium Packages'], ['number' => '50K+', 'label' => 'Happy Customers'], ['number' => '99.9%', 'label' => 'Uptime'], ['number' => '24/7', 'label' => 'Support']];

    public $features = ['Ready-to-use premium components', 'Regular updates and new releases', '24/7 dedicated support'];
    public $awards = [
        [
            'src' => 'https://wemastertrade.com/wp-content/uploads/2025/03/Best-instant-funding-prop-firm-2025-100px.png',
            'label' => 'Best Instant Funding Prop Firm 2025',
        ],
        [
            'src' => 'https://wemastertrade.com/wp-content/uploads/2025/03/Smart-Financial-education-platform-2025-100px.png',
            'label' => 'Smart Financial Education Platform 2025',
        ],
        ['src' => 'https://wemastertrade.com/wp-content/uploads/2024/08/IAC-certification.png', 'label' => 'International Accreditation Council'],
    ];
}; ?>

<section class="relative min-h-[calc(100vh-5rem)] flex-center overflow-hidden">

    <!-- Background Elements -->
    <img class="absolute inset-0 w-full" src="https://bitrader.thetork.com/wp-content/uploads/2023/10/banner_bg.png"
        alt="">
    <img class="absolute left-[12.5%] top-[12.5%]"
        src="https://bitrader.thetork.com/wp-content/uploads/2023/10/banner_coin.png" alt="">

    <img class="absolute inset-x-1/2 top-1/2" src="https://bitrader.thetork.com/wp-content/uploads/2023/10/shape01-2.png"
        alt="">

    <img class="absolute right-[12.5%] top-[12.5%]"
        src="https://bitrader.thetork.com/wp-content/uploads/2023/10/cta_shape1-2.png" alt="">

    <img class="absolute left-0 bottom-1/4"
        src="https://bitrader.thetork.com/wp-content/uploads/2023/10/cta_shape1-2.png" alt="">

    <!-- Main Content -->
    <div class="container py-10 sm:py-12 md:py-16 lg:py-20 xl:py-24 z-1">
        <div class="grid md:grid-cols-[55%_45%] gap-5 md:gap-10 items-center">

            <!-- Left Side - Text Content -->
            <div class="space-y-5">
                <!-- Main Heading -->
                <h1 class="h2 font-semibold font-montserrat">
                    Trade Virtually Earn
                    <span
                        class="font-montserrat bg-gradient-to-r from-primary via-dark to-primary bg-clip-text text-transparent">
                        Real Rewards
                    </span>
                </h1>

                <!-- Feature List -->
                <div class="space-y-2.5">
                    @foreach ($features as $feature)
                        <div class="flex items-center">
                            <span class="mr-2 mt-0.5 p-1 bg-primary text-white rounded-full">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M20.6097 5.20743C21.0475 5.54416 21.1294 6.17201 20.7926 6.60976L10.7926 19.6098C10.6172 19.8378 10.352 19.9793 10.0648 19.9979C9.77765 20.0166 9.49637 19.9106 9.29289 19.7072L4.29289 14.7072C3.90237 14.3166 3.90237 13.6835 4.29289 13.2929C4.68342 12.9024 5.31658 12.9024 5.70711 13.2929L9.90178 17.4876L19.2074 5.39034C19.5441 4.95258 20.172 4.87069 20.6097 5.20743Z"
                                        fill="currentColor"></path>
                                </svg>
                            </span>
                            <span class="font-semibold opacity-80">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- CTA Buttons -->
                <div class="pt-5 flex flex-col md:flex-row gap-3.5">
                    <button class="w-fit flex items-center gap-2.5 px-5 py-3.5 btn-primary font-montserrat">
                        Explore Packages
                        <svg class="mt-0.5 size-5" viewBox="0 0 24 24" fill="none">
                            <path d="M4 12H6.5M20 12L14 6M20 12L14 18M20 12H9.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                    <button class="flex items-center gap-1.5 px-5 py-3.5 text-primary font-semibold font-montserrat">
                        <svg class="size-8 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M19.376 12.416L8.777 19.482C8.70171 19.5321 8.61423 19.5608 8.52389 19.5652C8.43355 19.5695 8.34373 19.5492 8.264 19.5065C8.18427 19.4639 8.1176 19.4003 8.07111 19.3228C8.02462 19.2452 8.00005 19.1564 8 19.066V4.934C8.00005 4.84356 8.02462 4.75482 8.07111 4.67724C8.1176 4.59966 8.18427 4.53615 8.264 4.49346C8.34373 4.45077 8.43355 4.43051 8.52389 4.43483C8.61423 4.43915 8.70171 4.46789 8.777 4.518L19.376 11.584C19.4445 11.6297 19.5006 11.6915 19.5395 11.7641C19.5783 11.8367 19.5986 11.9177 19.5986 12C19.5986 12.0823 19.5783 12.1633 19.5395 12.2359C19.5006 12.3085 19.4445 12.3703 19.376 12.416Z">
                            </path>
                        </svg>
                        How it Work
                    </button>
                </div>

                <div class="pt-5 flex items-start gap-2.5">
                    @foreach ($awards as $award)
                        <div class="max-w-36 flex-center flex-col gap-1.5">
                            <img src="{{ $award['src'] }}" alt="{{ $award['label'] }}"
                                class="aspect-4/3 object-contain">
                            <span class="text-xsm md:text-xs text-center">
                                {{ $award['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Side - Image -->
            <div class="relative">
                <span class="inline-block h1 rotate-12 opacity-75">
                    🪙
                </span>
                <div class="">
                    <img class="scale-125 animate-slide-left-right " src="/images/hero-1.png" alt="">
                </div>
                <img class="absolute left-0 bottom-0"
                    src="https://wemastertrade.com/wp-content/uploads/2023/11/bn-04.png" alt="">
                <div class="absolute bottom-0 right-0 size-52 md:size-96 bg-primary/75 shadow-2xl rounded-full -z-1">
                </div>
            </div>
        </div>
    </div>

    <!-- Sharp Corner SVG Divider -->
</section>
