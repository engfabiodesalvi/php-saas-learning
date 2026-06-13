<?php

require_once __DIR__.'/../vendor/autoload.php';

use Engfabiodesalvi\PhpVariaveis\Tipos\StringExemplo;

echo StringExemplo::executar();

// Iniciar o servidor na pasta public
// $ php -S localhost:8000 -t public
// ou
// $ composer start_public