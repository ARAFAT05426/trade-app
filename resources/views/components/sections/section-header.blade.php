@props(['title', 'subtitle' => null, 'actionItem' => null, 'class' => '', 'titleClass' => ''])

<header class="flex items-center justify-between gap-1.5 {{ $class }}" aria-label="Section: {{ $title }}">
    <div class="space-y-1.5">
        @if ($subtitle)
            <div class="flex items-center gap-1.5 text-sm md:text-base opacity-85">
                {!! $subtitle !!}
            </div>
        @endif

        <h2 class="{{ $titleClass ?: 'h3 font-montserrat capitalize' }}">
            {{ $title }}
        </h2>
    </div>

    @if ($actionItem)
        <div>
            {!! $actionItem !!}
        </div>
    @endif
</header>
