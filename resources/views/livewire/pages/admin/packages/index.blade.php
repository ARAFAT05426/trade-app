<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Package;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'packages' => Package::orderBy('sort_order', 'asc')->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $package = Package::find($id);

            if (!$package) {
                session()->flash('error', 'Package not found.');
                return;
            }

            $package->delete();
            session()->flash('success', 'Package deleted successfully.');
            redirect()->route('admin.packages.index');
        } catch (\Throwable $e) {
            \Log::error('Error deleting package', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the package. Please try again.');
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
            <a href="{{ route('admin.packages.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Package
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-100/75 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Label</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Program Type</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Starting Balance</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Leverage</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $index => $package)
                        <tr class="hover:bg-gray-100/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($packages->currentPage() - 1) * $packages->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium capitalize">
                                {{ $package->label ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $package->program_type ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                ${{ number_format($package->starting_balance) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $package->leverage ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($package->status)" :text="strtolower($package->status)" />
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.packages.edit', $package->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-3.5" />
                                    </a>
                                    <button wire:click.prevent="delete({{ $package->id }})"
                                        onclick="confirm('Are you sure you want to delete this package?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No Packages found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $packages->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</section>
