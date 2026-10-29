{{-- <select> with a placeholder instead of a silently pre-selected first value.
     options: a list (value = label) or [value => label]. --}}
@props([
    'name',
    'label',
    'options' => [],
    'id' => null,
    'value' => null,
    'placeholder' => 'Choisir…',
    'help' => null,
    'required' => true,
    'col' => 'col-md-6',
    'searchable' => false,
    'remember' => null,
    'multiple' => false,
])

@php
    $id = $id ?? str_replace(['[', ']'], '', $name);
    $helpId = $help ? $id . '-help' : null;
    $options = array_is_list($options) ? array_combine($options, $options) : $options;
    // A saved value outside the list (older year, renamed option…) must stay selectable.
    if (! $multiple && ! blank($value) && ! array_key_exists((string) $value, $options)) {
        $options[(string) $value] = $value;
    }
    $selected = collect($multiple ? (array) $value : [$value])->map(fn ($v) => (string) $v)->all();
@endphp

<div class="{{ $col }}" data-field>
    <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
    <select name="{{ $name }}" id="{{ $id }}" {{ $attributes->merge(['class' => 'form-select']) }}
        @required($required)
        @if ($multiple) multiple @endif
        @if ($searchable) data-searchable data-placeholder="{{ $placeholder }}" @endif
        @if ($remember) data-remember="{{ $remember }}" @endif
        @if ($helpId) aria-describedby="{{ $helpId }}" @endif>
        @if ($searchable && ! $multiple)
            <option value=""></option>
        @elseif (! $multiple)
            <option value="" disabled @selected(blank($value))>{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(in_array((string) $optionValue, $selected, true))>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($help)
        <div class="form-text" id="{{ $helpId }}">{{ $help }}</div>
    @endif
</div>
