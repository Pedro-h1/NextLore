<?php
/*
 * ARQUIVO: gerarSenha.php
 * FUNÇÃO: Gerar um hash bcrypt para uma senha de teste.
 * Uso: executar no terminal com `php gerarSenha.php`.
 * Observação: o resultado é um hash, não a senha em texto puro.
 */
echo password_hash('123', PASSWORD_BCRYPT);
