<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/branch/createBranch.php";
require_once APP_ROOT . "/functions/storyList/updateStoryList.php";

function createStory($storyName) {
	$newId = generateId();

	$newStory = [
		"storyId" => $newId,
		"storyName" => $storyName,
		"storyVisibility" => "private",
		"branches" => []
	];

	$success = saveNewStoryData($newId, $newStory);

	if ($success) {
		updateStoryList($newId, $storyName);

		$newBranch = createBranch($newId, "untitled-branch-1");
	} 

	return [
		"success" => $success,
		"storyId" => $newId,
		"branchId" => $newBranch["branchId"]
	];
}
