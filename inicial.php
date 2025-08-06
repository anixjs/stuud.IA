<?php session_start(); 

if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {

  $id=$_SESSION["ID"];

$conexao=mysqli_connect("localhost","root","","stuudia");

$sql="SELECT * FROM `usuario` WHERE `ID` = $id";

$resultado =mysqli_query($conexao,$sql);


if($linha=mysqli_fetch_array ($resultado)){
$_SESSION["modulo"]=$linha["modulo"];
$progresso= $linha["progresso"];
$_SESSION["progresso"] = $progresso;
}
mysqli_close($conexao);

}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stuud.IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" href="img/coruja.png">
    <link id="tema1" rel="stylesheet" href="tema1.css">
    <link id="tema2" rel="stylesheet" href="tema2.css" disabled>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap');
      html, body {
    height: 100%;
    margin: 0;
}

body {
    display: flex;
    flex-direction: column;
}
      </style>
</head>

<body style="background-image: url(img/fundo2.png);background-attachment: fixed;height:100%;background-size: cover;">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        function aumentarTexto() {
            var elementosDeTexto = document.querySelectorAll('h1, p, .footer, .title, .lead, a, .bt');

            elementosDeTexto.forEach(function(elemento) {
                var estiloAtual = window.getComputedStyle(elemento, null).getPropertyValue('font-size');
                var tamanhoAtual = parseFloat(estiloAtual);
                
                elemento.style.fontSize = (tamanhoAtual + 2) + 'px'; 
            });
        }

        function diminuirTexto() {
            var elementosDeTexto = document.querySelectorAll('h1, p, .footer, .title, .lead, a, .bt');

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

    <header style="margin-bottom: 5%;" class="p-3">
        <div class="container">
          <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
            <ul  class="nav col-8 col-lg-auto me-lg-auto mb-3 justify-content-center ">
              <li>
  <li class="nav-item">
  <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#staticBackdrop" aria-controls="staticBackdrop">
  <img style="height:30px;" src="img/menu.png">
</button>

<div class="offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="staticBackdrop" aria-labelledby="staticBackdropLabel">
  <div class="offcanvas-header">
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div style="text-align:center">
      <p style="color: #FF9D07; font-size: 30px; font-weight: bolder; font-family:'League Spartan', sans-serif; "> O que irá estudar hoje?</p>
      <a class="btn btn-primary texto" style=" font-family:'League Spartan', sans-serif;border:none; border-radius:5px;color: white; width:70%; font-size:20px" href="modulos/mod1.php" role="button" >Módulo 1 - Introdução</a><br><br>
      <a class=<?php if ($_SESSION["modulo"]>=2) {echo "\"btn btn-primary texto\"";} else {echo "\"btn btn-secondary texto\""; } ?> style=" font-family:'League Spartan', sans-serif;border:none; border-radius:5px;color: white; width:70%; font-size:20px" href=<?php if ($_SESSION["modulo"]>=2) {echo "\"modulos/mod2.php\"";} else {echo "\"\""; } ?> role="button">Módulo 2 - Funções gerais</a><br><br>
      <a class=<?php if ($_SESSION["modulo"]>=3) {echo "\"btn btn-primary texto\"";} else {echo "\"btn btn-secondary texto\""; } ?> style=" font-family:'League Spartan', sans-serif;border:none; border-radius:5px;color: white; width:70%; font-size:20px" href=<?php if ($_SESSION["modulo"]>=3) {echo "\"modulos/mod3.php\"";} else {echo "\"\""; } ?> role="button">Módulo 3 - Humanas</a><br><br>
      <a class=<?php if ($_SESSION["modulo"]>=4) {echo "\"btn btn-primary texto\"";} else {echo "\"btn btn-secondary texto\""; } ?> style=" font-family:'League Spartan', sans-serif;border:none; border-radius:5px;color: white; width:70%; font-size:20px" href=<?php if ($_SESSION["modulo"]>=4) {echo "\"modulos/mod4.php\"";} else {echo "\"\""; } ?> role="button">Módulo 4 - Exatas</a><br><br>
      <a class=<?php if ($_SESSION["modulo"]>=5) {echo "\"btn btn-primary texto\"";} else {echo "\"btn btn-secondary texto\""; } ?> style=" font-family:'League Spartan', sans-serif;border:none; border-radius:5px;color: white; width:70%; font-size:20px" href=<?php if ($_SESSION["modulo"]>=5) {echo "\"modulos/mod5.php\"";} else {echo "\"\""; } ?> role="button">Módulo 5 - Biológicas</a><br><br>
      <a class=<?php if ($_SESSION["modulo"]>=6) {echo "\"btn btn-primary texto\"";} else {echo "\"btn btn-secondary texto\""; } ?> style=" font-family:'League Spartan', sans-serif;border:none; border-radius:5px;color: white; width:70%; font-size:20px" href=<?php if ($_SESSION["modulo"]>=6) {echo "\"modulos/mod6.php\"";} else {echo "\"\""; } ?> role="button">Módulo 6 - Curiosidades</a><br><br>

    </div>
  </div>
</div>
  </li>  
  <li class="nav-item">
  <a href="inicial.php"><img style="height:50px" src="img/stuudbranco.png"></a>
  </li>
</li>
</ul>
<div class="text-end">
<a style="color:white; font-weight: bold; font-family:'League Spartan', sans-serif; font-size:20px ; background-color:#FF9D07; border-radius:25px; width:120px; text-align:center" class="nav-link" href="minhaconta.php">Minha conta</a>
<?php
if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {
        ?>
          <form action="sair.php">
            <button style="color:white" type="submit" class="btn bt">Sair</button>
          </form>
        <?php }
        ?>
</div>
          </div>
          </header>
      
          <main  style=" flex: 1;justify-content: center;align-items: center;">

<div class="row justify-content-start">
    <div class="col-4">
      <img src="img/corujabranco.png" style="margin-left:18%" class="img-fluid" alt="...">
    </div>
    <div style="margin-left:25%; margin-top:5%" class="col-4 ">
    <?php
    //colocar para ler o banco e atualizar o progresso;



    if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {
   



      $wid= $progresso.'%';
      echo "<p style='color: #FF9D07; font-size: 75px; font-weight: bolder; font-family:'League Spartan', sans-serif;' class='h1'>Olá, ". $_SESSION["usuario"] ."</p><br>";
      echo"<p style='color:white; font-size: 25px; font-family:'League Spartan', sans-serif;' >Seu progresso </p><br>";
      echo"<div class='progress' role='progressbar' aria-label='Example with label' aria-valuenow='25' aria-valuemin='0' aria-valuemax='100' style='height: 40px; '>";
      echo"<div class='progress-bar' style='width:$wid ; height:40px; background-color:#FF9D07'>" . $_SESSION["progresso"] . "%</div>";
      echo "</div>";
      }

      if ($_SESSION["progresso"]==100){
        echo "<p style='color:white; font-size: 25px; font-family:'League Spartan', sans-serif;' >Parabéns, você concluiu o curso!</p>";
        }
      ?>
    
    </div>
    </div>

          </main>
<section style="background-color: #44305A; text-align:center;padding-left:20%; margin-top:30%">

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