@props(['employer', 'width' => 90])

{{-- <img class="rounded-xl" src="https://picsum.photos/id/{{ rand(100, 999) }}/{{ $width }}" alt=""> --}}
<img class="rounded-xl" src="{{ asset($employer->logo) }}" alt="" width="{{ $width }}">
