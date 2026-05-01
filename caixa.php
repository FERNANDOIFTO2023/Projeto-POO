<?php

class Caixa{
    public $titular;
    public $saldo;

    public function __construct($saldoincial, $nome){
        $this ->titular = $nome;
        $this ->saldo = $saldoincial;
    }

    public function depositar($valor){
        if (is_numeric($valor) && $valor >0){
            $this -> saldo += $valor;
        }else{
            echo "Valor incorreto";
        }
    }
    public function EmitirExtrato(){
        echo "Seu saldo atual é:". $this -> saldo;       
    }

    public function sacar($valor){
        if ($valor > $this ->saldo){
            echo "Saldo incorreto";
        }else{
            $this->saldo -= $valor;
        }
    }
 }

 $minhaconta = new Caixa(1000,"Fernando");

 $minhaconta ->sacar(100);
 $minhaconta ->EmitirExtrato();
































?>