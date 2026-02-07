<?php
$connection = new Database();

if(!$connection){
    throw new Exception("Failed to connect to the database");
}

$exercises = $connection->get('exercises');
$result = array();
if($exercises){
    foreach ($exercises as $exercise) {
        $result[] = [
            $exercise['name_exercise'] => [
                'met' => $exercise['met'],
                'avg_seconds_per_rep' => $exercise['sec_per_rep']
            ]
        ];
    }
}
echo json_encode($result);
die(http_response_code(200));
?>