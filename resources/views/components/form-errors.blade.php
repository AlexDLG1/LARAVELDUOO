{{-- resources/views/components/form-errors.blade.php --}}
@if ($errors->any())
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
        <div class="font-semibold mb-2">Corrige lo siguiente:</div>
        <ul class="list-disc ms-5">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
