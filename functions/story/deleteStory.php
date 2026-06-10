<?php

require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/deleteDirectory.php";
require_once APP_ROOT . "/functions/storyList/getStoryListData.php";
require_once APP_ROOT . "/functions/storyList/saveStoryListData.php";

function deleteStory($storyId) {

    if (!$storyId) {
        return [
            "success" => false,
            "error" => "missing_story_id"
        ];
    }

    $storyDir = APP_ROOT . "/data/" . $storyId;

    // 1. delete filesystem folder
    if (is_dir($storyDir)) {
        deleteDirectory($storyDir);
    }

    // 2. remove from story list
    $storyList = getStoryListData();

    if (!is_array($storyList)) {
        return [
            "success" => false,
            "error" => "story_list_invalid"
        ];
    }

    $updatedList = [];

    foreach ($storyList as $story) {

        if (($story["id"] ?? null) === $storyId) {
            continue; // skip deleted story
        }

        $updatedList[] = $story;
    }

    $success = saveStoryListData($updatedList);

    return [
        "success" => $success
    ];
}