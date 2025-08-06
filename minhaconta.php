<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha conta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" href="img/coruja.png">
    <link id="tema1" rel="stylesheet" href="t1.css">
    <link id="tema2" rel="stylesheet" href="t2.css" disabled>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap');
      </style>
</head>

<body style="background-image: url(img/fundo4.png);background-attachment: fixed;height:100%;background-size: cover;">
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


</ul>
</div>
</div>   
</div>

<header  class="p-3">
  <a href="index.php"><img style="height:60px" src="img/stuudroxo.png"></a>
  <div class="text-end">
  <?php
if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {
        ?>
          <form action="sair.php">
            <button type="submit" class="btn bt">Sair</button>
          </form>
        <?php }
        ?>
  </div>
      </header>
      <?php
      if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {
      echo "<p style='color: #FF9D07; text-align:center; font-size: 60px; font-weight: bolder; font-family:'League Spartan', sans-serif;' class='h1'>Olá, ". $_SESSION["usuario"] ."! Sua conta:</p><br>";
      }
      ?>
      <div class="album py-5">
    <div class="container" style="width: 65%;">

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3  g-4">
        <div class="col">
          <div class="card shadow-sm rounded-2" style="border-color:#44305A;">
            <img class="bd-placeholder-img card-img-top" width="100%" src="img/altera.png" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"></img>
            <div class="card-body rounded-2" style="text-align:center; background-color:#F3FAFD;">
            <a style="color: white; background-color: #AD9DCD; border-radius:25px; font-family:'League Spartan', sans-serif; font-size:25px;color: white; font-size:25px;margin-bottom:10%" class="btn" href="paltera.php" role="button">Acessar</a>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm rounded-2" style="border-color:#44305A;">
          <img class="bd-placeholder-img card-img-top" width="100%" src="img/exclui.png" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"></img>
          <div class="card-body rounded-2" style="text-align:center; background-color:#F3FAFD;">
          <a style="color: white; background-color: #AD9DCD; border-radius:25px; font-family:'League Spartan', sans-serif; font-size:25px;color: white; font-size:25px;margin-bottom:10%" class="btn" href="pexclui.php" role="button">Acessar</a>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm rounded-2" style="border-color:#44305A;">
          <img class="bd-placeholder-img card-img-top" width="100%" src="img/ver.png" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"></img>
          <div class="card-body rounded-2" style="text-align:center; background-color:#F3FAFD;">
          <a style="color: white; background-color: #AD9DCD; border-radius:25px; font-family:'League Spartan', sans-serif; font-size:25px;color: white; font-size:25px;margin-bottom:10%" class="btn" href="pvisualizar.php" role="button">Acessar</a>
            </div>
          </div>
        </div>

       
    </div>
  </div>

      </div>
  <section style="background-color: #44305A; text-align:center;padding-left:20%; margin-top:20%">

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