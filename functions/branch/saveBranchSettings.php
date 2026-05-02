<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/saveStoryData.php";

function saveBranchName($storyId, $branchId, $branchName) {

	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

	$branch["branchName"] = $branchName;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}