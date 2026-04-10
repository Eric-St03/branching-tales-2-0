<?php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/../../front-controller.php';

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);
$storyId = $input['storyId'] ?? null;
$branchId = $input['branchId'] ?? null;

if (!$storyId || !$branchId) {
    http_response_code(400);
    exit;
}

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once  APP_ROOT . "/functions/ui/renderTile.php";
require_once  APP_ROOT . "/functions/ui/getStoryStyles.php";
require_once  APP_ROOT . "/functions/ui/renderBranchStyle.php";

// get the story data from the json file
$storyData = getStoryData($storyId);

if (!$storyData) {
    exit;
}

$branch = getBranch($storyData, $branchId);

if (!$branch) {
    exit;
}

// return the assembled branch content
echo renderBranchStyle($branch);