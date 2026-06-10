<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/saveStoryData.php";
require_once APP_ROOT . "/functions/storyList/updateStoryList.php";

function saveStoryName($storyId, $storyName) {

	$storyData = getStoryData($storyId);

	$storyData["storyName"] = $storyName;

	$success = saveStoryData($storyId, $storyData);

	if ($success) {
		$storyListData = updateStoryName($storyId, $storyName);
		if (!$storyListData) {
			return [
				"success" => false
			];
		}
	}

	return [
		"success" => $success
	];
}

