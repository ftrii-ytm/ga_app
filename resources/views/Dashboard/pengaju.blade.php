@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pengaju') }}
        </h2>
    </x-slot>

    <div class="py-12 text-center">
        <div class="max-w-3xl mx-auto bg-white p-6 shadow rounded">
            <p class="text-gray-700">Halo, {{ $user->name }}!</p>
            <p>Ini halaman khusus untuk role <strong>Pengaju</strong>.</p>
        </div>
    </div>
</x-app-layout>
