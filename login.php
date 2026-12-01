<?php
require_once "bd.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($usuario) && !empty($password)) { // si los parámetros de login no están vacios llamo a conectarDB()
        $conexion = conectarBD();
        
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
        $sentencia = $conexion->prepare($sql);
        $sentencia->bindValue(':usuario', $usuario, PDO::PARAM_STR);
        $sentencia->execute();
        $userObj = $sentencia->fetch();  // equivale a $userObj=$sentencia->fetch(PDO::FETCH_OBJ);

        // Verificación segura de contraseña con hash
        if ($userObj && password_verify($password, $userObj->password)) {
            $_SESSION['usuario'] = $userObj->usuario;
            header("Location: listar.php"); //Redirige al panel principal aplicando el patrón PRG y corta la ejecución del script con exit().
            exit();
        } else {
            $error = "Credenciales incorrectas.";
        }
    } else {
        $error = "Por favor, rellena todos los campos.";
    }
}
?>

<h2>Inicio de Sesión</h2>

<?php
if (!empty($error)) { // Si no está vacío $error, lo imprime aplicando el estilo css definido en bd.php (rojo y negrita)
   echo '<p class="error">' . e($error) . '</p>'; 
}
?>

<form method="POST" action="login.php"> 
    <label>Usuario:</label><br>
    <input type="text" name="usuario" value="<?php echo e($_POST['usuario'] ?? ''); ?>" required><br><br>
    
    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>
    
    <button type="submit">Entrar</button>
</form>
</body>
</html>