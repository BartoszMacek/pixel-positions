@props(['job'])

<x-panel class="flex gap-4 w-full">
    <div class="shrink-0">
        <x-emplyer-logo :employer="$job->emplyer"></x-emplyer-logo>
    </div>
    <div class="grow">
        <h4 class="text-xs text-white/70 mb-2 ">

            {{ $job->emplyer->name }}

        </h4>
        <h3 class="text-lg text-bold mease-in-out duration-300 group-hover:text-blue-700 mb-8">
            <a href="{{ $job->url }}">
                {{ $job->title }}
            </a>
        </h3>
        <p class="text-xs text-white/70">{{ $job->salary }}</p>
    </div>
    <div class="shrink-0 flex flex-col justify-between items-end">
        <div class="space-x-4">
            @foreach ($job->tags as $tag)
                <x-tag size="sm" :$tag />
            @endforeach
        </div>
    </div>
</x-panel>
