{{-- resources/views/components/flash.blade.php --}}
@props(['type' => session('error') ? 'error' : 'success'])

@php
    $message = session('status') ?? session('success') ?? session('error');
@endphp

@if ($message)
    <div class="mb-4 rounded-lg border px-4 py-3
        {{ $type === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' }}">
        {{ $message }}
    </div>
@endif
