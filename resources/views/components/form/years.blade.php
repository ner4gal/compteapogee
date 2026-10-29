{{-- Academic years "YYYY-YYYY+1" from $from to $to (each form keeps its own range). --}}
@props([
    'name',
    'from',
    'to',
    'label' => 'Année universitaire concernée',
    'value' => null,
    'help' => "L'année antérieure sur laquelle porte la demande, pas l'année en cours.",
    'col' => 'col-md-6',
])

@php
    $years = [];
    for ($year = $from; $year <= $to; $year++) {
        $years[] = $year . '-' . ($year + 1);
    }
@endphp

<x-form.select :name="$name" :label="$label" :options="$years" :value="$value" :help="$help" :col="$col" placeholder="Choisir l'année…" />
