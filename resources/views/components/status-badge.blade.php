@props(['type' => 'pending'])
@php
$map = [
  'pending' => 'bg-slate-100 text-slate-700',
  'in_progress' => 'bg-blue-100 text-blue-700',
  'done' => 'bg-green-100 text-green-700',
  'canceled' => 'bg-rose-100 text-rose-700',
  'paid' => 'bg-green-100 text-green-700',
  'unpaid' => 'bg-amber-100 text-amber-700',
];
@endphp
<span class="px-2 py-1 text-xs rounded-md {{ $map[$type] ?? 'bg-slate-100 text-slate-700' }}">
  {{ str_replace('_',' ',ucfirst($type)) }}
</span>
