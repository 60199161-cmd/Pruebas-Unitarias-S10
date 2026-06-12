<?php

require __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use APP\Calcular;

class CalculadoraTest extends TestCase
{
    private Calcular $calculadora;

    protected function setUp(): void
    {
        $this->calculadora = new Calcular();
    }

    public static function proveedorsuma(): array
    {
        return [
            [5, 3, 8],
            [0, 0, 0],
            [-5, 3, -2],
            [100, 200, 300],
        ];
    }

    public static function provedorresta(): array
    {
        return [
            [10, 4, 6],
            [5, 10, -5],
            [0, 5, -5],
            [100, 50, 50],
        ];
    }

    public static function provedormultiplicacion(): array
    {
        return [
            [2, 3, 6],
            [5, 5, 25],
        ];
    }

    public static function provedordivision(): array
    {
        return [
            [10, 2, 5],
            [9, 3, 3],
        ];
    }

    #[DataProvider("proveedorsuma")]
    public function testSumar($a, $b, $esperado)
    {
        $this->assertEquals($esperado, $this->calculadora->sumar($a, $b));
    }

    #[DataProvider("provedorresta")]
    public function testRestar($a, $b, $esperado)
    {
        $this->assertEquals($esperado, $this->calculadora->restar($a, $b));
    }

    #[DataProvider("provedormultiplicacion")]
    public function testMultiplicar($a, $b, $esperado)
    {
        $this->assertEquals($esperado, $this->calculadora->multiplicar($a, $b));
    }

    #[DataProvider("provedordivision")]
    public function testDividir($a, $b, $esperado)
    {
        $this->assertEquals($esperado, $this->calculadora->dividir($a, $b));
    }
}