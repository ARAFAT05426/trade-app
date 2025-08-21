<?php

use Livewire\Volt\Component;

new class extends Component {
    public $packages = [
        'Target Audience' => ['Customers new to Prop Firms or Derivatives Markets', 'Experienced traders looking for a quick solution'],
        'Fee Structure' => ['Low fees, perfect for beginners and suitable for all levels', 'Reasonable fees, suitable for professional traders'],
        'Process' => ['Simple 2-phase process, easy for customers to get familiar', 'Immediate funding, no need for challenge phase'],
        'Account Type' => ['Accounts for all asset types', 'Focused on one specific asset type to optimize profit'],
        'Trading Flexibility' => ['No limit on news, swing, or scalp trading, no contract size limits', 'No limit on news, swing, or scalp trading, no contract size limits'],
        'Profit Sharing' => ['Reward sharing from the challenge phase and 90% rate after funding', 'Reward sharing up to 90% as soon as the account meets conditions'],
        'Retry Option' => ['Reset discount program for retake the challenge phase at a lower cost', 'Not Available'],
        'Best Option For' => ['Beginners, to get familiar and develop trading skills at the lowest cost', 'Experienced traders, looking for flexibility and quick profitability'],
    ];
};
?>

<section class="py-8 sm:py-12 lg:py-16">
    <div class="container space-y-8 md:space-y-10">
        <!-- Header -->
        <h3 class="h3 font-bold font-montserrat text-center">
            Why Choose <span class="text-primary">WeMaster Trade</span>
        </h3>
        <!-- Desktop Table - Hidden on mobile -->
        <div class="hidden md:block rounded-xl border-0.25 border-primary overflow-hidden">
            <table class="w-full border-collapse">
                <!-- Table Header -->
                <thead class="">
                    <tr class="bg-primary">
                        <th class="px-8 py-6 h7 font-montserrat tracking-wider text-left">
                            Criteria
                        </th>
                        <th class="px-8 py-6 h7 font-montserrat tracking-wider text-center">
                            Challenge Package
                        </th>
                        <th class="px-8 py-6 h7 font-montserrat tracking-wider text-center">
                            Instant Package
                        </th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y-0.25 divide-primary">
                    @forelse($packages as $criteria => $values)
                        <tr class="group transition-all duration-300">
                            <!-- Criteria Column -->
                            <td class="px-8 py-5 font-semibold transition-all duration-300">
                                {{ $criteria }}
                            </td>

                            <!-- Challenge Package Column -->
                            <td class="px-8 py-5 border-l-0.25 border-primary">
                                <span class="text-wrap">
                                    {{ $values[0] }}
                                </span>
                            </td>

                            <!-- Instant Package Column -->
                            <td class="px-8 py-5 border-l-0.25 border-primary">
                                <span class="text-wrap">
                                    {{ $values[1] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-16 text-center">
                                <div class="flex-center flex-col opacity-75">
                                    <svg class="size-10 md:size-16" viewBox="0 0 1024 1024" fill="currentColor">
                                        <path fill="currentColor"
                                            d="m665.216 768 110.848 192h-73.856L591.36 768H433.024L322.176 960H248.32l110.848-192H160a32 32 0 0 1-32-32V192H64a32 32 0 0 1 0-64h896a32 32 0 1 1 0 64h-64v544a32 32 0 0 1-32 32H665.216zM832 192H192v512h640V192zM352 448a32 32 0 0 1 32 32v64a32 32 0 0 1-64 0v-64a32 32 0 0 1 32-32zm160-64a32 32 0 0 1 32 32v128a32 32 0 0 1-64 0V416a32 32 0 0 1 32-32zm160-64a32 32 0 0 1 32 32v192a32 32 0 1 1-64 0V352a32 32 0 0 1 32-32z">
                                        </path>
                                    </svg>
                                    <div class="font-medium italic">No package data available at this time</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card Layout - Visible on mobile only -->
        <div class="md:hidden space-y-5">
            @forelse($packages as $criteria => $values)
                <div class="rounded-xl border-0.25 border-primary overflow-hidden bg-white">
                    <!-- Criteria Header -->
                    <div class="bg-primary px-6 py-4">
                        <h3 class="h7 font-montserrat tracking-wider font-semibold">{{ $criteria }}</h3>
                    </div>

                    <!-- Package Comparison -->
                    <div class="flex flex-col divide-y-0.25 divide-primary">
                        <!-- Challenge Package -->
                        <div class="px-6 py-4">
                            <div class="font-semibold text-sm mb-2 text-primary">Challenge Package</div>
                            <div class="text-sm leading-relaxed">{{ $values[0] }}</div>
                        </div>

                        <!-- Instant Package -->
                        <div class="px-6 py-4">
                            <div class="font-semibold text-sm mb-2 text-primary">Instant Package</div>
                            <div class="text-sm leading-relaxed">{{ $values[1] }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border-0.25 border-primary bg-white p-8">
                    <div class="flex flex-col items-center opacity-75">
                        <svg class="size-12 mb-3" viewBox="0 0 1024 1024" fill="currentColor">
                            <path fill="currentColor"
                                d="m665.216 768 110.848 192h-73.856L591.36 768H433.024L322.176 960H248.32l110.848-192H160a32 32 0 0 1-32-32V192H64a32 32 0 0 1 0-64h896a32 32 0 1 1 0 64h-64v544a32 32 0 0 1-32 32H665.216zM832 192H192v512h640V192zM352 448a32 32 0 0 1 32 32v64a32 32 0 0 1-64 0v-64a32 32 0 0 1 32-32zm160-64a32 32 0 0 1 32 32v128a32 32 0 0 1-64 0V416a32 32 0 0 1 32-32zm160-64a32 32 0 0 1 32 32v192a32 32 0 1 1-64 0V352a32 32 0 0 1 32-32z">
                            </path>
                        </svg>
                        <div class="font-medium italic text-center">No package data available at this time</div>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Footer Note -->
        <div class="text-center">
            <a href="#"
                class="inline-flex items-center gap-0.5 px-8 py-3.5 bg-dark text-white rounded-md transition-all duration-300 hover:bg-opacity-90">
                <svg class="size-5" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z">
                    </path>
                </svg>
                Explore Instant Package
            </a>
        </div>
    </div>
</section>
