<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/saveStoryData.php";
require_once APP_ROOT . "/functions/ui/getStoryStyles.php";

function saveBranchName($storyId, $branchId, $branchName) {

	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

	$branch["branchName"] = $branchName;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

function saveBranchBackground($storyId, $branchId, $branchBackground) {

	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

	$branch["branchBackground"] = $branchBackground;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

function saveBranchTileSize($storyId, $branchId, $branchTileSize) {

	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

	$branch["branchTileSize"] = $branchTileSize;

	$success = saveStoryData($storyId, $storyData);

	$crossWidth = getWidthDimention($branch, "crosswise");

	$crossWidthType = $crossWidth;
	if (getBranchOrientation($branch) == "column") {
		$crossWidthType = "max-" . $crossWidth;
	}

	return [
		"success" => $success,
		"crossWidthType" => $crossWidthType
	];
}

function saveBranchOrientation($storyId, $branchId, $branchOrientation) {

	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

	$branch["branchOrientation"] = $branchOrientation;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

function saveBranchFullscreen ($storyId, $branchId, $branchFullscreen) {

	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

	$branch["branchFullscreen"] = $branchFullscreen;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}