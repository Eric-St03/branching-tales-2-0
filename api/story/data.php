<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../front-controller.php';

$input = json_decode(file_get_contents('php://input'), true);

$storyId = $input['storyId'] ?? null;

if (!$storyId) {
    http_response_code(400);
    echo json_encode(["success" => false]);
    exit;
}

require_once APP_ROOT . "/functions/story/getStoryData.php";

$storyData = getStoryData($storyId);

if (!$storyData) {
    echo json_encode(["success" => false]);
    exit;
}

echo json_encode([
    "success" => true,
    "story" => $storyData
]);