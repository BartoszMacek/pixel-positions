@props(['job'])

<x-panel>
    <div class="text-sm">{{ $job->emplyer->name }}</div>

    <div class="text-center py-4">
        <h3 class="text-xl mb-2 ease-in-out duration-300 group-hover:text-blue-700 text-bold">
            <a href="{{ $job->url }}">
                {{ $job->title }}
            </a>
        </h3>
        <p class="text-xs mt-4">{{ $job->salary }}</p>
    </div>


    <div class="flex justify-between items-end">
        <div class="flex space-x-2">
            @foreach ($job->tags as $tag)
                <x-tag size="sm" :$tag />
            @endforeach

        </div>

        <div>
            <x-emplyer-logo :width="42" :employer="$job->emplyer"></x-emplyer-logo>
        </div>
    </div>
</x-panel>
