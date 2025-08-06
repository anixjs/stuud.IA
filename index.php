<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stuud.IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" href="img/coruja.png">
    <link id="tema1" rel="stylesheet" href="t1.css">
    <link id="tema2" rel="stylesheet" href="t2.css" disabled>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap');
      </style>
</head>

<body style="background-image: url(img/fundo1.png);background-attachment: fixed;height:100%;background-size: cover;">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
 function aumentarTexto() {
            var elementosDeTexto = document.querySelectorAll('h1, p, .footer, .title, .lead, a, .bt, .btn2, h5');

            elementosDeTexto.forEach(function(elemento) {
                var estiloAtual = window.getComputedStyle(elemento, null).getPropertyValue('font-size');
                var tamanhoAtual = parseFloat(estiloAtual);
                
                elemento.style.fontSize = (tamanhoAtual + 2) + 'px'; 
            });
        }

        function diminuirTexto() {
            var elementosDeTexto = document.querySelectorAll('h1, p, .footer, .title, .lead, a, .bt, .btn2, h5');

            elementosDeTexto.forEach(function(elemento) {
                var estiloAtual = window.getComputedStyle(elemento, null).getPropertyValue('font-size');
                var tamanhoAtual = parseFloat(estiloAtual);
                
                elemento.style.fontSize = (tamanhoAtual - 2) + 'px'; 
            });
        }

        function alternarCSS() {
            var tema1 = document.getElementById('tema1');
            var tema2 = document.getElementById('tema2');

            if (tema1.disabled) {
                tema1.disabled = false;
                tema2.disabled = true;
            } else {
                tema1.disabled = true;
                tema2.disabled = false;
            }
        }
    </script>
    <div style="position: fixed; bottom: 0; right:0; margin: 1%;">
    <p class="d-inline-flex gap-1">

  <button class="btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample"> <img style="height:40px" src="img/acessibilidade.png">
  </button>
</p>
<div class="collapse" id="collapseExample">
  <div class="card card-body">
  <ul class="list-group" style="text-align:center">
  <li class="list-group-item"><button style="border:none; font-size:25px; font-weight:bolder; background-color:transparent" onclick="aumentarTexto()">+</button>
  </li>
  <li class="list-group-item"><button style="border:none; font-size:28px; font-weight:bolder;background-color:transparent" onclick="diminuirTexto()">-</button></li>
  <li class="list-group-item"><button style="border:none; font-size:25px; font-weight:bolder;background-color:transparent" onclick="alternarCSS()"><img style="height:30px" src="img/contraste.png"></button></li>

