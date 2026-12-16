@props(['disabled' => false, 'invalid' => false])

<input {{ $disabled ? 'disabled' : '' }} @if ($invalid) aria-invalid="true" @endif {{ $attributes->merge(['class' => $invalid
    ? 'border-red-500 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm'
    : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}>
