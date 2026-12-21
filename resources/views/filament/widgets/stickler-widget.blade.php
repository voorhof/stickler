@php
    use Filament\Support\Enums\IconPosition;
    use Filament\Support\Icons\Heroicon;
@endphp
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <x-filament::link color="primary" :href="route('welcome.index')">
                {{ config('app.name') }}
            </x-filament::link>
        </x-slot>

        {{ $this->content }}
    </x-filament::section>
</x-filament-widgets::widget>
