<?php
// Rodar no terminal para que não apareca diretamente a senha php geraSenha.php
echo password_hash('123', PASSWORD_BCRYPT);

