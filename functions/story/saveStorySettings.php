<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/saveStoryData.php";

function saveStoryName($storyId, $storyName) {

	$storyData = getStoryData($storyId);

	$storyData["storyName"] = $storyName;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

