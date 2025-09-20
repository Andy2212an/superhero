<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Filtro de Superhéroes por Casa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    label {
      font-weight: bold;
      margin-right: 10px;
    }
    select {
      padding: 5px;
      font-size: 16px;
    }
    button {
      padding: 7px 15px;
      font-size: 16px;
      margin-left: 15px;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <h2>Filtrar superhéroes por Casa/Editorial</h2>

  <form method="post" action="<?= base_url('reportes/postf') ?>">
    <label for="publisher_id">Selecciona Casa:</label>
    <select name="publisher_id" id="publisher_id" required>
      <option value="">-- Selecciona --</option>
      <?php foreach($publishers as $pub): ?>
        <option value="<?= esc($pub['id']) ?>">
          <?= esc($pub['publisher_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <button type="submit">OK</button>
  </form>

</body>
</html>
