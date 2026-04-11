<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

function createBranch($storyId, $branchName) {

	$storyData = getStoryData($storyId);

	$newId = generateId();

	$newBranch = [
		$newId => [
			"branchName" => $branchName,
			"branchOrientation" => "vertical",
			"branchFullscreen" => false,
			"branchTileSize" => 960,
			"branchBackground" => "#000000",
			"tiles" => []
		]
	];

	$storyData["branches"][] = $newBranch;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success,
		"branchId" => $newId,
		"branch" => $newBranch[$newId]
	];
}