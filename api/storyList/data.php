<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../front-controller.php';
require_once APP_ROOT . "/functions/storyList/getStoryListData.php";

$storyListData = getStoryListData();

if (!$storyListData) {
    echo json_encode([
        "success" => false,
        "error" => "getStoryListData returned null or false"
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "storyList" => $storyListData
]);
?>
