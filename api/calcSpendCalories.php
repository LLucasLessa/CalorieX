<?php

$data = file_get_contents('php://input');
$connection = new Database();

if(!$connection){
    http_response_code(500);
    throw new Exception("Failed to connect to the database");
}
calculateSpendCalories($data, $connection);

?>