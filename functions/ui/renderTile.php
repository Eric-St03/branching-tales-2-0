<?php
require_once __DIR__ . '/../../front-controller.php';

include_once  APP_ROOT . "/functions/ui/getStoryStyles.php";


function renderTile($tile, $tileId, $storyId, $branch) {

	// determine which branch orientation and when to use width or height
	$lenghtWidth = getWidthDimention($branch, "lenghtwise");
	$crossWidth = getWidthDimention($branch, "crosswise");

	$tileContainerStyle = "style='";
	if ($tile["tileContainer"] == "viewport") {
		$tileContainerStyle .= "max-$crossWidth: 100%;'";
	}
	if (isset($tile["tileType"]) && $tile["tileType"] == "blank") {
		if (isset($tile["tileAspectRatio"])) {
			$tileSize = $tile["tileAspectRatio"];
			$tileContainerStyle .= "aspect-ratio: $tileSize;";
		}
	}
	$tileContainerStyle .= "'";

	$tileContent = "<div class='tile' data-tile-id='$tileId' $tileContainerStyle>";

	$tileContent .= renderObjects($tile, $tileId, $lenghtWidth, $crossWidth, $storyId, $branch);

	$tileContent .= renderLinks($tile, $tileId);

	$tileContent .= "</div>";
	return $tileContent;
}

function renderObjects($tile, $tileId, $lenghtWidth, $crossWidth, $storyId, $branch) {

	$tileObjects = "";
	foreach ($tile["objects"] as $objectIndex => $objectWrapper) {
		foreach ($objectWrapper as $id => $object) {
	
			$objectName = $object["objectName"];
			$objectPath = "data/$storyId/$objectName";
			$objectZIndex = $objectIndex + 1;
			$objectId = "object_" . $id;
			$objectDataName = "data-object-name='$objectName'";


			// determine cross wise width
			if ($object["tileFullscreen"] == true) {
				$objectSize = formatSize(100, $branch);
				$left = "0";
				$top = "0";
			} else {
				$objectSize = formatSize($object["size"], $branch);
				$left = formatSize($object["left"], $branch);
				$top = formatSize($object["top"], $branch);
			}

			

			$style = "";
			if (isset($object["style"])) {
				$style = $object["style"];
			}

			$objectPosition = "$crossWidth: $objectSize; margin-left: $left; margin-top: $top; z-index: $objectZIndex;$style";

			if ($object["objectType"] == "image") {
				$tileObjects .= renderImageObject($objectPath, $id, $objectId, $objectPosition, $lenghtWidth);
			}
			if ($object["objectType"] == "animation") {
				$tileObjects .= renderAnimationObject($objectPath, $id, $objectId, $objectPosition, $lenghtWidth, $object, $branch);
			}
			if ($object["objectType"] == "text") {
				$tileObjects .= renderTextObject($objectPath, $id, $objectId, $objectPosition, $lenghtWidth, $object, $branch);
			}
			if ($object["objectType"] == "video") {
				$tileObjects .= renderVideoObject($id, $objectId, $objectPosition, $lenghtWidth, $object);
			}
		}
	}
	return $tileObjects;
}


function renderImageObject($objectPath, $id, $objectId, $objectPosition, $lenghtWidth) {
	$objectContent = "<img id='$objectId' class='object image' data-object-id='$id' src='$objectPath' style='$objectPosition; $lenghtWidth: auto'>\n";
	return $objectContent;
}

function renderAnimationObject($objectPath, $id, $objectId, $objectPosition, $lenghtWidth, $object, $branch) {
    $playmode = $object['playmode'];
	$orientationClass = getBranchOrientation($branch) . "-animation";

    $objectContent  = "<div id='$objectId' class='object animation $orientationClass' data-object-id='$id' style='$objectPosition; $lenghtWidth: fit-content' "
                    . "data-animation-path='$objectPath' data-animation-playmode='$playmode'></div>\n";
    return $objectContent;
}

function renderTextObject($objectPath, $id, $objectId, $objectPosition, $lenghtWidth, $object, $branch) {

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

	$branchTileSize = getBranchTileSize($branch);

	// add custom stylings
	$style = "";
	if (isset($object['style'])) {
		$style = str_replace(';', ' !important;', $object['style']);
	}

	$objectContent = "<zero-md id='$objectId' class='object text' src='$objectPath' data-object-id='$id' style='$objectPosition; $lenghtWidth: fit-content'>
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
									max-width: $branchTileSize;
								}
								
								$style
							</style>
						</template>
					</zero-md>\n";
	return $objectContent;
}


function renderVideoObject($id, $objectId, $objectPosition, $lenghtWidth, $object) {

    $videoId = $object["objectName"];

    if (!preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
        return "";
    }

    $videoUrl = "https://www.youtube-nocookie.com/embed/" . $videoId;

	$fullscreenAttribute = "";
    if ($object["allowFullscreen"] === "allow") {
		$fullscreenAttribute = "allowfullscreen";
	}

    $objectContent = "
        <div id='$objectId'
             class='object video'
             data-object-id='$id'
             style='$objectPosition; $lenghtWidth: auto'>

            <iframe
                src='$videoUrl'
                title='YouTube video player'
                loading='lazy'
                referrerpolicy='strict-origin-when-cross-origin'
                allow='encrypted-media; picture-in-picture'
                $fullscreenAttribute>
            </iframe>

        </div>\n";

    return $objectContent;
}


function renderLinks($tile, $tileId) {

	$tileLinks = "";
	foreach ($tile["links"] as $linkIndex => $linkWrapper) {
        foreach ($linkWrapper as $id => $link) {

			if (isset($link['linkContent'])) {
				$linkContent = $link['linkContent'];
			} else {
				return;
			}


			$linkIndex += 1001;

			$linkId = "link_" . $id;

			$linkText = $linkContent;
			if (isset($link['linkText'])) {
				$linkText = $link['linkText'];
			}


			// determine link size
			if (isset($link["tileFullscreen"]) && $link["tileFullscreen"] == true) {
				$width = "100%";
				$height = "100%";
				$left = "0";
				$top = "0";
			} else {
				$width = $link["width"] . "%";
				$height = $link["height"] . "%";
				$left = $link["left"] . "%";
				$top = $link["top"] . "%";
			}


			$linkPosition = "width: $width; height: $height; left: $left; top: $top; z-index: $linkIndex;";

			if ($link["linkType"] == "url") {
				$linkTarget = "_self";
				if (isset($link['linkTarget'])) {
					$linkTarget = $link['linkTarget'];
				}

				$tileLinks .= "<a id='$linkId' class='link' data-link-id='$id' href='$linkContent' target='$linkTarget' style='$linkPosition'>$linkText</a>";
			}
			if ($link["linkType"] == "tel") {
				$tileLinks .= "<a id='$linkId' class='link' data-link-id='$id' href='tel:$linkContent' style='$linkPosition'>$linkText</a>";
			}
			if ($link["linkType"] == "mailto") {
				$tileLinks .= "<a id='$linkId' class='link' data-link-id='$id' href='mailto:$linkContent' style='$linkPosition'>$linkText</a>";
			}
			if ($link["linkType"] == "branch") {
				$tileLinks .= "<button id='$linkId' class='link branch-button' data-link-id='$id' data-branch='$linkContent' style='$linkPosition'>$linkText</button>";
			}
		}
		
	}
	return $tileLinks;
}