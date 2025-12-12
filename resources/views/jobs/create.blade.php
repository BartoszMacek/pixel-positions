<x-layout>
    <x-page-heading>New Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">
        <x-forms.input label="Job Title" name="title" type="text"
            placeholder="Full Stack Laravel + Vue.js Developer" />
        <x-forms.input label="Salary" name="salary" type="text" placeholder="$120,000 USD" />
        <x-forms.input label="Location" name="location" type="text" placeholder="Winter Park, Florida" />

        <x-forms.select label="Schedule" name="schedule">
            <option>Part Time</option>
            <option>Full Time</option>
        </x-forms.select>

        <x-forms.input label="Emplyer Website" name="url" placeholder="https://www.google.com/jobs-offer/" />
        <x-forms.checkbox label="Do you want feature your job offer ?(Costs Extra)" name="featured" />

        <x-forms.divider />

        <x-forms.input label="Tags (coma separated)" name="tags" type="text"
            placeholder="Frontend, Backend, Vue.js, React, TypeScript" />

        <x-forms.button>Post Job Offer</x-forms.button>
    </x-forms.form>

</x-layout>
