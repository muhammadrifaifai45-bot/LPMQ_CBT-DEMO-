<x-filament-panels::page>
    {{-- Banner ijo --}}
        <div style="
        height: 4.5rem;
        width: 100%;
        background: linear-gradient(90deg, #058C14 0%, #A1F2A6 100%);
        border-radius: 0.75rem;
        border: 1px solid #E9E9E9;
        "></div>
        {{-- Render Widget --}}
       <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        @livewire(\App\Filament\Widgets\ShortcutMenuWidget::class)
        @livewire(\App\Filament\Widgets\PesertaTerbaruWidget::class)
    </div>
</x-filament-panels::page>

