<?php

session_start();

if (!isset($_POST) || empty($_POST['titulo']) || empty($_POST['categoria']) || empty($_POST['descricao'])) {
  echo 'Faltando ítens';
} else {
  $_POST[] = $_SESSION['usuario']['id'];
  $_POST[] = $_SESSION['usuario']['permissao'];
  $chamado = implode('|||', $_POST);

  $db_chamados = fopen("chamados.txt", "a");
  fwrite($db_chamados, $chamado . PHP_EOL);
  fclose($db_chamados);
}

header("Location: " . "./consultar_chamado.php");
exit;