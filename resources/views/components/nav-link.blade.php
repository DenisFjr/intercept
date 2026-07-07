@props(['active' => false])

@php
// Menentukan class berdasarkan status aktif
$classes = ($active ?? false) 
            ? 'nav-link active fw-bold' 
            : 'nav-link';
@endphp

<li class="nav-item">
    <a {{ $attributes->merge(['class' => $classes]) }} 
       aria-current="{{ $active ? 'page' : 'false' }}">
        {{ $slot }}
    </a>
</li>