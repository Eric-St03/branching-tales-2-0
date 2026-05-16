<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";
require_once APP_ROOT . "/functions/object/getLink.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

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

