<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\PackagePhase;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'phases' => PackagePhase::with('package')->orderBy('package_id')->orderBy('phase_number')->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $phase = PackagePhase::find($id);

            if (!$phase) {
                session()->flash('error', 'Phase not found.');
                return;
            }

            $phase->delete();
            session()->flash('success', 'Phase deleted successfully.');
            redirect()->route('admin.phases.index');
        } catch (\Throwable $e) {
            \Log::error('Error deleting phase', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the phase. Please try again.');
        }
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-body p-5 overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('admin.phases.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Phase
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-100/75 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed text-center">#</th>
                        <th class="px-5 py-4 border border-dashed text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed text-center">Phase</th>
                        <th class="px-5 py-4 border border-dashed text-center">Profit Target</th>
                        <th class="px-5 py-4 border border-dashed text-center">Daily Loss</th>
                        <th class="px-5 py-4 border border-dashed text-center">Max Loss</th>
                        <th class="px-5 py-4 border border-dashed text-center">Profit Share</th>
                        <th class="px-5 py-4 border border-dashed text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phases as $index => $phase)
                        <tr class="hover:bg-gray-100/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($phases->currentPage() - 1) * $phases->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium capitalize">
                                {{ $phase->package->label ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold">
                                {{ $phase->phase_label ?? 'Phase ' . $phase->phase_number }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $phase->profit_target_percent ? $phase->profit_target_percent . '%' : '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $phase->max_daily_loss_percent ? $phase->max_daily_loss_percent . '%' : '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $phase->max_overall_loss_percent ? $phase->max_overall_loss_percent . '%' : '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $phase->profit_share_percent ? $phase->profit_share_percent . '%' : '—' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.phases.edit', $phase->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-3.5" />
                                    </a>
                                    <button wire:click.prevent="delete({{ $phase->id }})"
                                        onclick="confirm('Are you sure you want to delete this phase?') || event.stopImmediatePropagation()"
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
                                No Phases found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $phases->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</section>
