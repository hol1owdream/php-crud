<?php
$JSONData = file_get_contents('php://input');
header('Content-Type: application/json');

if($JSONData){
    $con = new mysqli("localhost", "root", "", "crud");

    if ($con->connect_error){
        echo json_encode([
            'status' => 'error',
            'message' => 'Problem z połączeniem z bazą danych.'
        ]);
        exit();
    }
}

switch(json_decode($JSONData)->action){
    case 'delete':
        $id = json_decode($JSONData)->id;
        echo json_encode(deleteRow($con, $id));
        break;
    default:
        echo json_encode([
            'status' => 'error',
            'message' => 'Nieznana akcja.'
        ]);
        break;
}



function deleteRow($con, $id){
    $count = countRows($con);
    $sql = "DELETE FROM users WHERE id = ".$id;
    $con->query($sql);
    $newCount = countRows($con);
    if($newCount < $count){
        return [
        'status' => 'success',
        'message' => 'Udało się usunąć wskazany rekord.'
        ];
    } else {
        return [
            'status' => 'error',
            'message' => 'Nie udało się usunąć wskazanego rekordu.'
        ];
    }
}

function countRows($con){
    $sql = 'SELECT COUNT(*) AS "total" FROM users';
    $result = $con->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}