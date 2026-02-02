<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Degree') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('degrees.update', $degree) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $degree->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Active Status -->
                        <div class="block mt-4">
                            <label for="active_status" class="inline-flex items-center">
                                <input id="active_status" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="active_status" value="1" {{ old('active_status', $degree->active_status) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-600">{{ __('Active') }}</span>
                            </label>
                        </div>

                        <!-- Specializations -->
                        <div class="mt-8 border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Specializations</h3>
                            <div id="specializations-container" class="space-y-3">
                                @forelse($degree->specializations as $spec)
                                    <div class="flex items-center gap-3 specialization-row">
                                        <x-text-input class="block w-full" type="text" name="specializations[]" :value="$spec->name" placeholder="e.g. Computer Science" />
                                        <button type="button" onclick="removeRow(this)" class="text-red-600 hover:text-red-900 focus:outline-none">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @empty
                                    <div class="flex items-center gap-3 specialization-row">
                                        <x-text-input class="block w-full" type="text" name="specializations[]" placeholder="e.g. Computer Science" />
                                        <button type="button" onclick="removeRow(this)" class="text-red-600 hover:text-red-900 focus:outline-none">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="addRow()" class="mt-4 inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                Add Specialization
                            </button>
                        </div>

                        <script>
                            function addRow() {
                                const container = document.getElementById('specializations-container');
                                const div = document.createElement('div');
                                div.className = 'flex items-center gap-3 specialization-row';
                                div.innerHTML = `
                                    <input class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="specializations[]" placeholder="e.g. Mechanical Engineering" />
                                    <button type="button" onclick="removeRow(this)" class="text-red-600 hover:text-red-900 focus:outline-none">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                `;
                                container.appendChild(div);
                            }

                            function removeRow(btn) {
                                const rows = document.querySelectorAll('.specialization-row');
                                if (rows.length > 1) {
                                    btn.closest('.specialization-row').remove();
                                } else {
                                    btn.closest('.specialization-row').querySelector('input').value = '';
                                }
                            }
                        </script>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('degrees.index') }}" class="text-sm text-gray-600 underline mr-4">Cancel</a>
                            <x-primary-button class="ml-4">
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
