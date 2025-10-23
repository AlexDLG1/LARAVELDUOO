{{-- resources/views/questions/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar pregunta') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- FORM ACTUALIZAR (NO anidar otros forms adentro) --}}
                    <form id="updateForm" method="POST" action="{{ route('questions.update', $question) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="title" value="Título" />
                            <x-text-input
                                id="title"
                                name="title"
                                type="text"
                                class="mt-1 block w-full"
                                value="{{ old('title', $question->title) }}"
                                required
                                autofocus
                            />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="body" value="Contenido" />
                            <textarea
                                id="body"
                                name="body"
                                rows="8"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >{{ old('body', $question->body) }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>
                    </form>

                    {{-- FORM ELIMINAR (separado, sin anidar) --}}
                    <form id="deleteForm" method="POST" action="{{ route('questions.destroy', $question) }}" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>

                    <div class="mt-6 flex items-center gap-3">
                        <a href="{{ route('questions.show', $question) }}" class="text-gray-600 hover:text-gray-800">
                            ← Volver
                        </a>

                        {{-- Botón eliminar envía su propio form --}}
                        <button
                            type="submit"
                            form="deleteForm"
                            onclick="return confirm('¿Seguro que deseas eliminar esta pregunta?')"
                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-white hover:bg-red-700"
                        >
                            Eliminar
                        </button>

                        {{-- Botón actualizar envía el form de update --}}
                        <button
                            type="submit"
                            form="updateForm"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-white hover:bg-gray-900"
                        >
                            Actualizar
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
