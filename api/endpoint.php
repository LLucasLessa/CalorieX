<?php

include_once __DIR__ . '/../Database/database.php';

class Endpoint
{
    public static function getexercicios(){
        $conexao = new Database();
        $exercicios = $conexao->get('exercicios');
        $conexao->desconectarBanco();
        return $exercicios;
    }
    public static function calcularCaloriasGastas($data){
        return true;
    }
}
?>