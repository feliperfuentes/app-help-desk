<?php

session_start();

$db_usuarios = [
  ['id' => 1, 'email' => 'adm@teste.com.br', 'senha' => 123, 'permissao' => 'admin'],
  ['id' => 2, 'email' => 'maylow@teste.com.br', 'senha' => 'queijo', 'permissao' => 'user'],
  ['id' => 3, 'email' => 'vera@teste.com.br', 'senha' => 111, 'permissao' => 'user']
];

if (empty($_POST['email']) || empty($_POST['senha'])) {
  header("Location: " . "./index.php?login=invalido");
  exit;
} else {
  foreach ($db_usuarios as $usuario) {
    if ($usuario['email'] == $_POST['email'] && $usuario['senha'] == $_POST['senha']) {
      $_SESSION['login'] = true;
      $_SESSION['usuario'] = [
        'id' => $usuario['id'],
        'email' => $usuario['email'],
        'permissao' => $usuario['permissao']
      ];
      break;
    }
  }
  if ($_SESSION['login']) {
    header("Location: " . "./home.php");
    exit();
  } else {
    session_destroy();
    header("Location: " . "./index.php?login=invalido");
    exit();
  }
}