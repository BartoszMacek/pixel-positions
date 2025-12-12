<x-layout>
    <div class="space-y-10">

        <section>
            <h1 class="text-center text-3xl font-bold"><span class="text-blue-200">Let's</span> Find You A Great Job</h1>
            {{-- <form action="" class="w-full  max-w-2xl mx-auto">
                <input name="job-search" type="text" 
                   >
            </form> --}}

            <x-forms.form action="/search" class="w-full  max-w-2xl mx-auto">
                <x-forms.input
                    class="bg-white/5 py-4 px-5 rounded-2xl my-8 w-full placeholder:text-white/20 border border-white/10 focus-visible:border-white/40 focus-visible:outline-0 ease-in-out duration-300"
                    :label="false" name="q" placeholder="I'm looking for ..."></x-forms.input>

            </x-forms.form>
        </section>

        <section>
            <x-heading>Top Jobs</x-heading>
            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                @foreach ($jobs as $job)
                    @if ($job->featured)
                        <x-job-card :$job />
                    @endif
                @endforeach
            </div>
        </section>

        <section>
            <x-heading>Tags</x-heading>

            <div class="flex flex-wrap gap-4 mt-6">
                @foreach ($tags as $tag)
                    <x-tag :$tag />
                @endforeach
            </div>
        </section>

        <section>
            <x-heading>Recent Jobs</x-heading>
            <div class="flex flex-wrap gap-6 mt-6">

                @foreach ($jobs as $job)
                    @if (!$job->featured)
                        <x-job-card-wide :$job />
                    @endif
                @endforeach


            </div>

        </section>
    </div>
</x-layout>
