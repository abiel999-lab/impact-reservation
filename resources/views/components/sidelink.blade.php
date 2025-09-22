@props(['active' => false, 'href' => '#'])
@php
  $cls = $active
    ? 'block w-full px-3 py-2 rounded-lg bg-white text-slate-900 border border-slate-200 font-medium'
    : 'block w-full px-3 py-2 rounded-lg text-slate-700 hover:bg-white hover:border hover:border-slate-200';
@endphp
<a {{ $attributes->merge(['class' => $cls, 'href' => $href]) }}>
  {{ $slot }}
</a>
