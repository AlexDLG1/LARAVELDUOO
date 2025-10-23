<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Preguntas') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-50 text-green-800 border border-green-200 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-6">
                    @auth
                        <div class="mb-4">
                            <a href="{{ route('questions.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Nueva pregunta
                            </a>
                        </div>
                    @endauth

                    @if ($questions->count())
                        <ul class="divide-y divide-gray-200">
                            @foreach ($questions as $q)
                                <li class="py-4 flex items-start justify-between">
                                    <div>
                                        <a href="{{ route('questions.show', $q) }}"
                                           class="text-lg font-semibold text-indigo-700 hover:underline">
                                            {{ $q->title }}
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Por {{ $q->user->name ?? 'Anónimo' }} —
                                            {{ $q->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>

                                    @can('update', $q)
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('questions.edit', $q) }}"
                                               class="px-3 py-1 text-sm rounded bg-gray-100 hover:bg-gray-200">
                                                Editar
                                            </a>
                                            <form method="POST" action="{{ route('questions.destroy', $q) }}"
                                                  onsubmit="return confirm('¿Eliminar esta pregunta?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 text-sm rounded bg-red-600 text-white hover:bg-red-700">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-6">
                            {{ $questions->links() }}
                        </div>
                    @else
                        <p class="text-gray-600">Aún no hay preguntas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
