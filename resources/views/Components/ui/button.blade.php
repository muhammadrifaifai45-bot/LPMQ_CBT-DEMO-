@props(['type' => 'submit'])

<button 
type={{ $type }}
{{ $attributes->merge([
    'class' => 'w-full py-3 px-6 bg-[#138A1E] hover:bg-[#0F6E17] active:scale-[0.99] text-white font-semibold text-sm rounded-lg shadow-sm transition-all cursor-pointer '
]) }}
>
 {{ $slot }}
</button>
