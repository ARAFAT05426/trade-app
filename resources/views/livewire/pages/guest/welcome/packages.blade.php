<?php

use Livewire\Volt\Component;
use App\Models\Package;

new class extends Component {
    public $activeId = null;
    public $packages = [];

    public function mount()
    {
        $this->packages = Package::with([
            'phases' => function ($query) {
                $query->orderBy('phase_number');
            },
        ])
            ->active()
            ->orderBy('sort_order')
            ->get();

        // Set first package as active by default
        if ($this->packages->isNotEmpty()) {
            $this->activeId = $this->packages->first()->id;
        }
    }

    public function selectPackage($packageId)
    {
        $this->activeId = $packageId;
    }

    public function formatCurrency($amount)
    {
        return '$' . number_format($amount / 100, 0);
    }

    public function formatPercentage($percentage)
    {
        return $percentage ? $percentage . '%' : 'N/A';
    }

    public function formatDollarAmount($percentage, $baseAmount)
    {
        if (!$percentage || !$baseAmount) {
            return '';
        }
        $dollarAmount = ($percentage / 100) * $baseAmount;
        return ' ($' . number_format($dollarAmount, 0) . ')';
    }

    public function getPhaseLabel($phase)
    {
        if ($phase->phase_label) {
            return $phase->phase_label;
        }

        return $phase->phase_number == 0 ? 'Funded' : 'Phase ' . $phase->phase_number;
    }
}; ?>

