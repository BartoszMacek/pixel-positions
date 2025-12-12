@php
    $classes =
        'p-4 rounded-lg bg-white/5 border border-transparent hover:border-blue-700/50 group ease-in-out duration-300';
@endphp
<div {{ $attributes(['class' => $classes]) }}>
    {{ $slot }}
</div>
