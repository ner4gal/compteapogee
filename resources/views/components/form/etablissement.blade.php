@props(['name' => 'etbl', 'id' => null, 'value' => null, 'col' => 'col-md-8', 'label' => 'Établissement'])

<x-form.select :name="$name" :id="$id ?? $name" :label="$label" :options="config('demandes.etablissements')" :value="$value" :col="$col"
    searchable remember="etablissement" placeholder="Rechercher un établissement…"
    help="Votre dernier choix est mémorisé sur cet ordinateur." />
