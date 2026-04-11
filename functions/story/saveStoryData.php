<?php
require_once __DIR__ . '/../../front-controller.php';

function saveStoryData($storyId, $storyData) {

	$jsonFilePath = APP_ROOT . "/data/" . $storyId . "/story_data.json";

    // encode nicely for debugging
    $modifiedJsonData = json_encode($storyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    if ($modifiedJsonData === false) {
        return false;
    }

    $tempPath = $jsonFilePath . ".tmp";

    file_put_contents($tempPath, $modifiedJsonData);
    rename($tempPath, $jsonFilePath);

    return true;
}