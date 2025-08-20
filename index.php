<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Exemplo POST</title>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['email'])) {
        $email = htmlspecialchars($_POST['email']);
        echo "<h1>Boas vindas: $email</h1>";
    } else {
        echo "<h1>Por favor, informe seu email.</h1>";
    }
}
?>
<link rel="stylesheet" href="style.css">
<form method="POST" action="processa_get.php">
  <label for="email">Email:</label>
  <input type="email" name="email" id="email" required>
  <button type="submit">Enviar</button>
</form>

</body>
</html>
