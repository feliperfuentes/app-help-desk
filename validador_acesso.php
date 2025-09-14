<?php
session_start();

if (!isset($_SESSION['login']) || empty($_SESSION['login']) || !$_SESSION['login']) {
  header("Location: " . "./index.php?acesso=negado");
  exit;
}
