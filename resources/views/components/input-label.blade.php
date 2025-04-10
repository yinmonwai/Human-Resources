@props(['value'])

<div class="h-[37.05px] mb-2">
<label {{ $attributes->merge(['class' => 'text-sm text-gray-950 font-arial font-medium font-semibold']) }}>
    {{ $value ?? $slot }}
</label>
</div>
