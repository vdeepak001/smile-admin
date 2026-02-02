<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Allocated Courses') }}
        </h2>
    </x-slot>

    <livewire:college.course.index />
</x-app-layout>
