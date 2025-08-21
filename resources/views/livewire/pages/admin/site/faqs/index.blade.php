<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Faq;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'faqs' => Faq::orderBy('sort_order', 'asc')->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $faq = Faq::find($id);

            if (!$faq) {
                session()->flash('error', 'FAQ not found.');
                return;
            }

            $faq->delete();

            session()->flash('success', 'FAQ deleted successfully.');
            redirect()->route('site.faqs.index');
        } catch (\Throwable $e) {
            \Log::error('Error deleting FAQ', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the FAQ. Please try again.');
        }
    }
};
?>


<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-body p-5 overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('site.faqs.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New FAQ
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-100/75 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Question</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Sort Order</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faqs as $index => $faq)
                        <tr class="hover:bg-gray-100/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($faqs->currentPage() - 1) * $faqs->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ Str::limit($faq->question, 25) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $faq->sort_order }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($faq->status)" :text="strtolower($faq->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $faq->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('site.faqs.edit', $faq->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    <button wire:click.prevent="delete({{ $faq->id }})"
                                        onclick="confirm('Are you sure you want to delete this FAQ?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No FAQs found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $faqs->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-100/75 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 7; $k++)
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 7; $j++)
                                <td class="px-5 py-2.5 text-center border border-dashed">
                                    <div class="h-5 bg-gray-200 rounded w-full mx-auto"></div>
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
