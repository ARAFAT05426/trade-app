<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use App\Models\PackagePhase;
use App\Models\Package;

new class extends Component {
    public PackagePhase $packagePhase;

    public ?int $package_id = null;
    public int $phase_number = 1;
    public ?string $phase_label = null;

    // Time limits
    public bool $time_limit_unlimited = true;
    public ?int $time_limit_days = null;

    // Trading limits
    public ?float $max_daily_loss_percent = null;
    public ?float $max_overall_loss_percent = null;
    public ?float $profit_target_percent = null;
    public ?float $profit_share_percent = null;

    // Other settings
    public ?string $leverage = null;
    public ?float $reset_discount_percent = null;

    // One-time fee
    public string $one_time_fee_type = 'active';
    public ?int $one_time_fee_cents = null;

    // Flexible attributes
    public ?array $custom_attributes = null;

    public function mount(PackagePhase $packagePhase)
    {
        $this->packagePhase = $packagePhase;

        $this->package_id = $packagePhase->package_id;
        $this->phase_number = $packagePhase->phase_number;
        $this->phase_label = $packagePhase->phase_label;
        $this->time_limit_unlimited = $packagePhase->time_limit_unlimited;
        $this->time_limit_days = $packagePhase->time_limit_days;
        $this->max_daily_loss_percent = $packagePhase->max_daily_loss_percent;
        $this->max_overall_loss_percent = $packagePhase->max_overall_loss_percent;
        $this->profit_target_percent = $packagePhase->profit_target_percent;
        $this->profit_share_percent = $packagePhase->profit_share_percent;
        $this->leverage = $packagePhase->leverage;
        $this->reset_discount_percent = $packagePhase->reset_discount_percent;
        $this->one_time_fee_type = $packagePhase->one_time_fee_type;
        $this->one_time_fee_cents = $packagePhase->one_time_fee_cents;

        // Handle attributes decoding
        $decodedAttributes = $packagePhase->attributes ? json_decode($packagePhase->attributes, true) : [];
        $this->custom_attributes = [];
        foreach ($decodedAttributes as $key => $value) {
            $this->custom_attributes[] = ['name' => $key, 'value' => $value];
        }
    }

    protected function rules(): array
    {
        return [
            'package_id' => ['required', 'exists:packages,id'],
            'phase_number' => ['required', 'integer', 'min:0', 'max:255', Rule::unique('package_phases')->where(fn($query) => $query->where('package_id', $this->package_id))->ignore($this->packagePhase->id)],
            'phase_label' => ['nullable', 'string', 'max:255'],
            'time_limit_unlimited' => ['required', 'boolean'],
            'time_limit_days' => ['nullable', 'integer', 'min:1'],
            'max_daily_loss_percent' => ['nullable', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'max_overall_loss_percent' => ['nullable', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'profit_target_percent' => ['nullable', 'numeric', 'min:0', 'max:1000', 'decimal:0,2'],
            'profit_share_percent' => ['nullable', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'leverage' => ['nullable', 'string', 'max:255'],
            'reset_discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'one_time_fee_type' => ['required', Rule::in(['active', 'refund', 'none'])],
            'one_time_fee_cents' => ['nullable', 'integer', 'min:0'],
            'custom_attributes.*.name' => ['required', 'string', 'max:100'],
            'custom_attributes.*.value' => ['required', 'string', 'max:255'],
        ];
    }

    public function addCustomAttribute()
    {
        $this->custom_attributes[] = ['name' => '', 'value' => ''];
    }

    public function removeCustomAttribute($index)
    {
        unset($this->custom_attributes[$index]);
        $this->custom_attributes = array_values($this->custom_attributes); // reindex
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Convert custom attributes to JSON
            $attributes = [];
            if (!empty($this->custom_attributes)) {
                foreach ($this->custom_attributes as $customAttribute) {
                    if (!empty($customAttribute['name']) && !empty($customAttribute['value'])) {
                        $attributes[$customAttribute['name']] = $customAttribute['value'];
                    }
                }
            }
            $validated['attributes'] = !empty($attributes) ? json_encode($attributes) : null;

            $this->packagePhase->update($validated);

            session()->flash('success', 'Package Phase updated successfully!');
            return redirect()->route('admin.phases.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Package Phase update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while updating the phase. Please try again.',
            ]);
        }
    }

    public function getPackagesProperty()
    {
        return Package::orderBy('sort_order')->get();
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">

        {{-- Phase Information --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Phase Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.select-field name="package_id" label="Package" model="package_id" :value="$package_id"
                    :options="collect($this->packages)
                        ->map(fn($p) => ['value' => $p->id, 'label' => $p->label ?: 'Package #' . $p->id])
                        ->toArray()" :required="true" :error="$errors->first('package_id')" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <x-fields.numeric-field name="phase_number" label="Phase Number" model="phase_number" min="0"
                        max="255" :required="true" :error="$errors->first('phase_number')" />

                    <x-fields.text-field name="phase_label" label="Phase Label" model="phase_label"
                        placeholder="e.g. Phase 1, Funded" :error="$errors->first('phase_label')" />
                </div>
            </div>
        </x-common.widget>

        {{-- Time Limits --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Time Limits</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.select-field name="time_limit_unlimited" label="Time Limit Type" model="time_limit_unlimited"
                    :value="$time_limit_unlimited ? 'true' : 'false'" :options="[
                        ['value' => 'true', 'label' => 'Unlimited Time'],
                        ['value' => 'false', 'label' => 'Limited Time'],
                    ]" :error="$errors->first('time_limit_unlimited')" />

                @if (!$time_limit_unlimited)
                    <x-fields.numeric-field name="time_limit_days" label="Time Limit (Days)" model="time_limit_days"
                        min="1" :error="$errors->first('time_limit_days')" />
                @endif
            </div>
        </x-common.widget>

        {{-- Trading Limits --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Trading Limits</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.numeric-field name="max_daily_loss_percent" label="Max Daily Loss (%)"
                    model="max_daily_loss_percent" min="0" max="100" step="0.01" :error="$errors->first('max_daily_loss_percent')" />

                <x-fields.numeric-field name="max_overall_loss_percent" label="Max Overall Loss (%)"
                    model="max_overall_loss_percent" min="0" max="100" step="0.01" :error="$errors->first('max_overall_loss_percent')" />

                <x-fields.numeric-field name="profit_target_percent" label="Profit Target (%)"
                    model="profit_target_percent" min="0" max="1000" step="0.01" :error="$errors->first('profit_target_percent')" />

                <x-fields.numeric-field name="profit_share_percent" label="Profit Share (%)"
                    model="profit_share_percent" min="0" max="100" step="0.01" :error="$errors->first('profit_share_percent')" />
            </div>
        </x-common.widget>

        {{-- Other Settings --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Other Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="leverage" label="Leverage" model="leverage" placeholder="e.g. 1:100"
                    :error="$errors->first('leverage')" />

                <x-fields.numeric-field name="reset_discount_percent" label="Reset Discount (%)"
                    model="reset_discount_percent" min="0" max="100" step="0.01" :error="$errors->first('reset_discount_percent')" />
            </div>
        </x-common.widget>

        {{-- One-time Fee --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">One-time Fee</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="one_time_fee_type" label="Fee Type" model="one_time_fee_type"
                    :value="$one_time_fee_type" :options="[
                        ['value' => 'active', 'label' => 'Active'],
                        ['value' => 'refund', 'label' => 'Refund'],
                        ['value' => 'none', 'label' => 'None'],
                    ]" :error="$errors->first('one_time_fee_type')" />

                <x-fields.numeric-field name="one_time_fee_cents" label="Fee Amount (Cents)" model="one_time_fee_cents"
                    min="0" :error="$errors->first('one_time_fee_cents')" />
            </div>
        </x-common.widget>

        {{-- Custom Attributes --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Custom Attributes</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <div class="space-y-3.5">
                    @forelse ($custom_attributes ?? [] as $index => $attribute)
                        <div class="flex flex-wrap md:flex-nowrap gap-2.5 items-end">
                            <x-fields.text-field class="w-full" label="#{{ $index + 1 }} Attribute Name"
                                name="custom_attributes.{{ $index }}.name"
                                model="custom_attributes.{{ $index }}.name"
                                placeholder="e.g. scaling_plan, max_open_positions" :error="$errors->first('custom_attributes.' . $index . '.name')" />

                            <x-fields.text-field class="w-full" label="#{{ $index + 1 }} Attribute Value"
                                name="custom_attributes.{{ $index }}.value"
                                model="custom_attributes.{{ $index }}.value" placeholder="e.g. true, 5"
                                :error="$errors->first('custom_attributes.' . $index . '.value')" />

                            <button type="button" wire:click="removeCustomAttribute({{ $index }})"
                                class="btn-danger px-3.5 py-3" title="Remove Attribute">
                                <x-icons.trash class="size-4" />
                            </button>
                        </div>
                    @empty
                        <div class="min-h-20 flex-center des italic">
                            No custom attributes added yet.
                        </div>
                    @endforelse
                </div>
                <button type="button" wire:click="addCustomAttribute"
                    class="w-full btn-secondary px-3 py-2.5 text-sm">
                    Add Attribute
                </button>
            </div>
        </x-common.widget>

        <button type="submit" class="btn-primary w-full px-6 py-3">
            Update Phase
        </button>
    </form>
</section>
