<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 18</title>
</head>

<body>
  <form method="POST">
    <label for="num1">Digite um número: </label>
    <input type="number" id="num1" name="num1" required />
    <label for="num2">Digite outro número: </label>
    <input type="number" id="num2" name="num2" required />
    <label for="num3">Digite outro número: </label>
    <input type="number" id="num3" name="num3" required />
    <button type="submit" id="comparaNumero" name="comparaNumero">Comparar</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['comparaNumero'])) {
      $num1 = floatval($_POST['num1']);
      $num2 = floatval($_POST['num2']);
      $num3 = floatval($_POST['num3']);

      if ($num1 > $num2 && $num1 > $num3) {
        echo "<p>O número <strong>$num1</strong> é o maior entre os três.</p>";
      } elseif ($num2 > $num1 && $num2 > $num3) {
        echo "<p>O número <strong>$num2</strong> é o maior entre os três.</p>";
      } elseif ($num3 > $num1 && $num3 > $num2) {
        echo "<p>O número <strong>$num3</strong> é o maior entre os três.</p>";
      } else {
        echo "<p>Há números iguais entre os três valores fornecidos.</p>";
      }
      ;
    }
    ;
  }
  ;
  ?>
</body>

</html>