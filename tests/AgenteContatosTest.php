<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Contato.php';

class ContatoTest extends TestCase
{
    public function testExibirDados()
    {
        $contato = new Contato("Ana", "1111-1111", "ana@email.com", "Amigo");
        $dados = $contato->exibirDados();

        $this->assertStringContainsString("Nome: Ana", $dados);
        $this->assertStringContainsString("Telefone: 1111-1111", $dados);
        $this->assertStringContainsString("Email: ana@email.com", $dados);
        $this->assertStringContainsString("Tipo: Amigo", $dados);
    }

    public function testMensagemTipoContato()
    {
        $contato = new Contato("Bruno", "2222-2222", "bruno@email.com", "Profissional");

        $mensagem = match ($contato->getTipo()) {
            'Amigo' => "Amizade é tudo!",
            'Colega' => "Um bom colega de trabalho.",
            'Profissional' => "Contato profissional importante.",
            default => "Tipo de contato indefinido."
        };

        $this->assertEquals("Contato profissional importante.", $mensagem);
    }
}
