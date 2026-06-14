<?php

namespace Engfabiodesalvi\PhpVariaveis\Models;

class Produto
{
    public function __construct(
        public string $Nome,
        public int $estoque,
        public float $preco,
        public bool $ativo
    ) {

    }
}