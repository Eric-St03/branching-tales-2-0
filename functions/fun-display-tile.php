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
			$left = "0";
			$top = "0";
		} else {
			$width = $object["width"] . "%";
			$left = $object["left"] . "%";
			$top = $object["top"] . "%";
		}

		$style = "";
		if (isset($object["style"])) {
			$style = $object["style"];
		}

		$objectPosition = "width: $width; height: auto; margin-left: $left; margin-top: $top; z-index: $objectIndex;$style";

		if ($object["objectType"] == "image") {
			$tileObjects .= displayImageObject($objectPath, $objectId, $objectPosition);
		}
		if ($object["objectType"] == "animation") {
			$tileObjects .= displayAnimationObject($objectPath, $objectId, $objectPosition, $object);
		}
		if ($object["objectType"] == "text") {
			$tileObjects .= displayTextObject($objectPath, $objectId, $objectPosition, $object, $branch);
		}
	}
	return $tileObjects;
}

function displayImageObject($objectPath, $objectId, $objectPosition) {
	$objectContent = "<img id='$objectId' class='object image' src='$objectPath' style='$objectPosition'>\n";
	return $objectContent;
}

function displayAnimationObject($objectPath, $objectId, $objectPosition, $object) {
    $playmode = $object['playmode'];

    $objectContent  = "<div id='$objectId' class='object animation' style='$objectPosition' "
                    . "data-animation-path='$objectPath' data-animation-playmode='$playmode'></div>\n";
    return $objectContent;
}

function displayTextObject($objectPath, $objectId, $objectPosition, $object, $branch) {

	$colorContrast = pickContrastColor(getBranchBackground($branch));
	$defultForegroundColor = $colorContrast["foreground"];

	$stylesheets = "<link rel='stylesheet' href='css/markdown.css'>";
	if ($colorContrast["backgroundType"] == "dark") {
		$stylesheets .= "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11/styles/github-dark.min.css'>";
		$stylesheets .= "<link rel='stylesheet' href='css/markdown-dark.css'>";
	} else {
		$stylesheets .= "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11/styles/github.min.css'>";
		$stylesheets .= "<link rel='stylesheet' href='css/markdown-light.css'>";
	}

	$tileSize = getTileSize($branch);

	// add custom stylings
	$style = "";
	if (isset($object['style'])) {
		$style = str_replace(';', ' !important;', $object['style']);
	}

	$objectContent = "<zero-md id='$objectId' class='object text' src='$objectPath' style='$objectPosition'>
						<template>
						    
						    
							$stylesheets
							<style>
								.markdown-body {
									--bgColor-default: transparent;
									--fgColor-default: $defultForegroundColor;
								}

								.markdown-body pre,
								.markdown-body code,
								.markdown-body pre > code {
									max-width: $tileSize;
								}
								
								$style
							</style>
						</template>
					</zero-md>\n";
	return $objectContent;
}