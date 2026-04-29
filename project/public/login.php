<?php 

   include('config/database.php');

     $email = $_POST['e_mail'];
     $pass  = $_POST['p_ass'];

     // INCRIPTAR CONTRASEÑA
    // $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

     $sql = "
     SELECT
       u.id ,
       COUNT(u.id) as total
     FROM usuarios u
     WHERE 
     email = '$email' and
     password = '$hashed_password'
     group by id
     ";
     $res = pg_query($conn, $sql);
     if($res){
         $row = pg_fetch_assoc($res);
         if($row['total'] > 0){
            header('Location: http://localhost/energy-consumption/src/inicio.html');
         }else{
             echo "login failed !!!";
         }
     }
     ?>
     <!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">

  <!-- ICONOS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="container">

  <div class="logo">⚡</div>
  <h2>EnergyConsumption</h2>

  <div class="card">
    <h3>Iniciar Sesión</h3>

    <form onsubmit="return validarLogin()" action="backend/login.php" method="POST">

      <div class="input-group">
        <i class="fa fa-envelope"></i>
        <input type="email" id="email" name="email" placeholder="correo@ejemplo.com">
      </div>
      <div class="error" id="errorEmail"></div>

      <div class="input-group">
        <i class="fa fa-lock"></i>
        <input type="password" id="password" name="password" placeholder="••••••••">
        <i class="fa fa-eye" onclick="togglePassword()" style="right:10px; left:auto; cursor:pointer;"></i>
      </div>
      <div class="error" id="errorPass"></div>

      <button>Iniciar Sesión</button>
    </form>

    <p><a href="recuperar_contraseña.html">¿Olvidaste tu contraseña?</a></p>
    <p>¿No tienes cuenta? <a href="registrarse.html">Regístrate</a></p>
  </div>

</div>

<script>
function togglePassword(){
  let pass = document.getElementById("password");
  pass.type = pass.type === "password" ? "text" : "password";
}

// VALIDACIÓN
function validarLogin(){
  let email = document.getElementById("email").value;
  let pass = document.getElementById("password").value;
  let valido = true;

  if(email === ""){
    document.getElementById("errorEmail").innerText = "Ingresa tu correo";
    valido = false;
  }

  if(pass.length < 6){
    document.getElementById("errorPass").innerText = "Mínimo 6 caracteres";
    valido = false;
  }

  return valido;
}
</script>

</body>
</html>