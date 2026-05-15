<?php

namespace Tests\Unit;

use App\Domain\AnimalEntity;
use App\Repositories\InMemoryAnimalRepository;
use PHPUnit\Framework\TestCase;

/**
 * Tests del patron Repository usando la implementacion en memoria.
 * Demuestra que la logica se puede probar sin base de datos.
 */
class InMemoryAnimalRepositoryTest extends TestCase
{
    public function test_save_y_find_by_arete(): void
    {
        $repo = new InMemoryAnimalRepository();
        $repo->save(new AnimalEntity(1, 'CR-001', 'Lupita', 1, 10));

        $encontrado = $repo->findByArete('CR-001');

        $this->assertNotNull($encontrado);
        $this->assertSame('Lupita', $encontrado->nombre());
    }

    public function test_find_all_by_rancho(): void
    {
        $repo = new InMemoryAnimalRepository();
        $repo->save(new AnimalEntity(1, 'CR-001', 'Lupita', 1, 10));
        $repo->save(new AnimalEntity(2, 'CR-002', 'Toro',   1, 10));
        $repo->save(new AnimalEntity(3, 'CR-003', 'Otro',   1, 99));

        $delRancho10 = $repo->findAllByRancho(10);

        $this->assertCount(2, $delRancho10);
    }

    public function test_delete(): void
    {
        $repo = new InMemoryAnimalRepository();
        $repo->save(new AnimalEntity(1, 'CR-001', 'Lupita', 1, 10));
        $repo->delete(1);

        $this->assertNull($repo->findByArete('CR-001'));
    }
}
