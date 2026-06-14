<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

use Engfabiodesalvi\PhpVariaveis\Utils\Debugger;

class NullType
{
    public static function isNull(mixed $testVariable): string
    {   
        $testResult = "False";
        
        $space = "&nbsp;&nbsp;&nbsp;&nbsp;";
        
        $temp = $space 
            . "Tipo da variável: " 
            . Debugger::getVarDump($testVariable);

        // Check if the variable is of type null
        if ($testVariable === null) {
            $testResult = "True";
        }

        $temp = $temp ."</br>"
            . $space . "É tipo nulo?: " . $testResult;

        return $temp;
    }
}