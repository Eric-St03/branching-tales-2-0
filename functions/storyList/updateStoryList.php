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
