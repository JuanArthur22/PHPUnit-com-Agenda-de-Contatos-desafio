<?php

class Contato
{
    private string $nome;
    private string $telefone;
    private string $email;
    private string $tipo;

    public function __construct(string $nome, string $telefone, string $email, string $tipo)
    {
        $this->nome = $nome;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->tipo = $tipo;
    }

    public function exibirDados(): string
    {
        return "Nome: {$this->nome}, Telefone: {$this->telefone}, Email: {$this->email}, Tipo: {$this->tipo}";
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function getNome(): string
    {
        return $this->nome;
    }
}
