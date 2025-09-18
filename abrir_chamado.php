<?php require_once './validador_acesso.php' ?>

<html>

<head>
  <meta charset="utf-8" />
  <title>App Help Desk</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  <style>
    .card-abrir-chamado {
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

    .text-campoChamado {
      width: 100%;
      padding-top: 30px;
      display: inline-block;
      text-align: center;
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

    <?php if (isset($_GET['erro']) && $_GET['erro'] == 'campoChamado') { ?>
      <span class="text-danger text-campoChamado">Preencha todos os campos para abrir um chamado.</span>
    <?php } ?>

    <div class="row">

      <div class="card-abrir-chamado">
        <div class="card">
          <div class="card-header">
            Abertura de chamado
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col">

                <form action="./cadastrar_chamado.php" method="POST">
                  <div class="form-group">
                    <label>Título</label>
                    <input type="text" class="form-control" placeholder="Título" name="titulo" id="titulo">
                  </div>

                  <div class="form-group">
                    <label>Categoria</label>
                    <select class="form-control" name="categoria" id="categoria">
                      <option>Criação Usuário</option>
                      <option>Impressora</option>
                      <option>Hardware</option>
                      <option>Software</option>
                      <option>Rede</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Descrição</label>
                    <textarea class="form-control" rows="3" name="descricao" id="descricao"></textarea>
                  </div>

                  <div class="row mt-5">
                    <div class="col-6">
                      <a href="./home.php" class="btn btn-lg btn-warning btn-block" type="submit">Voltar</a>
                    </div>

                    <div class="col-6">
                      <button class="btn btn-lg btn-info btn-block" type="submit">Abrir</button>
                    </div>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</body>

</html>