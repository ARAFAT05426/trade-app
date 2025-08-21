<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use App\Models\Package;

new class extends Component {
    public Package $package;

    // Core package info (matches migration)
    public ?string $program_type = null;
    public ?string $label = null;
    public int $starting_balance = 0;

    // Default leverage/discount
    public ?string $leverage = null;
    public ?float $reset_discount_percent = null;

    // Flexible rules (JSON)
    public array $rules = [];
    public ?array $custom_rules = null;

    // Admin controls
    public int $sort_order = 0;
    public string $status = 'active';

    public function mount(Package $package)
    {
        $this->package = $package;

        $this->program_type = $package->program_type;
        $this->label = $package->label;
        $this->starting_balance = $package->starting_balance;
        $this->leverage = $package->leverage;
        $this->reset_discount_percent = $package->reset_discount_percent;

        // Handle rules decoding and separation
        $decodedRules = $package->rules ? json_decode($package->rules, true) : [];
        $this->rules = [];
        $this->custom_rules = [];

        // Separate predefined rules from custom rules
        $predefinedRules = ['news_trading', 'weekend_holding', 'consistency_bps', 'max_daily_loss_bps'];
        foreach ($decodedRules as $key => $value) {
            if (in_array($key, $predefinedRules)) {
                $this->rules[$key] = $value;
            } else {
                $this->custom_rules[] = ['name' => $key, 'value' => $value];
            }
        }

        $this->sort_order = $package->sort_order;
        $this->status = $package->status;
    }

    protected function rules(): array
    {
        return [
            'program_type' => ['nullable', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:255'],
            'starting_balance' => ['required', 'integer', 'min:0'],
            'leverage' => ['nullable', 'string', 'max:255'],
            'reset_discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'draft'])],
            'custom_rules.*.name' => ['required', 'string', 'max:100'],
            'custom_rules.*.value' => ['required', 'string', 'max:255'],
        ];
    }

    public function addCustomRule()
    {
        $this->custom_rules[] = ['name' => '', 'value' => ''];
    }

    public function removeCustomRule($index)
    {
        unset($this->custom_rules[$index]);
        $this->custom_rules = array_values($this->custom_rules); // reindex
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Merge predefined rules with custom rules
            $finalRules = $this->rules;
            if (!empty($this->custom_rules)) {
                foreach ($this->custom_rules as $customRule) {
                    if (!empty($customRule['name']) && !empty($customRule['value'])) {
                        $finalRules[$customRule['name']] = $customRule['value'];
                    }
                }
            }

            // Convert rules array to JSON
            $validated['rules'] = !empty($finalRules) ? json_encode($finalRules) : null;

            $this->package->update($validated);

            session()->flash('success', 'Package updated successfully!');
            return redirect()->route('admin.packages.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Package update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while updating the package. Please try again.',
            ]);
        }
    }
}; ?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">

        {{-- Core Package Information --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Core Package Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.select-field name="program_type" label="Program Type" model="program_type" :value="$program_type"
                    :options="[
                        ['value' => '', 'label' => 'Select Program Type'],
                        ['value' => 'No Challenge', 'label' => 'No Challenge'],
                        ['value' => 'Evaluation', 'label' => 'Evaluation'],
                        ['value' => 'Express', 'label' => 'Express'],
                        ['value' => 'Standard', 'label' => 'Standard'],
                    ]" :error="$errors->first('program_type')" />

                <x-fields.text-field name="label" label="Package Label" model="label" placeholder="e.g. $10,000"
                    :error="$errors->first('label')" />

                <x-fields.numeric-field name="starting_balance" label="Starting Balance (USD)" model="starting_balance"
                    min="0" :required="true" :error="$errors->first('starting_balance')" />
            </div>
        </x-common.widget>

        {{-- Trading Settings --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Trading Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="leverage" label="Leverage" model="leverage" placeholder="e.g. 1:100"
                    :error="$errors->first('leverage')" />

                <x-fields.numeric-field name="reset_discount_percent" label="Reset Discount (%)"
                    model="reset_discount_percent" min="0" max="100" step="0.01" :error="$errors->first('reset_discount_percent')" />
            </div>
        </x-common.widget>

        {{-- Rules Configuration --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Rules Configuration</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <x-fields.select-field name="rules.news_trading" label="Allow News Trading"
                        model="rules.news_trading" :value="$rules['news_trading'] ?? ''" :options="[
                            ['value' => '', 'label' => 'Select Option'],
                            ['value' => 'true', 'label' => 'Yes'],
                            ['value' => 'false', 'label' => 'No'],
                        ]" />

                    <x-fields.select-field name="rules.weekend_holding" label="Allow Weekend Holding"
                        model="rules.weekend_holding" :value="$rules['weekend_holding'] ?? ''" :options="[
                            ['value' => '', 'label' => 'Select Option'],
                            ['value' => 'true', 'label' => 'Yes'],
                            ['value' => 'false', 'label' => 'No'],
                        ]" />

                    <x-fields.numeric-field name="rules.consistency_bps" label="Consistency Rule (bps)"
                        model="rules.consistency_bps" min="0" />

                    <x-fields.numeric-field name="rules.max_daily_loss_bps" label="Max Daily Loss (bps)"
                        model="rules.max_daily_loss_bps" min="0" />
                </div>

                {{-- Custom Rules Section --}}
                <div class="mt-5">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="text-lg font-medium text-gray-700">Custom Rules</h4>
                        <button type="button" wire:click="addCustomRule" class="btn-secondary px-3 py-2 text-sm">
                            Add Custom Rule
                        </button>
                    </div>

                    <div class="space-y-3">
                        @forelse ($custom_rules ?? [] as $index => $rule)
                            <div class="flex flex-wrap md:flex-nowrap gap-2.5 items-end">
                                <x-fields.text-field class="w-full" label="#{{ $index + 1 }} Rule Name"
                                    name="custom_rules.{{ $index }}.name"
                                    model="custom_rules.{{ $index }}.name"
                                    placeholder="e.g. max_positions, trading_hours" :error="$errors->first('custom_rules.' . $index . '.name')" />

                                <x-fields.text-field class="w-full" label="#{{ $index + 1 }} Rule Value"
                                    name="custom_rules.{{ $index }}.value"
                                    model="custom_rules.{{ $index }}.value" placeholder="e.g. 10, 09:00-17:00"
                                    :error="$errors->first('custom_rules.' . $index . '.value')" />

                                <button type="button" wire:click="removeCustomRule({{ $index }})"
                                    class="btn-danger px-3.5 py-3" title="Remove Rule">
                                    <x-icons.trash class="size-4" />
                                </button>
                            </div>
                        @empty
                            <div class="min-h-20 flex-center des italic">
                                No custom rules added yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-common.widget>

        {{-- Admin Settings --}}
        <x-common.widget class="bg-body pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Admin Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.numeric-field name="sort_order" label="Sort Order" model="sort_order" min="0"
                    :error="$errors->first('sort_order')" />
                <x-fields.select-field name="status" label="Status" model="status" :value="$status"
                    :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :error="$errors->first('status')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Package
        </button>
    </form>
</section>
