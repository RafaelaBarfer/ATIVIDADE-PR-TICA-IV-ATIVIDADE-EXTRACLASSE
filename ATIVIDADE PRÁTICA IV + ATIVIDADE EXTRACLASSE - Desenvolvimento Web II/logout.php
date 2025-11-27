<?php
require 'conexao.php';

// Limpa e destrói a sessão
$_SESSION = [];
session_unset();
session_destroy();

header("Location: login.php");
exit;
