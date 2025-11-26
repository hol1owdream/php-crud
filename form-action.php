<?php

$con = new mysqli("localhost","root","","crud");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$sql = 'INSERT INTO `users` (`id`, `name`, `lastname`, `avatar`)
 VALUES (NULL, "'.$_POST['name'].'", "'.$_POST['lastname'].'", "'.$_POST['avatar'].'");';

echo "<pre>";
echo $sql;
echo "</pre>";

$con->query($sql);