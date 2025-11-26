<?php
// ===================================================
//         Połączenie z bazą danych
// ===================================================

$con = new mysqli("localhost", "root", "", "crud");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <style>
        button {
            margin-bottom: 10px;
            padding: 5px 10px;
            font-size: 14px;
            cursor: pointer;
        }

        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }

        tr:nth-child(even) {
            background-color: #e1fbda;
        }

        tr:nth-child(odd) {
            background-color: #f1f8aa;
        }

        .edit-btn {
            background-color: #095ad3ff;
            color: #fff;
        }

        .delete-btn {
            background-color: #cb1616ff;
            color: #fff;
        }

        .notify {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #4BB543;
            color: white;
            padding: 15px;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .modal {
            position: fixed;
            height: 100%;
            width: 100%;
            background-color: white;
            padding: 20px;
            background-color: #00000088;
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
            top: 0;
            left: 0;
        }

        .modal form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            background-color: #ffffffff;
            padding: 20px;
        }

        .modal #closeModal {
            position: absolute;
            top: 1%;
            left: 93%;
            background-color: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .addUserBtn{
            background-color: #28a745;
            color: white;
        }
    </style>
</head>

<body>
    <h1>CRUD</h1>

    <button class="addUserBtn">Dodaj</button>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Last Name</th>
                <th>Avatar</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- <tr>
                <td>1</td>
                <td>Jan</td>
                <td>Kowalski</td>
                <td><img src="https://via.placeholder.com/50" alt="Avatar"></td>
                <td>
                    <button>Edytuj</button>
                    <button>Usuń</button>
                </td>
            </tr> -->

            <?php
            // ===================================================
            //         Pobieranie i wyświetlanie danych z bazy
            // ===================================================
            $sql = "SELECT * FROM users";
            $result = $con->query($sql);


            while ($row = $result->fetch_assoc()) {
                echo '
                    <tr>
                        <td>' . $row['id'] . '</td>
                        <td>' . $row['name'] . '</td>
                        <td>' . $row['lastname'] . '</td>
                        <td><img src="' . $row['avatar'] . '" alt="Avatar"></td>
                <td>
                    <button data-id="' . $row['id'] .
                    '" data-name="' . $row['name'] .
                    '" data-lastname="' . $row['lastname'] .
                    '" data-avatar="' . $row['avatar'] .
                    '" class="edit-btn">Edytuj</button>
                    <button data-id="' . $row['id'] . '" class="delete-btn">Usuń</button>
                </td>
            </tr>
                ';
            }
            ?>
        </tbody>
    </table>

    <script src="script.js"></script>

</body>

</html>