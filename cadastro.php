<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" href="img/coruja.png">
    <link id="tema1" rel="stylesheet" href="t1.css">
    <link id="tema2" rel="stylesheet" href="t2.css" disabled>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap');

      </style>
</head>

<body style="background-image: url(img/fundocad.png);background-attachment: fixed;height:100%;background-size: cover;">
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
          <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start ">
            <ul  class="nav col-8 col-lg-auto me-lg-auto mb-3 justify-content-center ">
              <li>
  <li class="nav-item">
    <a href="index.php"><img style="height:50px" src="img/stuudbranco.png"></a>
  </li>           
 </ul>
          </div>
        </div>
      </header>

      <div class="col-md-10 mx-auto col-lg-5 " style="text-align:center;">
        <form class="p-4 p-md-5 rounded-5 needs-validation intro" method="POST" style=" border: 2px solid #AD9DCD;">  
        <img style="height:120px" src="img/coruja.png">
  <p style="color: #FF9D07; font-size: 40px; font-weight: bolder; font-family:'League Spartan', sans-serif;" class="h1">Insira seus dados cadastrais:</p>

      <div class="row" style="margin-top:5%">
  <div class="col">
    <input type="text" style="border:2px solid #AC9DCE;" class="form-control bt" placeholder="Nome completo" aria-label="Nome completo" name="nome" id="nome" required>
    <div class="invalid-feedback">
                O nome é obrigatório.
    </div>
  </div>
  <div class="col">
    <input type="text" style="border:2px solid #AC9DCE;" class="form-control bt" placeholder="Nome de usuário" aria-label="Nome de usuário" name="usuario" id="usuario" required>
    <div class="invalid-feedback">
                O nome de usuário é obrigatório.
    </div>
  </div>
</div>


<div class="row" style="margin-top:5%"> 
  <div class="col">
    <input type="email" style="border:2px solid #AC9DCE;" class="form-control bt" placeholder="Email" aria-label="Email" name="email" id="email" required>
    <div class="invalid-feedback">
                O email é obrigatório.
    </div>
  </div>
  <div class="col">
    <input type="password" style="border:2px solid #AC9DCE;" class="form-control bt" placeholder="Senha" aria-label="Senha (máx 8 caracteres)" name="senha" id="senha" required>
    <div class="invalid-feedback">
                A senha é obrigatória.
    </div>
  </div>
</div>


<div class="row" style="margin-top:5%">
  <div class="col">
    <input type="text" style="border:2px solid #AC9DCE;" class="form-control bt" placeholder="Data de nascimento" aria-label="Idade" name="idade" id="idade" required>
    <div class="invalid-feedback">
                A data de nascimento é obrigatória.
    </div>
  </div>
  <div class="col">
    <select style="border:2px solid #AC9DCE;" class="form-select bt" aria-label="Default select example" name="UF">
                                  <option selected>Estado (UF)</option>
                                  <option value="AC">AC</option>
                                  <option value="AL">AL</option>
                                  <option value="AP">AP</option>
                                  <option value="AM">AM</option>
                                  <option value="BA">BA</option>
                                  <option value="CE">CE</option>
                                  <option value="ES">ES</option>
                                  <option value="GO">GO</option>
                                  <option value="MA">MA</option>
                                  <option value="MT">MT</option>
                                  <option value="MS">MS</option>
                                  <option value="MG">MG</option>
                                  <option value="PA">PA</option>
                                  <option value="PB">PB</option>
                                  <option value="PR">PR</option>
                                  <option value="PE">PE</option>
                                  <option value="PI">PI</option>
                                  <option value="RJ">RJ</option>
                                  <option value="RN">RN</option>
                                  <option value="RS">RS</option>
                                  <option value="RO">RO</option>
                                  <option value="RR">RR</option>
                                  <option value="SC">SC</option>
                                  <option value="SP">SP</option>
                                  <option value="SE">SE</option>
                                  <option value="TO">TO</option>
                                  <option value="DF">DF</option>
                                </select>
                                <div class="invalid-feedback">
                O UF é obrigatório.
    </div>
    <input type="hidden" name="progresso" value="0">
  </div>
</div>

<button class=" btn btn-lg btn2" style="background-color:#FF9D07; font-weight: bolder; font-family:'League Spartan', sans-serif; margin-top:5%" type="submit">CADASTRAR</button>
      </div>
</form>
</body>
</html>
<?php
if (isset($_POST["nome"])&& isset($_POST["usuario"])&& isset($_POST["email"])&& isset($_POST["senha"])&& isset($_POST["idade"])&& isset($_POST["UF"]) && isset($_POST["progresso"])){
     $nome = $_POST["nome"];
     $usuario = $_POST["usuario"];
     $email = $_POST["email"];
     $senha = $_POST["senha"];
     $idade = $_POST["idade"];
     $UF = $_POST["UF"];
     $progresso= $_POST["progresso"];

        $conexao = mysqli_connect("localhost","root","","stuudia");
        $sql= "INSERT INTO `usuario` (`ID`, `email`, `senha`, `nome`, `idade`, `UF`, `usuario`,`status`,`progresso`,`modulo`) VALUES (NULL, '$email', '$senha', '$nome', '$idade', '$UF', '$usuario','ativo','$progresso','1');";

        $resultado = mysqli_query($conexao,$sql);

        mysqli_close($conexao);

        echo "<script>"   ;  
        echo "window.location.replace('index.php?')"     ; 
        echo "</script>"   ;  
    }
?>
  <section style="background-color: #44305A; text-align:center;padding-left:20%; margin-top:10%">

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