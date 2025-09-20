<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Buscador de Héroes</title>
</head>
<body>
  <h2>Buscar Superhéroe</h2>
  <form method="post" action="<?= base_url('reportes/buscarResultado') ?>">
    <input type="text" name="superhero" placeholder="Ejemplo: BATMAN" required>
    <button type="submit">OK</button>
  </form>
</body>
</html>

