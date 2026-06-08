<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";
require_once APP_ROOT . "/functions/object/saveMarkdownObject.php";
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

function updateObject($storyId, $branchId, $tileId, $objectId, $objectType, $objectContent ) {

    $storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

	$object = &getObject($tile, $objectId);

    // text object
    if ($objectType === "text") {

        $newObjectFile = saveMarkdownObject(
            $storyId,
            $objectId,
            $objectContent["text"],
			$object["objectName"]
        );

		$object["objectName"] = $newObjectFile["objectName"];

		$object["objectType"] = $newObjectFile["objectType"];

    }

    // image object
    if ($objectType === "image") {
    
        $uploadedObjects = uploadObjects(
            $storyId,
            normalizeFilesArray($_FILES["files"])
        );
    
        foreach ($uploadedObjects as $uploadedObject) {
            
            foreach ($uploadedObject as $newObjectFile) {

				$filePath = APP_ROOT . "/data/" . $storyId . "/" . $object['objectName'];
				if (file_exists($filePath)) {
					@unlink($filePath);
				}
    
				$object["objectName"] = $newObjectFile["objectName"];
				
				if ($newObjectFile["objectType"] === "animation" ) {
					$object["playmode"] = "visible";
				} elseif ($newObjectFile["objectType"] === "image" && $object["objectType"] === "animation") {
					unset($object["playmode"]);
				}

				$object["objectType"] = $newObjectFile["objectType"];

            }
        }
    }

	if ($objectContent["custom-css"] != "" && $object["style"] != "" ) {
		$object["style"] = $objectContent["custom-css"];
	}

    saveStoryData($storyId, $storyData);

    return [
        "success" => true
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

