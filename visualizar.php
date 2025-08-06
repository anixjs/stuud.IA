
<?php session_start();
if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {

$id=$_SESSION["ID"];

$conexao=mysqli_connect("localhost","root","","stuudia");

$sql="SELECT * FROM `usuario` WHERE `ID` = $id";

$resultado =mysqli_query($conexao,$sql);


if($linha=mysqli_fetch_array ($resultado)){
$senha= $linha["senha"];
$_SESSION["senha"] = $senha;
}
mysqli_close($conexao);

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus dados</title>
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
  <header style="margin-bottom: 8%; background-color:#44305A" class="p-3">
          <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
            <ul  class="nav col-8 col-lg-auto me-lg-auto mb-3 justify-content-center ">
              <li>
  <li class="nav-item">
    <a href="index.php"><img style="height:50px" src="img/stuudbranco.png"></a>

  </li>           
 </ul>
          </div>
        </div>
      </header>

      <?php
if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {
echo"<div class='col-md-10 mx-auto col-lg-5' style='margin-bottom:20%; text-align:center;'>  ";
echo"<section class='p-4 p-md-5 rounded-5 texto1 ' style=' border: 2px solid #AD9DCD;'>";         
echo"<img style='height:120px' src='img/coruja.png'>";        
echo"<p style='color: #FF9D07; font-size: 30px; font-weight: bolder; font-family:'League Spartan', sans-serif;' class='h1'>Seus dados cadastrais:</p>";  
echo"<div class='row' style='margin-top:5%; '>";
echo"<div class='col text'>";
echo"<p style='font-weight: bold; font-family:'League Spartan', sans-serif;' class='title'>Nome completo:</p>";
echo  $_SESSION["nome"];
echo"</div>";
echo"<div class='col text'>";
echo" <p style='font-weight: bold; font-family:'League Spartan', sans-serif;' class='title'>Usuário:</p>";
echo  $_SESSION["usuario"];
echo"</div>";
echo"</div>";
echo"<div class='row' style='margin-top:5%;'> ";
echo"<div class='col text'>";
echo"<p style='font-weight: bold; font-family:'League Spartan', sans-serif;' class='title'>Email:</p>"; 
echo $_SESSION["email"];
echo"</div>";
echo"<div class='col text'>";
echo"<p style='font-weight: bold; font-family:'League Spartan', sans-serif; class='title'>Senha:</p>"; 
echo $_SESSION["senha"];
echo"</div>";
echo"</div>";
echo"<div class='row' style='margin-top:5%;'>";
echo"<div class='col text'>";
echo" <p style='font-weight: bold; font-family:'League Spartan', sans-serif; class='title'>Data de nascimento:</p>"; 
echo $_SESSION["idade"];
echo"</div>";
echo"<div class='col text'>";
echo"<p style='font-weight: bold; font-family:'League Spartan', sans-serif; class='title'>Estado:</p>"; 
echo $_SESSION["uf"];
echo"</div>";
echo"</div>";



echo"<a class='w-25 btn btn-lg' style='background-color:#FF9D07; color:white; font-weight: bolder; font-family:'League Spartan', sans-serif; margin-top:5%' href='minhaconta.php'>VOLTAR</a>"; 
echo"</div>";      
echo"</section>";
}
?>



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