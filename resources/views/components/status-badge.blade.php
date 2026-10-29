{{-- Coloured status pill; labels and colours come from config('demandes.statuts'). --}}
@props(['status'])

@php
    $style = config('demandes.statuts')[$status] ?? ['label' => $status ?: 'Inconnu', 'tone' => 'neutral', 'icon' => 'fa-circle-question'];
@endphp

<span {{ $attributes->merge(['class' => 'uit-badge uit-badge-' . $style['tone']]) }}>
    <i class="fa {{ $style['icon'] }}" aria-hidden="true"></i> {{ $style['label'] }}
</span>
