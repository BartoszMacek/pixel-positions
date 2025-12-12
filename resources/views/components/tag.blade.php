@props(['tag', 'size' => 'base'])

<a class="
{{ $size === 'base' ? 'text-lg py-1.5 px-4' : 'text-2xs py-1 px-2' }}
 bg-white/10 rounded-sm font-bold hover:bg-white/25"
    href="/tags/{{ strtolower($tag->name) }}">{{ $tag->name }}</a>
