{{-- Editable list (students, modules…): numbered rows, add/remove, counter, optional duplicate
     warning and "Coller depuis Excel". Inputs are named {name}[i][{column}] by public/assets/js/forms.js.
     columns: ['apogee' => ['label' => 'N° Apogée', 'placeholder' => ..., 'inputmode' => 'numeric',
               'width' => '1fr', 'example' => ['20231456', '20231789']], ...] --}}
@props([
    'name',
    'columns',
    'one' => 'étudiant',
    'many' => 'étudiants',
    'of' => "de l'étudiant",
    'removeLabel' => "l'étudiant",
    'addLabel' => 'Ajouter un étudiant',
    'listLabel' => 'Liste des étudiants',
    'duplicate' => null,
    'duplicateLabel' => 'N° Apogée',
    'paste' => false,
    'rows' => [],
])

@php
    $widths = collect($columns)->map(fn ($c) => 'minmax(' . ($c['min'] ?? '7rem') . ', ' . ($c['width'] ?? '1fr') . ')')->implode(' ');
    $pastePlaceholder = collect([0, 1])
        ->map(fn ($n) => collect($columns)->map(fn ($c) => $c['example'][$n] ?? '…')->implode("\t"))
        ->implode("\n");
    $columnList = collect($columns)->pluck('label')->implode(', ');
@endphp

<div data-student-table data-name="{{ $name }}" data-one="{{ $one }}" data-many="{{ $many }}" data-remove-label="{{ $removeLabel }}"
    @if ($duplicate) data-duplicate="{{ $duplicate }}" data-duplicate-label="{{ $duplicateLabel }}" @endif
    @if (count($rows)) data-initial="{{ json_encode(array_values($rows)) }}" @endif>
    <div class="uit-table-toolbar">
        <span class="uit-counter" aria-live="polite"><i class="fa fa-list-ol" aria-hidden="true"></i> <span data-row-count>1 {{ $one }}</span></span>
        <span class="flex-grow-1"></span>
        @if ($paste)
            <button type="button" class="btn btn-light-outline" data-paste-toggle aria-expanded="false" aria-controls="{{ $name }}-paste-panel">
                <i class="fa fa-paste me-1" aria-hidden="true"></i> Coller depuis Excel
            </button>
        @endif
    </div>

    @if ($paste)
        <div class="uit-paste d-none" id="{{ $name }}-paste-panel" data-paste-panel>
            <label class="form-label" for="{{ $name }}-paste">Collez les lignes copiées depuis Excel</label>
            <textarea id="{{ $name }}-paste" class="form-control" rows="5" data-paste-input aria-describedby="{{ $name }}-paste-help"
                placeholder="{{ $pastePlaceholder }}"></textarea>
            <div class="form-text" id="{{ $name }}-paste-help">
                Une ligne par {{ $one }}, colonnes dans cet ordre : {{ $columnList }}
                (séparées par une tabulation ou un point-virgule). Les lignes sont ajoutées à la liste.
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-primary" data-paste-import><i class="fa fa-plus me-1" aria-hidden="true"></i> Ajouter à la liste</button>
                <button type="button" class="btn btn-light-outline" data-paste-cancel>Annuler</button>
            </div>
        </div>
    @endif

    <div class="uit-rows" style="--uit-row-cols: {{ $widths }}">
        <div class="uit-rows-head" aria-hidden="true">
            <span>#</span>
            @foreach ($columns as $column)
                <span>{{ $column['label'] }}</span>
            @endforeach
            <span></span>
        </div>
        <ol class="list-unstyled m-0" data-rows aria-label="{{ $listLabel }}"></ol>
    </div>
    <div class="uit-list-error d-none" data-error-for="{{ $name }}" role="alert"></div>

    @if ($duplicate)
        <div class="uit-alert-warning d-none" data-duplicate-warning role="status">
            <i class="fa fa-triangle-exclamation mt-1" aria-hidden="true"></i>
            <span data-duplicate-text></span>
        </div>
    @endif

    <button type="button" class="btn btn-outline-primary mt-3" data-add-row>
        <i class="fa fa-plus me-1" aria-hidden="true"></i> {{ $addLabel }}
    </button>

    <template data-row-template>
        <li class="uit-row" data-row>
            <span class="uit-row-num" data-row-num aria-hidden="true">1</span>
            @foreach ($columns as $key => $column)
                <div class="uit-row-field" data-field>
                    <label class="uit-row-field-label" data-for-col="{{ $key }}">{{ $column['label'] }} <span class="visually-hidden">{{ $of }} <span data-row-label-num>1</span></span></label>
                    <input type="text" class="form-control" data-col="{{ $key }}" required autocomplete="off"
                        @if (! empty($column['inputmode'])) inputmode="{{ $column['inputmode'] }}" @endif
                        @if (! empty($column['placeholder'])) placeholder="{{ $column['placeholder'] }}" @endif>
                </div>
            @endforeach
            <button type="button" class="btn btn-light-outline uit-row-remove" data-remove-row>
                <i class="fa fa-trash-can" aria-hidden="true"></i>
            </button>
        </li>
    </template>
</div>
