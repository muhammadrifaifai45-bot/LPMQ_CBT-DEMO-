@props(['type' => 'text', 'name', 'placeholder' => '', 'required' => false])

<input 
type = "{{ $type }}"
name = "{{ $name }}"
placeholder= "{{ $placeholder }}"
{{ $required ? 'required' : '' }}
{{ $attributes->merge([
    'class' => 'w-full px-4 py-3 text-sm text-gray-700 bg-[#EFEFEF] border border-gray-400 rounded-lg focus:outline-none focus:ring-[#1B682D] focus:bg-white transition-all placeholder:text-gray-500'
]) }}

>