<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Formulario</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="container">
    
    <div class="logo">
      <img src="logo_andromeda.jpg" alt="Logo" />
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
      include ("conexion.php");
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Verificar conexión
        if ($conn->connect_error) {
            die("Error de conexión: " . $conn->connect_error);
        }

        $nombre = htmlspecialchars($_POST['nombre']);
        $correo = htmlspecialchars($_POST['correo']);
        $telefono = htmlspecialchars($_POST['telefono']);
        $solicitud = htmlspecialchars($_POST['solicitud']);

        $sql = "INSERT INTO contactos (nombre, correo, telefono, solicitud) 
        VALUES ('$nombre', '$correo', '$telefono', '$solicitud')";

            // Ejecutar la consulta
            if ($conn->query($sql) === TRUE) {
                echo "<h1>¡Registro guardado exitosamente!</h1>";
                echo "<h2>Gracias por tu mensaje, $nombre</h2>";
                echo "<p>Te responderemos pronto a: $correo</p>";
                echo "<p><strong>Teléfono:</strong> $telefono</p>";
                echo "<p><strong>Solicitud:</strong><br>$solicitud</p>";
            } else {
                echo "Error al guardar los datos: " . $conn->error;
            }
            // Cerrar conexión
            $conn->close();

    }else{
    ?>

    <form action="index.php" method="POST">
      <input type="text" name="nombre" placeholder="Nombre" required>
      <input type="email" name="correo" placeholder="Correo" required>
      <input type="tel" name="telefono" placeholder="Teléfono" required>
      <textarea name="solicitud" placeholder="Solicitud" required></textarea>
      <button type="submit">Enviar</button>
    </form>
    <?php } ?>
  </div>
</body>
</html>
