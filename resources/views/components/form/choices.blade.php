{{-- Radio or checkbox group shown as large clickable cards (real inputs: keyboard and screen readers work).
     options: [['value' => ..., 'title' => ..., 'help' => ..., 'id' => ...], ...]
     A required checkbox group (e.g. semesters[]) is checked by pdf-preview.js via data-required-group. --}}
@props([
    'name',
    'legend',
    'options' => [],
    'type' => 'radio',
    'value' => null,
    'required' => true,
    'compact' => false,
    'help' => null,
    'col' => 'col-12',
])

@php
    $base = str_replace(['[', ']'], '', $name);
    $checkedValues = collect((array) $value)->map(fn ($v) => (string) $v)->all();
    $helpId = $help ? $base . '-help' : null;
@endphp

<div class="{{ $col }}">
    <fieldset class="uit-fieldset" data-field
        @if ($type === 'checkbox' && $required) data-required-group="{{ $name }}" @endif
        @if ($helpId) aria-describedby="{{ $helpId }}" @endif>
        <x-form.label tag="legend" :required="$required">{{ $legend }}</x-form.label>
        <div class="uit-options {{ $compact ? 'uit-options-compact' : '' }}">
            @foreach ($options as $i => $option)
                @php $optionId = $option['id'] ?? $base . '-' . ($i + 1); @endphp
                <div class="uit-option">
                    <input type="{{ $type }}" name="{{ $name }}" id="{{ $optionId }}" value="{{ $option['value'] }}"
                        @checked(in_array((string) $option['value'], $checkedValues, true))
                        @if ($type === 'radio' && $required && $i === 0) required @endif>
                    <label for="{{ $optionId }}">
                        <span class="uit-option-radio {{ $type === 'checkbox' ? 'is-checkbox' : '' }}" aria-hidden="true"></span>
                        <span>
                            <span class="uit-option-title">{{ $option['title'] }}</span>
                            @if (! empty($option['help']))
                                <span class="uit-option-help">{{ $option['help'] }}</span>
                            @endif
                        </span>
                    </label>
                </div>
            @endforeach
        </div>
        @if ($help)
            <div class="form-text" id="{{ $helpId }}">{{ $help }}</div>
        @endif
    </fieldset>
</div>
