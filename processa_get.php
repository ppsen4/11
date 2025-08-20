<?php
if (isset($_POST['email']) && !empty($_POST['email'])) {
$email = htmlspecialchars($_POST['email']);
echo "<h1>Boas vindas: $email</h1>";
} else {
echo "<h1>Por favor, informe seu email.</h1>";
}
?>