<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

final class RemiseTest extends TestCase
{
    public function testCalcul(): void
    {
        $remise = new Remise();
        $this->assertEquals(10.0, $remise->calcul(100.0));
        $this->assertEquals(0.0, $remise->calcul(0.0));
    }
}
