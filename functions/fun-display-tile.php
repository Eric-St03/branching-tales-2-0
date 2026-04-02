<?php

include_once "../functions/fun-get-story-styles.php";

function displayTile($tile, $tileId, $storyId, $branch) {

	$fullscreenDirection = "width";
	if (isset($branch["branchOrientation"]) && $branch["branchOrientation"] == "horizontal") {
		$fullscreenDirection = "height";
	}

	$tileSize = "";
	if ($tile["tileFullscreen"] == true) {
		$tileSize = "style='$fullscreenDirection: 100%;'";
	}

	$tileContent = "<div class='tile' $tileSize>";

	$tileContent .= displayObjects($tile, $tileId, $storyId, $branch);

	$tileContent .= "</div>";
	return $tileContent;
}

function displayObjects($tile, $tileId, $storyId, $branch) {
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

		$objectStyle = "width: $width; height: $height; left: $left; top: $top; z-index: $objectIndex;";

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
			$tileObjects .= displayTextObject($objectPath, $objectId, $objectStyle, $branch);
		}
	}
	return $tileObjects;
}

function displayImageObject($objectPath, $objectId, $objectStyle) {
	$objectContent = "<img id='$objectId' class='object image' src='$objectPath' style='$objectStyle'>\n";
	return $objectContent;
}

function displayAnimationObject($objectPath, $objectId, $objectStyle, $object) {
    $playmode = $object['playmode'];

    $objectContent  = "<div id='$objectId' class='object animation' style='$objectStyle' "
                    . "data-animation-path='$objectPath' data-animation-playmode='$playmode'></div>\n";
    return $objectContent;
}

function displayTextObject($objectPath, $objectId, $objectStyle, $branch) {

	$backgroundColor = getBranchBackground($branch);

	$colorContrast = pickContrastColor($backgroundColor);
	$foregroundColor = $colorContrast["foreground"];

	$stylesheets = "<link rel='stylesheet' href='css/markdown.css'>";
	if ($colorContrast["backgroundType"] == "dark") {
		$stylesheets .= "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11/styles/github-dark.min.css'>";
		$stylesheets .= "<link rel='stylesheet' href='css/markdown-dark.css'>";
	} else {
		$stylesheets .= "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11/styles/github.min.css'>";
		$stylesheets .= "<link rel='stylesheet' href='css/markdown-light.css'>";
	}

	$tileSize = getTileSize($branch);

	$objectStyle .= "max-width:$tileSize;";

	$objectContent = "<zero-md id='$objectId' class='object text' src='$objectPath' style='$objectStyle'>
						<template>
						    
						    
							$stylesheets
							<style>
								.markdown-body {
									--bgColor-default: $backgroundColor;
									--fgColor-default: $foregroundColor;
								}

								.markdown-body pre,
								.markdown-body code,
								.markdown-body pre > code {
									max-width: $tileSize;
								}
							</style>
						</template>
					</zero-md>\n";
	return $objectContent;
}