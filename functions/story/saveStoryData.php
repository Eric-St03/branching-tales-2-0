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

function saveNewStoryData($storyId, $storyData) {
	$dirPath = APP_ROOT . "/data/" . $storyId;
	$jsonFilePath = $dirPath . "/story_data.json";
	$tempPath = $jsonFilePath . ".tmp";

	// Create the directory if it doesn't exist
	if (!is_dir($dirPath)) {
		mkdir($dirPath, 0755, true);
	}

	// Convert data to JSON
	$jsonData = json_encode($storyData, JSON_PRETTY_PRINT);

	// Write to temp file first
	file_put_contents($tempPath, $jsonData);

	// Rename temp file to final location (atomic operation)
	rename($tempPath, $jsonFilePath);

	return true;
}
