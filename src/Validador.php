<?php
namespace APP;
class Validador
{
    public function espar($numero)
    {
        return $numero % 2 == 0;
        }
        public function espositivo($numero)
        {
            return $numero > 0;
        }
        public function esnegativo($numero)
        {
            return $numero < 0;
        }
}