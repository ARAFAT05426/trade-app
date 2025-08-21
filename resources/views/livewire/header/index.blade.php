<?php
use Livewire\Volt\Component;

new class extends Component {
    public array $items = [];

    public function mount()
    {
        $this->items = [
            'Home' => route('home'),
            'FAQs' => route('faqs'),
        ];
    }
};
?>

<header x-data="{ isOpen: false, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
    :class="{ 'bg-body/90 backdrop-blur-xl shadow-sm': scrolled, 'bg-transparent': !scrolled }"
    class="fixed inset-x-0 top-0 border-b-0.25 z-50 transition-all duration-300">
    <div class="container py-2.5 flex items-center justify-between relative">

        <!-- Logo -->
        <x-common.application-logo href="{{ route('home') }}" class="max-w-16 h-auto text-primary" />

        <!-- Desktop Nav -->
        <nav class="hidden lg:flex items-center gap-8 font-medium">
            @foreach ($items as $name => $url)
                <a href="{{ $url }}"
                    class="relative transition text-gray-700 hover:text-primary
                   {{ request()->url() === $url ? 'text-primary font-semibold' : '' }}">
                    {{ $name }}
                </a>
            @endforeach
        </nav>

        <!-- Mobile Menu Button -->
        <button @click="isOpen = !isOpen" class="lg:hidden p-2 rounded-md text-gray-700 focus:outline-none">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path :class="{ 'hidden': isOpen, 'block': !isOpen }" class="block" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'block': isOpen, 'hidden': !isOpen }" class="hidden" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Mobile Dropdown -->
    <div x-show="isOpen" x-transition.origin.top @click.away="isOpen = false"
        class="lg:hidden absolute inset-x-0 top-full bg-body/90 shadow-sm border-b-0.25 animate-fade-in-down">
        <nav class="flex flex-col px-5 py-3.5 gap-2.5 text-base font-medium">
            @foreach ($items as $name => $url)
                <a href="{{ $url }}"
                    class="transition hover:text-primary
                   {{ request()->url() === $url ? 'text-primary font-semibold' : '' }}"
                    @click="isOpen = false">
                    {{ $name }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
