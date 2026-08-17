<?php
// This is the file that fulfills the KEY REQUIREMENT of the task:
// the Main System fetches its dropdown data from the Microservice
// System's API (running in the other container, on port 81).
//
// Called by create.php / update.php via AJAX (script.js), or can be
// visited directly to see the raw JSON.

header("Content-Type: application/json");

// Container-to-container call uses the internal service name and
// nginx's internal port (nginx listens on 81 for the microservice
// server block). Browser-facing calls would instead use
// http://localhost:81/get_courses.php
$microserviceUrl = "http://nginx:81/get_courses.php";

$ch = curl_init($microserviceUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode !== 200) {
    http_response_code(502);
    echo json_encode(["error" => "Could not reach microservice", "detail" => $error]);
    exit;
}

echo $response;
