<?php
session_start();
include '../conexao.php';

if(isset($_POST['enviar'])){
    $email = $mysqli->real_escape_string($_POST['email']);
    $senha = $mysqli->real_escape_string($_POST['senha']);

    $query = "SELECT * FROM usuario WHERE email = '$email'";
    $puxa = $mysqli -> query($query);

    if($puxa->num_rows == 1){
        $usuario = $puxa->fetch_assoc();

        if(password_verify($senha, $usuario['senha'])){
            $_SESSION['usuario_logado'] = true;
            $_SESSION['email'] = $email;
            $_SESSION['nome'] = $usuario['nome'];
            header("Location: painel.php");
            exit();
        }else{
            echo "<script>alert('Senha incorreta');</script>";
        }
    }else{
        echo "<script>alert('Usuário não encontrado');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../style.css">
    <title>Document</title>
</head>
<body>
    <div class="container d-flex vh-100 align-items-center justify-content-center">
        <div class=" card shadow-lg border-0 text-center text-color p-5">
        <h1 class="mb-4 fw-bold">Login</h1>
        <form action="" method="POST" class="d-flex flex-column gap-3">
            <div class="form-group text-start">
                <input type="email" name="email" placeholder="Email" class="form-control">
            </div>
            <div class="form-group text-start">
                <input type="password" name="senha" placeholder="Senha" class="form-control">
            </div>
            <button type="submit" name="enviar" class="btn border-secondary bg-lilas text-color shadow-lg">Entrar</button>
        </form>
        </div>
    </div>
    </div>
</body>
</html>
