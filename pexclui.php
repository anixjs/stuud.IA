<?php session_start(); ?>


<?php
if (isset($_SESSION["logado"]) && $_SESSION["logado"] === "s") {
    
    $id=$_SESSION["ID"];

    $conexao = mysqli_connect("localhost","root","","stuudia");
    $sql= "SELECT * FROM `usuario` WHERE `ID` = $id";
    $resultado = mysqli_query($conexao,$sql);

    if ($linha = mysqli_fetch_array($resultado)){
        header("Location: exclui.php?ID=".$linha["ID"]);
    }else{
        echo "<p>Registro não encontrado.</p>";
    }
}

?>

?>