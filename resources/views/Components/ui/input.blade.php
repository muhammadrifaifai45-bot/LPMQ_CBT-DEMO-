@props(['type' => 'text', 'name', 'label'=>'null', 'placeholder' => '', 'required' => false])


<div class="w-full">
    @if($label)
    <label for="{{ $name }}" class="block-text text-[11px] font-medium text-gray-800 mb-1">
        {{ $label }}
    </label>
    @endif
</div>
<input 
id="{{ $name }}"
type = "{{ $type }}"
name = "{{ $name }}"
placeholder= "{{ $placeholder }}"
{{ $required ? 'required' : '' }}
{{ $attributes->merge([
    'class' => 'w-full px-4 py-3 text-sm text-gray-700 bg-[#EFEFEF] border border-gray-400 rounded-lg focus:outline-none focus:ring-[#1B682D] focus:bg-white transition-all placeholder:text-gray-500'
]) }}

>