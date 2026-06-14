<?php

namespace Engfabiodesalvi\PhpVariaveis\Utils;

class NovaLinha
{
    public static function newLine(string $linha): string
    {
        return "</br>". $linha;
    }
}