</ul>
</div>
</div>   
</div>
<?php
         if (isset($_SESSION["logado"]) && ($_SESSION["logado"] == "s")) {
            header("location: inicial.php");
          } else {
        
            if (isset($_POST["usuario"])) { 
              $conexao = mysqli_connect("localhost", "root", "", "stuudia") or die("erro no banco de dados");
              $sql = "SELECT * FROM `usuario` WHERE `usuario` = '" . $_POST["usuario"] .  "' AND `status` = 'ativo' AND `senha`= '" . $_POST["senha"] .  "'";
        
              $resultado = mysqli_query($conexao, $sql);
              
              if ($linha = mysqli_fetch_array($resultado)) {
                  $_SESSION["logado"] = "s";
                  $_SESSION["ID"] = $linha["ID"];
                  $_SESSION["nome"] = $linha["nome"];
                  $_SESSION["usuario"] = $linha["usuario"];
                  $_SESSION["uf"] = $linha["uf"];
                  $_SESSION["email"] = $linha["email"];
                  $_SESSION["idade"] = $linha["idade"];
                  $_SESSION["senha"] = $linha["senha"];
                  $_SESSION["status"] = "ativo";
                  $_SESSION["progresso"]=$linha["progresso"];
                  header("location: inicial.php");
        } else {
          echo "<p style='text-align:center; background-color:#FF9D07; border-radius:25px; font-size:25px; color:white;'>Usuario e/ou senha invalidos</p>";
        }
      }
    }
        ?>
    <header style="margin-bottom: 13%;" class="p-3">
        <div class="container">
          <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
            <ul  class="nav col-8 col-lg-auto me-lg-auto mb-3 justify-content-center ">
              <li>
  <li class="nav-item">
    <a style="color: #FF9D07; font-weight: bold; font-family:'League Spartan', sans-serif; font-size:26px ;" class="nav-link" href="sobre.html">Sobre nós</a>
  </li>           
 </ul>
            <div class="text-end">
              <button style="background-color:#FF9D07; font-family:'League Spartan', sans-serif;border: #FF9D07;" type="button" class="btn btn-light me-2 bt btn2" data-bs-toggle="modal" data-bs-target="#exampleModal2">Login</button>
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog  modal-lg">
            <div class="modal-content">
              <div class="modal-header texto1">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body texto1" style="text-align: center;">
                <img style="height:150px" src="img/coruja.png" class="rounded img-fluid">
                  <div class=" mb-4 rounded-3">
                      <form action="index.php" method="POST">
                          <input style="width: 50%; margin-left: 25%; border:2px solid #AC9DCE; border-radius: 25px;" type="text" class="form-control" placeholder="Usuário" aria-label="Usuário" name="usuario" id="usuario">
                          <input style="margin-top: 5%; margin-left: 25%; width: 50%; border:2px solid #AC9DCE; border-radius: 25px;" type="password" class="form-control" placeholder="Senha" aria-label="Senha" name="senha" id="senha">
                        <br>
                        <input type="submit" style="background-color:#433255; color:white; font-weight: bolder; font-family:'League Spartan', sans-serif;" class="w-25 btn btn-lg but" value="ENTRAR"></input>
                      </form>
                      <div class="modal-footer">
                        <a class="nav-link" style="color: #FF9D07;" href="cadastro.php">Criar conta</a>
                      </div>
                    </div>
                  </div>
            </div>
          </div>
        </div>


      </header>



      <div class="container text-center">
        <div class="row justify-content-start">
          <div class="col-6">
            <p style="color: #FF9D07; font-size: 75px; font-weight: bolder; font-family:'League Spartan', sans-serif;" class="h1">O SEU ESTUDO COM IA</p>
          </div>
          <div class="col-6">
          <img src="img/stuudbranco.png" class="img-fluid" alt="...">
            <a style=" background-color: #FF9D07; border-radius:40px;height:24%; font-family:'League Spartan', sans-serif; font-size:26px;" class="btn btn2" href="cadastro.php" role="button">Cadastre-se</a>
          </div>
          </div>
          </div>
  


 <section style="background-color: white; height: 800px; width: 100%; margin-top: 20%;"> 
    <div class="b-example-divider"></div>
    <div class="px-2 pt-2 my-5 text-center ">
      <div class="album py-5 ">
        <div class="container">
    
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            <div class="col">
              <div style=" border: none;" class="card shadow-sm texto">
                <div class="card-body">
                  <p style="font-family:'League Spartan', sans-serif; color: white; font-size: 25px;" class="card-text ">A Inteligência Artificial (IA) tem se tornado algo constante na vida cotidiana do estudante, e pode ser utilizada a favor deste já que se usada de maneira correta é capaz de transformar a educação através de uma aprendizagem mais direta e uma interação mais dinâmica. </p>
                  <div class="d-flex justify-content-between align-items-center">
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div style=" border: none;" class="card shadow-sm texto">  
                <div class="card-body">
                  <p style="font-family:'League Spartan', sans-serif; color: white;  font-size: 25px;" class="card-text">Este curso tem como base a Inteligência Artificial (IA) do ChatGPT, Observando estes pontos, este curso foi criado para explorar esta ferramenta e te dar dicas de como direcioná-la visando melhorar seus estudos e abrir os horizontes do aprendizado.</p>
                  <div class="d-flex justify-content-between align-items-center">
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div style=" border: none;" class="card shadow-sm texto">
                <div class="card-body">
                  <p style="font-family:'League Spartan', sans-serif; color: white; font-size: 25px;" class="card-text">Este curso focará em explicar e dar exemplos de como utilizar a IA para corrigir questões, gerar explicações, gerar questões e entre outras funções que podem ser aproveitadas. Abrange técnicas de estudo nas áreas de exatas, humanas e biológicas, além de curiosidades e dicas.</p>
                  <div class="d-flex justify-content-between align-items-center">
                  </div>
                </div>
              </div>
            </div>
            </div>
            </div>
            <img src="img/corujalado.png" class="img-fluid" style="float:left;" alt="...">


</section> 

  
<section style="background-color: #44305A; text-align:center;padding-left:20%">

    <footer class="d-flex flex-wrap justify-content-between align-items-center py-5 ">
      <div class="col">
    <p style="color:#FF9D07 ; font-weight: bold;" class="col-md-4 mb-0" >O seu curso com IA</p>
</div>
<div class="col">
    <a href="index.php" class="col-md-4 d-flex align-items-center justify-content-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
      <img style="height: 25px;" src="img/stuudbranco.png"></img>
    </a>
</div>
<div class="col">
    <p  style="color: white; " class="col-md-4 mb-0 ">*Este curso não emite certificado</p>
</div>


  </footer>

</section>
</body>
</html>
