@props(['name' => 'dateDM', 'label' => 'Date de la demande', 'value' => null, 'col' => 'col-md-4'])

<x-form.input type="date" :name="$name" :label="$label" :value="$value" :col="$col" default-today help="Date du jour par défaut." :autocomplete="null" />
