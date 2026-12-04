<?php
/*
 * ARQUIVO: teste_conexao.php
 * FUNÇÃO: Verificar se o PHP consegue acessar o banco sistema_jogos.
 * Uso: abrir temporariamente no navegador durante a configuração local.
 */
include('conexao.php');
echo "Conectado com sucesso ao banco: " . $bcname;
