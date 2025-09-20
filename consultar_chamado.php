<?php

require_once './validador_acesso.php';

if (file_exists('./chamados.txt')) {
  $db_chamados = fopen('./chamados.txt', 'r');

  while (!feof($db_chamados)) {
    $linha = fgets($db_chamados);
    if ($_SESSION['usuario']['permissao'] === 'admin') {
      if ($linha != '') {
        $chamados[] = explode('|||', $linha);
      }
    } else if ($linha != '') {
      $chamado_temp = explode('|||', $linha);
      if ($_SESSION['usuario']['id'] == $chamado_temp[3]) {
        $chamados[] = $chamado_temp;
      }
    }
  }
  $chamado_temp = '';
  fclose($db_chamados);
}

?>

<html>

<head>
  <meta charset="utf-8" />
  <title>App Help Desk</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  <style>
  .card-consultar-chamado {
    padding: 30px 0 0 0;
    width: 100%;
    margin: 0 auto;
  }

  .btn-sair {
    color: white;
  }

  .btn-sair:hover {
    color: #e7e7e7;
  }
  </style>
</head>

<body>

  <nav class="navbar navbar-dark bg-dark">
    <a class="navbar-brand" href="#">
      <img src="logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
      App Help Desk
    </a>
    <a class="btn-sair" href="./logout.php">Sair</a>
  </nav>

  <div class="container">
    <div class="row">

      <div class="card-consultar-chamado">
        <div class="card">
          <div class="card-header">
            Consulta de chamado
          </div>

          <div class="card-body">

            <?php if (isset($chamados)) { ?>
            <?php foreach ($chamados as $chamado) { ?>
            <div class='card mb-3 bg-light'>
              <div class='card-body'>
                <h5 class='card-title'><?= $chamado[0] ?></h5>
                <h6 class='card-subtitle mb-2 text-muted'><?= $chamado[1] ?></h6>
                <p class='card-text'><?= $chamado[2] ?></p>
              </div>
            </div>
            <?php } ?>
            <?php } ?>

            <div class="row mt-5">
              <div class="col-6">
                <a href="./home.php" class="btn btn-lg btn-warning btn-block" type="submit">Voltar</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>