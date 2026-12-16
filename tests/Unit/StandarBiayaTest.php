<?php

namespace Tests\Unit;

use App\Models\StandarBiaya;
use PHPUnit\Framework\TestCase;

class StandarBiayaTest extends TestCase
{
    public function test_it_uses_the_table_created_by_its_migration(): void
    {
        $this->assertSame('standar_biaya', (new StandarBiaya())->getTable());
    }
}
