<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $question->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-50 text-green-800 border border-green-200 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-6">
                    <p class="text-sm text-gray-500 mb-4">
                        Por {{ $question->user->name ?? 'Anónimo' }} — {{ $question->created_at->format('d/m/Y H:i') }}
                    </p>

                    <div class="prose max-w-none">
                        {!! nl2br(e($question->body)) !!}
                    </div>

                    <div class="mt-6 flex items-center justify-between">
                        <a href="{{ route('questions.index') }}" class="text-gray-600 hover:underline">
                            ← Volver al listado
                        </a>

                        @can('update', $question)
                            <div class="flex items-center gap-3">
                                <a href="{{ route('questions.edit', $question) }}"
                                   class="px-3 py-2 rounded bg-gray-100 hover:bg-gray-200">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('questions.destroy', $question) }}"
                                      onsubmit="return confirm('¿Eliminar esta pregunta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-2 rounded bg-red-600 text-white hover:bg-red-700">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
