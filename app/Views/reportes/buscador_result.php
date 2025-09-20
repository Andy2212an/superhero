<!DOCTYPE html> 
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado de Búsqueda</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h2 { background: #eee; padding: 5px; }
    table {
      width: 50%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #333;
      padding: 5px;
      text-align: left;
    }
    th { background-color: #f2f2f2; }
    .btn-container {
      margin-top: 30px;
      text-align: center;
    }
    .btn {
      padding: 10px 20px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-size: 16px;
    }
    .btn:hover { background: #0056b3; }
  </style>
</head>
<body>
  <?php if (isset($error)): ?>
    <p style="color:red;"><?= esc($error) ?></p>
    <a href="<?= base_url('reportes/buscar') ?>">Volver</a>
  <?php else: ?>
    <h2><?= esc($hero['superhero_name']) ?></h2>
    <p><b>Alias:</b> <?= esc($hero['full_name']) ?></p>
    <p><b>Editorial:</b> <?= esc($hero['publisher_name']) ?></p>
    <p><b>Bando:</b> <?= esc($hero['alignment']) ?></p>

    <h3>Poderes</h3>
    <?php if (!empty($hero['powers'])): ?>
      <table>
        <thead>
          <tr>
            <th>Poder</th>
            <th>Valor</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            // Separar cada "Poder: Valor"
            $powers = explode(',', $hero['powers']);
            foreach ($powers as $power) {
                $parts = explode(':', $power);
                $name = trim($parts[0] ?? '');
                $value = trim($parts[1] ?? '');
          ?>
            <tr>
              <td><?= esc($name) ?></td>
              <td><?= esc($value) ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No se registraron poderes para este héroe.</p>
    <?php endif; ?>

    <!-- Botón separado y centrado -->
    <div class="btn-container">
      <a href="<?= base_url('reportes/pdfHero/'.$hero['id']) ?>" class="btn">Generar PDF</a>
    </div>
  <?php endif; ?>
</body>
</html>

