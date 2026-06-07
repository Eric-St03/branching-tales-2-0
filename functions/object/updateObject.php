<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

function changeObjectOrder($storyId, $branchId, $tileId, $objectId, $position) {

	$storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

	$object = &getObject($tile, $objectId);

	$currentIndex = null;
	foreach ($tile["objects"] as $index => $objectWrapper) {
		if (isset($objectWrapper[$objectId])) {
			$currentIndex = $index;
			break;
		}
	}

	if ($currentIndex === null) {
		return ["success" => false];
	}

	$totalObjects = count($tile["objects"]);
	$newIndex = $currentIndex;

	switch ($position) {
		case "up":
			$newIndex = min($totalObjects - 1, $currentIndex + 1);
			break;
		case "top":
			$newIndex = $totalObjects - 1;
			break;
		case "down":
			$newIndex = max(0, $currentIndex - 1);
			break;
		case "bottom":
			$newIndex = 0;
			break;
	}

	if ($newIndex !== $currentIndex) {
		$movedObject = array_splice($tile["objects"], $currentIndex, 1);
		array_splice($tile["objects"], $newIndex, 0, $movedObject);
	}

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}


function updateObjectPosition($storyId, $branchId, $tileId, $type, $elementId, $left, $top) {

	$storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

	if ($type == "object") {
		$object = &getObject($tile, $elementId);

	} elseif ($type == "link") {
		$object = &getLink($tile, $elementId);
	}

	$object["left"] = $left;
	$object["top"] = $top;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

function updateObjectSize($storyId, $branchId, $tileId, $type, $elementId, $width, $height) {

	$storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

	if ($type == "object") {
		$object = &getObject($tile, $elementId);

		$object["size"] = $width;

	} elseif ($type == "link") {
		$object = &getLink($tile, $elementId);
		
		$object["width"] = $width;
		$object["height"] = $height;
	}


	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

