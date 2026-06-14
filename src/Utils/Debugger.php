<?php

namespace Engfabiodesalvi\PhpVariaveis\Utils;

class Debugger 
{
    // The function receives a 'mixed' generic variable type
    public static function getVarDump(mixed $variavel): string
    {
        // 1. Start the internal output buffer memory
        ob_start();

        // 2. Execute var_dump (the output is hidden and trapped in memory)
        var_dump($variavel);

        // 3. Collect the buffer contents into a string and empty the buffer
        $conteudoDump = ob_get_clean();

        // 4. Return the captured string safely
        return $conteudoDump;
    }

    // The function receives a 'mixed' generic variable type
    public static function getPrinR(mixed $variavel): string
    {
        // 1. Start the internal output buffer memory
        ob_start();

        // 2. Execute print_r (the output is hidden and trapped in memory)
        print_r($variavel);

        // 3. Collect the buffer contents into a string and empty the buffer
        $conteudoPrintR = ob_get_clean();

        // 4. Return the captured string safely
        return $conteudoPrintR;
    }    
}