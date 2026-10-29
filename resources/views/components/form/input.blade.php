{{-- Text-like input with label, optional help text and inline error area (filled by pdf-preview.js). --}}
@props([
    'name',
    'label',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'help' => null,
    'placeholder' => null,
    'required' => true,
    'col' => 'col-md-6',
    'inputmode' => null,
    'autocomplete' => 'off',
    'defaultToday' => false,
])

@php
    $id = $id ?? $name;
    $helpId = $help ? $id . '-help' : null;
@endphp

<div class="{{ $col }}" data-field>
    <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
        {{ $attributes->merge(['class' => 'form-control']) }}
        @required($required)
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($inputmode) inputmode="{{ $inputmode }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($helpId) aria-describedby="{{ $helpId }}" @endif
        @if ($defaultToday) data-default-today @endif>
    @if ($help)
        <div class="form-text" id="{{ $helpId }}">{{ $help }}</div>
    @endif
</div>
