<?php
// Require / Include
require_once 'models/Usuario.php';

$registro = new Registro(); // Cambio: usar clase Registro en lugar de Usuario
$errores = [];
$registro_exitoso = false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    // Sincronizar los datos del formulario con el objeto registro
    $registro->sincronizar($_POST);

    // Validar los datos del usuario
    $errores = $registro->validarRegistro(); // Usar método de la clase Registro

    if (empty($errores)) {
        // Intentar registrar al usuario
        $registro_exitoso = $registro->registrar(); // Usar método de la clase Registro

        if ($registro_exitoso) {
            // Registro exitoso - redirigir
            header('Location: index.php?mensaje=registro_exitoso');
            exit;
        } else {
            $errores[] = "No se pudo registrar el usuario. Intente nuevamente.";
        }
    }
}
?>

<?php include_once 'templates/_header.php' ?>
<div class="app">
    <?php include_once 'templates/_sidebar.php' ?>
    <div class="contenido contenedor">
        <h1>Registrar Usuario</h1>

        <form class="formulario" method="POST">
            <?php foreach ($errores as $error): ?>
                <p class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>

            <div class="form__control">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre"
                    autocomplete="off"
                    value="<?php echo htmlspecialchars($registro->nombre ?? ''); ?>">
            </div>

            <div class="form__control">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email"
                    autocomplete="off"
                    value="<?php echo htmlspecialchars($registro->email ?? ''); ?>">
            </div>

            <div class="form__control">
                <label for="teléfono">Teléfono:</label>
                <input type="tel" name="telefono" id="telefono"
                    autocomplete="off"
                    value="<?php echo htmlspecialchars($registro->telefono ?? ''); ?>">
            </div>

            <div class="form__control">
                <label for="username">Nombre de usuario:</label>
                <input type="text" name="username" id="username"
                    autocomplete="off"
                    value="<?php echo htmlspecialchars($registro->username ?? ''); ?>">
            </div>

            <div class="form__control">
                <label for="password">Contraseña:</label>
                <input type="password" name="password" id="password">
            </div>

            <div class="form__control">
                <input type="submit" value="Registrar">
            </div>
        </form>
    </div>
</div>
<?php include_once 'templates/_footer.php' ?>