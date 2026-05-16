<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

function updateObjectPosition($storyId, $branchId, $tileId, $objectName, $left, $top) {

	$storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

    $object = &getObject($tile, $objectName);

	$object["left"] = $left;
	$object["top"] = $top;

	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

function updateObjectSize($storyId, $branchId, $tileId, $type, $objectName, $width, $height) {

	$storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

    $object = &getObject($tile, $objectName);

	if ($type == "object") {
		$object["size"] = $width;
	} else if ($type == "link") {
		$object["width"] = $width;
		$object["height"] = $height;
	}


	$success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success
	];
}

