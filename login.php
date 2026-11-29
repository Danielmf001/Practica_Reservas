<?php
    session_start();
    $error = '';
    $usuarioValor = '';
    $usuarios = [ 
        'ana'  => ['nombre' => 'Ana',  'password' => '1234'], 
        'luis' => ['nombre' => 'Luis', 'password' => 'abcd'],
        'maria' => ['nombre' => 'Maria', 'password' => 'swed'],
    ]; 

    if (isset($_SESSION["usuario"])) {
        header('Location: index.php');
        exit;

    }elseif (isset($_COOKIE["usuario_recordado"]) && $_SERVER["REQUEST_METHOD"] !== 'POST'){
        $usuarioValor = $_COOKIE["usuario_recordado"];

    }elseif ($_SERVER["REQUEST_METHOD"] === 'POST'){
        $nombre = trim($_POST["usuario"]);
        $contraseña = ($_POST["contraseña"]);
        $usuarioValor = $nombre;
        if (isset($usuarios[$nombre]) && $usuarios[$nombre]['password'] === $contraseña) {
            $_SESSION["usuario"] = $nombre;
            if (isset($_POST["recordar"])) {
                setcookie("usuario_recordado", $nombre, time() + 30*24*60*60, '/'); //Creamos la cookie para 30 dias
            }elseif (isset($_COOKIE["usuario_recordado"])) {
                setcookie("usuario_recordado", '', time() - 3600, '/');
            }
            header('Location: index.php');
            exit;
        }else {
            $error = "Usuario o contraseña incorrectos";
        }
    }


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AulaReservas - Login</title>
</head>
<body>
    <main>
        <h1>AulaReservas</h1>
        <p>Acceso a la gestión de salas</p>

        <form action="login.php" method="POST">
            <div>
                <label for="usuario">Usuario:</label><br>
                <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($usuarioValor, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div>
                <label for="contraseña">Contraseña:</label><br>
                <input type="password" id="contraseña" name="contraseña" required>
            </div>
            <?php
                if ($error !== '') {
                    echo  htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ;
                }
            ?>
            <div>
                <label><br>
                    <input type="checkbox" name="recordar" value="si"> Recordar mi usuario
                </label>
            </div>
            <div>
                <button type="submit">Entrar</button>
            </div>
        </form>
    </main>
</body>
</html>