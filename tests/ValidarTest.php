<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use APP\Validador;

class ValidarTest extends TestCase
{
    private $validador;

    protected function setUp(): void
    {
        $this->validador = new Validador();
    }

    public static function provedorEspar(): array
    {
        return [
            [4, true],
            [5, false],
            [0, true],
            [-2, true],
        ];
    }

    public static function provedorpositivo(): array
    {
        return [
            [10, true],
            [0, false],
            [-5, false],
        ];
    }

    #[DataProvider("provedorEspar")]
    public function testEspar($numero, $resultadoEsperado)
    {
        $resultado = $this->validador->esPar($numero);
        $this->assertEquals($resultadoEsperado, $resultado);
    }

    #[DataProvider("provedorpositivo")]
    public function testEspositivo($numero, $resultadoEsperado)
    {
        $resultado = $this->validador->esPositivo($numero);
        $this->assertEquals($resultadoEsperado, $resultado);
    }
}