<?php

function displayTile($tile, $tileId, $storyId, $branchOrientation) {

	$fullscreenDirection = "width";
	if ($branchOrientation == "horizontally") {
		$fullscreenDirection = "height";
	}

	$tileSize = "";
	if ($tile["tileFullscreen"] == true) {
		$tileSize = "style='$fullscreenDirection: 100%;'";
	}

	$tileContent = "<div class='tile' $tileSize>";

	$tileContent .= displayObjects($tile, $tileId, $storyId);

	$tileContent .= "</div>";
	return $tileContent;
}

function displayObjects($tile, $tileId, $storyId) {
	$tileObjects = "";
	foreach ($tile["objects"] as $object) {

		$objectName = $object["objectName"];
		$objectPath = "data/$storyId/$objectName";
		$objectIndex = $object["objectIndex"];
		$objectId = "object_" . $tileId .  "_" . $objectIndex;
		
		if ($object["tileFullscreen"] == true) {
			$width = "100%";
			$height = "100%";
			$left = "0";
			$top = "0";
		} else {
			$width = $object["width"] . "%";
			$height = $object["height"] . "%";
			$left = $object["left"] . "%";
			$top = $object["top"] . "%";
		}

		$objectStyle = "style='width: $width; height: $height; left: $left; top: $top; z-index: $objectIndex;'";

		$tileSize = "";
		if ($tile["tileFullscreen"] == true) {
			$tileSize = "style='$fullscreenDirection: 100%;'";
		}

		if ($object["objectType"] == "image") {
			$tileObjects .= displayImageObject($objectPath, $objectId, $objectStyle);
		}
		if ($object["objectType"] == "animation") {
			$tileObjects .= displayAnimationObject($objectPath, $objectId, $objectStyle, $object);
		}
		if ($object["objectType"] == "text") {
			$tileObjects .= displayTextObject($objectPath, $objectId, $objectStyle);
		}
	}
	return $tileObjects;
}

function displayImageObject($objectPath, $objectId, $objectStyle) {
	$objectContent = "<img id='$objectId' class='object image' src='$objectPath' $objectStyle>\n";
	return $objectContent;
}
function displayAnimationObject($objectPath, $objectId, $objectStyle, $object) {
    $playmode = $object['playmode'];

    $objectContent  = "<div id='$objectId' class='object animation' $objectStyle "
                    . "data-animation-path='$objectPath' data-animation-playmode='$playmode'></div>\n";
    return $objectContent;
}

function displayTextObject($objectPath, $objectId, $objectStyle) {
	$objectContent = "<zero-md id='$objectId' class='object text' src='$objectPath' $objectStyle></zero-md>\n";
	return $objectContent;
}