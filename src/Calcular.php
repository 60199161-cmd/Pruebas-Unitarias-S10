<?php
namespace APP;
class Calcular
{
    public function sumar($a, $b)
    {
        return $a + $b;
    }

    public function restar($a, $b)
    {
        return $a - $b;
    }
    public function multiplicar($a, $b)
    {
        return $a * $b;
    }
    public function dividir($a, $b)
    {
        if ($b == 0) {
            throw new \InvalidArgumentException(" division por cero.");
        }
        return $a / $b;
    }
}

  