<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 1</title>
</head>

<body>
  <form method="POST">
    <label for="num">Digite um número: </label>
    <input type="number" id="num" name="num" required />
    <button type="submit" id="verificarNumero" name="verificarNumero">Verificar</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verificarNumero'])) {
      $num = floatval($_POST['num']);

      if ($num % 2 == 0) {
        echo "<p>O número <strong>$num</strong> é par.</p>";
      } else {
        echo "<p>O número <strong>$num</strong> é ímpar.</p>";
      }
    }
    ;
  }
  ;
  ?>
</body>

</html>