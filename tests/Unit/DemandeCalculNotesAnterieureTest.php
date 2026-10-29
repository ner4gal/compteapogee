<?php

namespace Tests\Unit;

use App\Models\DemandeCalculNotesAnterieure;
use Tests\TestCase;

class DemandeCalculNotesAnterieureTest extends TestCase
{
    private function withRawSemesters(?string $raw): DemandeCalculNotesAnterieure
    {
        $demand = new DemandeCalculNotesAnterieure();
        $demand->setRawAttributes(['semesters' => $raw]);

        return $demand;
    }

    public function test_semesters_array_from_json_array(): void
    {
        $this->assertSame(['S1', 'S2'], $this->withRawSemesters('["S1","S2"]')->semesters_array);
    }

    public function test_semesters_array_from_double_encoded_legacy_row(): void
    {
        $this->assertSame(['S1', 'S3'], $this->withRawSemesters(json_encode('["S1","S3"]'))->semesters_array);
    }

    public function test_semesters_array_from_null_or_garbage(): void
    {
        $this->assertSame([], $this->withRawSemesters(null)->semesters_array);
        $this->assertSame([], $this->withRawSemesters('"not json"')->semesters_array);
    }
}
