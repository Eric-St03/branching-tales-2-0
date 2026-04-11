<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../front-controller.php';
require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/branch/getBranchList.php";

$input = json_decode(file_get_contents('php://input'), true);

$storyId = $input['storyId'] ?? null;

if (!$storyId) {
    echo json_encode(["branches" => []]);
    exit;
}

$storyData = getStoryData($storyId);

if (!$storyData) {
    echo json_encode(["branches" => []]);
    exit;
}

$branchIds = getBranchList($storyData);

$branches = [];

foreach ($branchIds as $branchId) {
    $branch = getBranch($storyData, $branchId);
    $branches[] = $branch["branchName"];
}

// 

echo json_encode([
    "branchIds" => $branchIds,
    "branchNames" => $branches,
]);