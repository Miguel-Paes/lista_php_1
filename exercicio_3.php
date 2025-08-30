<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 3</title>
</head>

<body>
  <form method="POST">
    <label for="num"></label>
    <input type="number" id="num" name="num" required />
    <button type="submit" id="comparaNumero" name="comparaNumero">Comparar</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['comparaNumero'])) {
      $num = floatval($_POST['num']);

      if ($num < 0) {
        echo "<p>O número <strong>$num</strong> é negativo.</p>";
      } elseif ($num > 0) {
        echo "<p>O número <strong>$num</strong> é positivo.</p>";
      } else {
        echo "<p>O número é zero.</p>";
      }
    }
    ;
  }
  ;
  ?>
</body>

</html>