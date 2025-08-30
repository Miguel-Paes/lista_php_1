<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 4</title>
</head>

<body>
  <form method="POST">
    <label for="num1">Digite um número</label>
    <input type="number" id="num1" name="num1" required />
    <label for="num2">Digite outro número</label>
    <input type="number" id="num2" name="num2" required />
    <button type="submit" id="validarNumeroAmigo" name="validarNumeroAmigo">É número amigo?</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['validarNumeroAmigo'])) {
      $num1 = intval($_POST['num1']);
      $num2 = intval($_POST['num2']);
      $divisoresNum1 = intval(0);
      $divisoresNum2 = intval(0);

      for ($i = 1; $i < $num1; $i++) {
        if ($num1 % $i === 0) {
          $divisoresNum1 += $i;
        }
        ;
      }
      ;

      for ($i = 1; $i < $num2; $i++) {
        if ($num2 % $i === 0) {
          $divisoresNum2 += $i;
        }
        ;
      }
      ;

      if ($divisoresNum1 === $divisoresNum2) {
        echo "<p>Os números $num1 e $num2 são amigos</p>";
      } else {
        echo "<p>Os números $num1 e $num2 não são amigos</p>";
      }
      ;
    }
    ;
  }
  ;
  ?>
</body>

</html>