<section class="mt-8 sm:mt-12 lg:mt-16 py-8 sm:py-12 lg:py-16">
    <div class="container space-y-8 md:space-y-10">
        <h3 class="h3 font-bold font-montserrat text-center">
            Choose Your <span class="text-primary">Account</span>
        </h3>

        @if ($packages->isEmpty())
            <div class="text-center py-12">
                <p class="text-lg italic opacity-75">No packages available.</p>
            </div>
        @else
            {{-- Package Tabs --}}
            <div class="w-fit mx-auto bg-dark px-5 py-3.5 md:px-5 md:py-3.5 rounded-xl overflow-hidden">
                <div class="flex flex-wrap gap-3.5">
                    @foreach ($packages as $package)
                        <button wire:click="selectPackage({{ $package->id }})"
                            class="px-5 py-2.5 font-semibold text-lg font-montserrat rounded-xl transition-all duration-300 {{ $activeId == $package->id ? 'bg-primary text-white' : 'text-primary' }}">
                            {{ $package->label ?: '$' . number_format($package->starting_balance) }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Active Package Details --}}
            @php
                $active = $packages->firstWhere('id', $activeId);
            @endphp

            @if ($active)
                {{-- Phase Cards --}}
                @if ($active->phases->isEmpty())
                    <div class="text-center py-12">
                        <p class="text-lg italic opacity-75">No phases configured for this package.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($active->phases as $phase)
                            <div class="bg-carbon text-white p-5 md:p-8 space-y-5 rounded-xl">
                                {{-- Phase Header --}}
                                <div class="flex-between">
                                    <h3 class="h5 font-semibold font-montserrat line-clamp-1">
                                        {{ $this->getPhaseLabel($phase) }}
                                    </h3>
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"
                                        class="min-w-fit size-10 p-1 border-0.25 border-red-200 rounded-full">
                                        <path fill-rule="evenodd"
                                            d="M19.916 4.626a.75.75 0 0 1 .208 1.04l-9 13.5a.75.75 0 0 1-1.154.114l-6-6a.75.75 0 0 1 1.06-1.06l5.353 5.353 8.493-12.74a.75.75 0 0 1 1.04-.207Z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>

                                {{-- Phase Details --}}
                                <div class="space-y-1.5 text-sm pt-3.5 border-t border-t-muted">
                                    {{-- Time Limit --}}
                                    <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                        <span class="font-medium">Time Limit</span>
                                        <span class=" font-semibold">
                                            @if ($phase->time_limit_unlimited)
                                                UNLIMITED
                                            @else
                                                {{ $phase->time_limit_days }} DAYS
                                            @endif
                                        </span>
                                    </div>

                                    {{-- Maximum Daily Loss --}}
                                    @if ($phase->max_daily_loss_percent)
                                        <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                            <span class="font-medium">Maximum Daily Loss</span>
                                            <span class=" font-semibold">
                                                {{ $this->formatPercentage($phase->max_daily_loss_percent) }}{{ $this->formatDollarAmount($phase->max_daily_loss_percent, $active->starting_balance) }}
                                            </span>
                                        </div>
                                    @endif

                                    {{-- Maximum Overall Loss --}}
                                    @if ($phase->max_overall_loss_percent)
                                        <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                            <span class="font-medium">Maximum Overall Loss</span>
                                            <span class=" font-semibold">
                                                {{ $this->formatPercentage($phase->max_overall_loss_percent) }}{{ $this->formatDollarAmount($phase->max_overall_loss_percent, $active->starting_balance) }}
                                            </span>
                                        </div>
                                    @endif

                                    {{-- Profit Target --}}
                                    <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                        <span class="font-medium">Profit Target</span>
                                        <span class=" font-semibold">
                                            @if ($phase->profit_target_percent)
                                                {{ $this->formatPercentage($phase->profit_target_percent) }}{{ $this->formatDollarAmount($phase->profit_target_percent, $active->starting_balance) }}
                                            @else
                                                N/A
                                            @endif
                                        </span>
                                    </div>

                                    {{-- Profit Share --}}
                                    <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                        <span class="font-medium">Profit Share</span>
                                        <span class=" font-semibold">
                                            {{ $this->formatPercentage($phase->profit_share_percent) }}
                                        </span>
                                    </div>

                                    {{-- Leverage --}}
                                    @if ($phase->leverage)
                                        <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                            <span class="font-medium">Leverage</span>
                                            <span class=" font-semibold">{{ $phase->leverage }}</span>
                                        </div>
                                    @endif

                                    {{-- Reset Discount --}}
                                    @if ($phase->reset_discount_percent)
                                        <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                            <span class="font-medium">Reset Discount</span>
                                            <span
                                                class=" font-semibold">{{ $this->formatPercentage($phase->reset_discount_percent) }}</span>
                                        </div>
                                    @endif

                                    {{-- One-Time Fee --}}
                                    <div class="px-5 py-3.5 flex-between bg-dark rounded-xl">
                                        <span class="font-medium">One-Time Fee</span>
                                        <span class=" font-semibold">
                                            @if ($phase->one_time_fee_type === 'none' || !$phase->one_time_fee_cents)
                                                N/A
                                            @else
                                                {{ $this->formatCurrency($phase->one_time_fee_cents) }}
                                                @if ($phase->one_time_fee_type === 'refund')
                                                    <span class="text-sm text-green-600">(Refundable)</span>
                                                @endif
                                            @endif
                                        </span>
                                    </div>

                                    {{-- Custom Attributes --}}
                                    @if ($phase->attributes)
                                        @php
                                            $attributes = json_decode($phase->attributes, true);
                                        @endphp
                                        @if ($attributes)
                                            <div class="pt-2.5 space-y-1.5">
                                                <div class="w-full flex items-center gap-1.5">
                                                    <span
                                                        class="inline-block w-full border-b-0.25 border-b-muted"></span>
                                                    <h4
                                                        class="text-xs md:text-sm font-semibold font-montserrat text-nowrap">
                                                        Additional
                                                        Features
                                                    </h4>
                                                    <span
                                                        class="inline-block w-full border-b-0.25 border-b-muted"></span>
                                                </div>
                                                @foreach ($attributes as $key => $value)
                                                    <div
                                                        class="px-5 py-3.5 flex-between gap-3.5 bg-dark rounded-xl text-sm">
                                                        <span
                                                            class="text-nowrap capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                                        <span
                                                            class=" font-medium line-clamp-1">{{ $value }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        @endif
    </div>
</section>
