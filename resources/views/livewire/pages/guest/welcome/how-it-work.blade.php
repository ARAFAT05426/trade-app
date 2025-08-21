<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $steps = [
        [
            'number' => 1,
            'color' => 'bg-blue-600',
            'title' => 'Trading Skill Assessment',
            'points' => ['Achieve 8% profit during the challenge phase.', 'Maintain proper risk management and protect your capital.', 'Pass this stage to move on to the next phase.'],
        ],
        [
            'number' => 2,
            'color' => 'bg-green-600',
            'title' => 'Stability Assessment',
            'points' => ['Achieve 6% profit in this phase.', 'Show ability to sustain profits and manage risk long-term.', 'Start earning profit from your trades even before full funding.'],
        ],
        [
            'number' => 3,
            'color' => 'bg-yellow-500',
            'title' => 'Funding Stage',
            'points' => ['Receive trading capital from WeMasterTrade.', 'The company copies your trades directly.', 'Earn up to 90% of the profits you make.'],
        ],
    ];
}; ?>

<section class="py-8 sm:py-12 lg:py-16">
    <div class="container">
        <!-- Heading -->
        <style>
            .stroke-text {
                font-weight: 700;
                text-transform: uppercase;
                color: transparent;
                -webkit-text-stroke-width: 1.5px;
                -webkit-text-stroke-color: #0A0A0A;
                /* start with solid white */
            }
        </style>

        <div class="relative w-fit mx-auto stroke-text h11 font-montserrat text-center">
            <span class="z-1">
                How It <br> Work
            </span>

            <span
                class="hidden md:block absolute -left-1/4 bottom-0 -ml-6 size-36 rounded-tl-xl border-2 border-black border-r-0 border-b-0"></span>
            <span
                class="hidden md:block absolute -right-1/4 bottom-0 -ml-6 size-36 rounded-tr-xl border-2 border-black border-l-0 border-b-0"></span>

            <span
                class="hidden md:block absolute inset-x-1/2 w-0.5 h-20 rounded-tr-xl border-2 border-black border-l-0 border-b-0"></span>

        </div>

        <!-- Steps -->
        <div class="grid md:grid-cols-3 gap-5 md:gap-8 lg:gap-12">
            @foreach ($steps as $step)
                <div
                    class="{{ $step['number'] === 2 ? 'translate-y-0 md:translate-y-16 transform' : '' }} p-3.5 md:p-5 max-h-60 bg-primary space-y-2.5 border-2 border-dark rounded-xl z-1">
                    <h4 class="h7 font-bold font-montserrat text-center">{{ $step['number'] }}
                        {{ $step['title'] }}</h4>
                    <div class="p-5 md:p-8 bg-white aspect-auto md:aspect-3/2 border-0.25 rounded-xl shadow-xl">
                        <ul class="space-y-2.5 text-sm md:text-base opacity-75">
                            @foreach ($step['points'] as $point)
                                <li>→ {{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
