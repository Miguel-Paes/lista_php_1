<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 2</title>
</head>

<body>
  <form method="POST">
    <label for="num">Digite um número para gerar a tabuada</label>
    <input type="text" id="num" name="num" required />
    <button type="submit" id="tabuada" name="tabuada">Calcular</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tabuada'])) {
      $num = intval($_POST['num']);

      for ($i = 0; $i < 11; $i++) {
        $resultado = $num * $i;
        echo "<p>$num x $i = $resultado</p>";
      }
    }
    ;
  }
  ;
  ?>
</body>

</html>