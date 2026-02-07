<?php

function calculateSpendCalories($data, $connection)
{
    /*
    Spected data format:
    {
        "exercise_id": supino_halter,
        "reps": "10",
        "series": 4,
        "weight": 50,
        "user": {
            "weight": 80,
            "age": 25,
            "gender": "M"
        }
    }
    */

    $arr_data = json_decode($data, true);
    $totalReps = check($arr_data['reps'], 'int') * check($arr_data['series'], 'int');
    $exerciseId = check($arr_data['exercise_id'], 'string');
    $exerciseData = $connection->get('exercises', "name_exercise = '{$exerciseId}'", 'met, sec_per_rep', 'desc', 1)[0];
    if (!$exerciseData) {
        http_response_code(405);
        throw new Exception("Exercise not found");
    }

    $timeSec = $exerciseData['sec_per_rep'] * $totalReps;
    $timeHours = $timeSec / 3600;

    $weightFactor = 1 + (check($arr_data['weight'], 'int') / check($arr_data['user']['weight'], 'int')) * 0.3;
    $ageFactor = 1 - ((check($arr_data['user']['age'], 'int') - 25) * 0.003);

    $genderFactor = check($arr_data['user']['gender'], 'string') === 'M' ? 1 : 0.95;

    $spendCalories = $exerciseData['met'] * check($arr_data['weight'], 'int') * $timeHours * $weightFactor * $ageFactor * $genderFactor;

    $result = array(
        "spend" => round($spendCalories, 2)
    );
    echo json_encode($result);
    die(http_response_code(200));
}

function check($value, ?string $type = null, bool $required = true)
{
    if ($required && (!isset($value) || $value === null || $value === '')) {
        http_response_code(400);
        throw new Exception("Bad Request: missing required field");
    }

    if ($type === null) {
        return $value;
    }

    switch ($type) {
        case 'int':
            if ($value === 0){
                http_response_code(400);
                throw new Exception("Invalid field: int value cannot be zero");
            }
            if (!filter_var($value, FILTER_VALIDATE_INT) && $value !== 0 && $value !== '0') {
                http_response_code(400);
                throw new Exception("Invalid type: expected int");
            }
            return (int) $value;

        case 'float':
            if (!is_numeric($value)) {
                http_response_code(400);
                throw new Exception("Invalid type: expected float");
            }
            return (float) $value;

        case 'string':
            if (!is_string($value)) {
                http_response_code(400);
                throw new Exception("Invalid type: expected string");
            }
            return trim($value);

        case 'enum_gender':
            if (!in_array($value, ['M', 'F'], true)) {
                http_response_code(400);
                throw new Exception("Invalid gender: expected M or F");
            }
            return $value;

        default:
            http_response_code(500);
            throw new Exception("Internal error: unknown type validator");
    }
}
