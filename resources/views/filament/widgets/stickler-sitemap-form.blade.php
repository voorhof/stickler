@php
    use Filament\Support\Icons\Heroicon;
@endphp

@can('edit settings')
    <form method="POST" action="{{ route('filament.admin.sitemap.generate') }}">
        <x-csrf-input />
        <x-filament::link tag="button" type="submit" color="secondary" :icon="Heroicon::OutlinedArrowPath">
            @lang('Generate sitemap')
        </x-filament::link>
    </form>
@endcan
