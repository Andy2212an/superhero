<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Superhéroes</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #333;
      padding: 5px;
      text-align: left;
    }
    th {
      background-color: #eee;
    }
  </style>
</head>
<body>

  <h2>Superhéroes filtrados por Editorial</h2>

  <?php if (empty($rows)): ?>
    <p>No se encontraron resultados.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Alias</th>
          <th>Editorial</th>
          <th>Bando</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= esc($row['id']) ?></td>
            <td><?= esc($row['superhero_name']) ?></td>
            <td><?= esc($row['full_name']) ?></td>
            <td><?= esc($row['publisher_name']) ?></td>
            <td><?= esc($row['alignment']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

</body>
</html>
