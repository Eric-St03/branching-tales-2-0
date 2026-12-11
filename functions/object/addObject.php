<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/saveMarkdownObject.php";
require_once APP_ROOT . "/functions/object/getLinkType.php";
require_once APP_ROOT . "/functions/object/getVideoId.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

function addElement($storyId, $branchId, $tileId, $elementType, $left, $top, $width, $height, $elementContent ) {
	if ($elementType === "text" || $elementType === "image" || $elementType === "video") {
		$success = addObject($storyId, $branchId, $tileId, $elementType, $left, $top, $width, $height, $elementContent );
		return [
			"success" => $success
		];
	} else if ($elementType === "link") {
		$success = addLink($storyId, $branchId, $tileId, $left, $top, $width, $height, $elementContent );
		return [
			"success" => $success
		];
	}
}

function addObject($storyId, $branchId, $tileId, $objectType, $left, $top, $width, $height, $objectContent ) {

    $storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);

	$objectId = generateId();

    // text object
    if ($objectType === "text") {

        $newObjectFile = saveMarkdownObject(
            $storyId,
            $objectId,
            $objectContent["text"]
        );

		$objectName = $newObjectFile["objectName"];

		$objectType = $newObjectFile["objectType"];

		$customCss = $objectContent["custom-css"];

		$object = [
			"objectName" => $objectName,
			"objectType" => $objectType,
			"tileFullscreen" => false,
			"size" => (float)$width,
			"left" => (float)$left,
			"top" => (float)$top,
			"style"  => $customCss
		];

    }

    // image object
    if ($objectType === "image") {
    
        $uploadedObjects = uploadObjects(
            $storyId,
            normalizeFilesArray($_FILES["files"])
        );
    
        foreach ($uploadedObjects as $uploadedObject) {
            
            foreach ($uploadedObject as $newObjectFile) {

    
				$objectName = $newObjectFile["objectName"];

				$objectType = $newObjectFile["objectType"];

				$customCss = $objectContent["custom-css"];


				$object = [
					"objectName" => $objectName,
					"objectType" => $objectType,
					"tileFullscreen" => false,
					"size" => (float)$width,
					"left" => (float)$left,
					"top" => (float)$top,
					"style"  => $customCss
				];

				if ($newObjectFile["objectType"] === "animation" ) {
					$object["playmode"] = "visible";
				}

            }
        }
    }

	// video object
	if ($objectType === "video") {

		$newVideoUrl = strval($objectContent["videoContent"]);

		$videoId = getVideoId($newVideoUrl);

		if (!$videoId) {
			return false;
		}

		$videoFullscreen = $objectContent["fullscreen"];

		$object = [
			"objectName" => $videoId,
			"objectType" => "video",
			"tileFullscreen" => false,
			"size" => (float)$width,
			"left" => (float)$left,
			"top" => (float)$top,
			"videoProvider" => "youtube",
			"allowFullscreen" => $videoFullscreen
		];
	}



	$tile["objects"][] = [
		$objectId => $object
	];

    if (saveStoryData($storyId, $storyData)) {
		return true;
	}
}

function addLink($storyId, $branchId, $tileId, $left, $top, $width, $height, $linkContent ) {
	$storyData = getStoryData($storyId);

	$branch = &getBranch($storyData, $branchId);

    $tile = &getTile($branch, $tileId);


	$newLinkContent = strval($linkContent["linkContent"]);
	$newLinkText = $linkContent["linkText"];
	$newLinkTarget = $linkContent["linkTarget"];

	$linkType = getLinkType($storyId, $newLinkContent);

	if ($linkType) {
		if ($linkType[0] == "branch") {
			$newLinkContent = $linkType[1];
		}
	} else {
		return false;
	}

	$linkId = generateId();
	
	$link = [
		"linkType" => $linkType[0],
		"linkContent" => strval($newLinkContent),
		"linkText" => $newLinkText,
		"linkTarget" => $newLinkTarget,
		"tileFullscreen" => false,
		"width" => (float)$width,
		"height" => (float)$height,
		"left" => (float)$left,
		"top" => (float)$top
	];

	// Add the link to the tile
	$tile["links"][] = [
		$linkId => $link
	];

	if (saveStoryData($storyId, $storyData)) {
		return true;
	} 
}