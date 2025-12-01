<?php
echo "Hash untuk password '12345':<br>";
echo password_hash("12345", PASSWORD_DEFAULT);

echo "<br><br>Hash untuk password 'password':<br>";
echo password_hash("password", PASSWORD_DEFAULT);
?>