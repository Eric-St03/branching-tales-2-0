<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../front-controller.php';

$input = json_decode(file_get_contents('php://input'), true);

$storyId = $input['storyId'] ?? null;
$branchId = $input['branchId'] ?? null;

if (!$storyId || !$branchId) {
    http_response_code(400);
    echo json_encode(["success" => false]);
    exit;
}

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";

$storyData = getStoryData($storyId);
$branch = getBranch($storyData, $branchId);

if (!$branch) {
    echo json_encode(["success" => false]);
    exit;
}

echo json_encode([
    "success" => true,
    "branch" => $branch
]);