@props(['type' => 'info'])

@php
    $typeClasses = [
        'info' => 'bg-blue-50 border-blue-200 text-blue-800',
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
        'error' => 'bg-red-50 border-red-200 text-red-800'
    ];
    
    $iconClasses = [
        'info' => 'fas fa-info-circle',
        'success' => 'fas fa-check-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'error' => 'fas fa-exclamation-circle'
    ];
    
    $classes = $typeClasses[$type] ?? $typeClasses['info'];
    $icon = $iconClasses[$type] ?? $iconClasses['info'];
@endphp

@if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
    <div class="mb-6">
        @if (session()->has('success'))
            <div class="flex items-center p-4 border rounded-lg bg-green-50 border-green-200 text-green-800">
                <i class="fas fa-check-circle mr-3"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        
        @if (session()->has('error'))
            <div class="flex items-center p-4 border rounded-lg bg-red-50 border-red-200 text-red-800">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        
        @if (session()->has('warning'))
            <div class="flex items-center p-4 border rounded-lg bg-yellow-50 border-yellow-200 text-yellow-800">
                <i class="fas fa-exclamation-triangle mr-3"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        
        @if (session()->has('info'))
            <div class="flex items-center p-4 border rounded-lg bg-blue-50 border-blue-200 text-blue-800">
                <i class="fas fa-info-circle mr-3"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif
    </div>
@endif

@if (isset($message))
    <div class="flex items-center p-4 border rounded-lg {{ $classes }}">
        <i class="{{ $icon }} mr-3"></i>
        <span>{{ $message }}</span>
    </div>
@endif
