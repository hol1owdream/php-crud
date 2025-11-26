<?php

$mySQLconnect = new mysqli("localhost", "root", "", "crud");

if ($mySQLconnect->connect_error) {
    echo "Wystąpił błąd i nie udało się połączyć z bazą danych: " . $mySQLconnect->connect_error;
} else {
    echo "Połączono z bazą danych! </br>";

    $result = $mySQLconnect->query('SELECT * FROM users');
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Użytkownicy</title>
    <style>
        main {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .user-card {
            border: 1px solid black;
            padding: 10px;
            margin: 10px;
            width: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
        }

        span {
            font-weight: bold;
            display: inline-block;
        }
    </style>
</head>

<body>
    <main>
        <?php
        if ($result) {

            // $wiersze = $result->fetch_row();


            while ($row = mysqli_fetch_assoc($result)) {
                echo
                '<div class="user-card">' .
                    '<img src="' . $row['avatar'] . '">' .
                    '<span>' . $row['name'] . '</span>' .
                    '<span>' . $row['lastname'] . '</span>' .
                    '</div>';
            }
        }
        ?>
    </main>

</body>
</html>