@props([
    'name',
    'label',
    'id' => null,
    'value' => null,
    'placeholder' => null,
    'help' => null,
    'rows' => 4,
    'required' => true,
    'counter' => true,
])

@php
    $id = $id ?? $name;
    $describedBy = collect([$help ? $id . '-help' : null, $counter ? $id . '-count' : null])->filter()->implode(' ');
@endphp

<div data-field>
    <div class="d-flex justify-content-between align-items-baseline gap-2">
        <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
        @if ($counter)
            <span class="uit-char-counter" id="{{ $id }}-count">0 caractère</span>
        @endif
    </div>
    <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}" class="form-control" @required($required)
        @if ($counter) data-char-counter="{{ $id }}-count" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif>{{ $value }}</textarea>
    @if ($help)
        <div class="form-text" id="{{ $id }}-help">{{ $help }}</div>
    @endif
</div>
