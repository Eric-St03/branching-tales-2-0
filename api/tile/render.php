<?php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/ui/renderTile.php";

$input = json_decode(file_get_contents('php://input'), true);

$storyId = $input['storyId'] ?? null;
$branchId = $input['branchId'] ?? null;
$tileId = $input['tileId'] ?? null;

error_log(json_encode($input));

if (!$storyId || !$branchId || !$tileId) {
    http_response_code(400);
    echo "<div>Error</div>";
    exit;
}


$storyData = getStoryData($storyId);
$branch = getBranch($storyData, $branchId);

if (!$branch) {
    echo "<div>Branch not found</div>";
    exit;
}

// find tile
foreach ($branch["tiles"] as $tileWrapper) {
    if (isset($tileWrapper[$tileId])) {
        echo renderTile($tileWrapper[$tileId], $tileId, $storyId, $branch);
        exit;
    }
}

echo "<div>Tile not found</div>";