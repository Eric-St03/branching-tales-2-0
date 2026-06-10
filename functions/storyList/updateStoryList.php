<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/saveStoryData.php";
require_once APP_ROOT . "/functions/storyList/getStoryListData.php";
require_once APP_ROOT . "/functions/storyList/saveStoryListData.php";



function updateStoryName($storyId, $newName) {
    $storyListData = getStoryListData();



    // Find and update the story by ID
    foreach ($storyListData as &$stories) {
        if ($stories["id"] === $storyId) {
            $stories["name"] = $newName;
            break;
        }
    }
    unset($stories); // Unset reference

    // Write back to file
    $success = saveStoryListData($storyListData);

    return [
		"success" => $success
	];
}

function updateStoryList($storyId, $storyName) {
	$storyListData = getStoryListData();

	// Initialize as empty array if file doesn't exist
	if (!is_array($storyListData)) {
		$storyListData = [];
	}

	// Create new story entry
	$newStoryEntry = [
		"id" => $storyId,
		"name" => $storyName
	];

	// Append to the list
	$storyListData[] = $newStoryEntry;

	// Write back to file
	$success = saveStoryListData($storyListData);

	return [
		"success" => $success
	];
}