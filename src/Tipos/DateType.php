<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

use Carbon\Carbon;
use DateTimeImmutable;
use DateTimeZone;

class DateType
{
    public static function exemploDate(): string
    {
        // Set this at the beginning of your entry point file
        date_default_timezone_set('America/Sao_Paulo');       

        //$dataHoje = date('d-m-Y H:i:s');
        $dataHoje = date('d/m/Y H:i:s');
        $dataHoje = str_replace('/', '-', $dataHoje);

        $dateNextWeek = date(
            'e d/m/Y H:i:s', 
            strtotime('+1 week', strtotime($dataHoje))
        );

        //$dataHoje = str_replace('-', '/', $dataHoje);
        $dataHoje = date(
            'e d/m/Y H:i:s', 
            strtotime('', strtotime($dataHoje))
        );

        $temp = "
            Now: {$dataHoje}</br>
            Next week: {$dateNextWeek}
        ";
        return $temp;
    }

    public static function exemploSimples(): string
    {
        $dataPedido = new DateTimeImmutable();

        $mensagemRetorno = $dataPedido->format('e d/m/Y H:i:s');

        return $mensagemRetorno;
    }

    public static function exemploMedio(): string
    {
        $dataPedido = new DateTimeImmutable(
            'now',
            new DateTimeZone('America/Sao_Paulo')
        );

        $mensagemRetorno = $dataPedido->format('e d/m/Y H:i:s');

        return $mensagemRetorno;
    }    

    public static function exemploComplexo(): string
    {
        $dataInicio = new DateTimeImmutable();
        $dataFim = $dataInicio->modify('+30 days');

        $mensagemRetorno = $dataFim->format('e d/m/Y H:i:s');

        return $mensagemRetorno;
    }    

    public static function exemploCarbon(): string
    {
        // A biblioteca Carbon é amplamente utilizada em projetos Laravel e PHP corporativos.
        $data = Carbon::now('America/New_York');

        // 'e' exibe o fuso horário (ex: America/New_York)
        // 'd/m/Y H:i:s' exibe a data e hora padrão
        $mensagemRetorno = $data->format('e d/m/Y H:i:s');

        return $mensagemRetorno;
    }
}