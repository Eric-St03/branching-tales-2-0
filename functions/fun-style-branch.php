<?php
header('Content-Type: text/html; charset=utf-8');

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);

$storyId = isset($input['storyId']) ? $input['storyId'] : '';
$branchId = isset($input['branchId']) ? $input['branchId'] : '';

include_once "../functions/fun-get-story-data.php";
include_once "../functions/fun-display-tile.php";

// get the story data from the json file
$storyData = getStoryData($storyId);

if ($storyData) {

	$branchStyle = "";
	
	// get the tiles of the current branch
	foreach ($storyData['branches'] as $branches) {
		if (isset($branches[$branchId])) {
			
			// get branch orientation
			if (isset($branches[$branchId]["branchOrientation"]) && $branches[$branchId]["branchOrientation"] == "horizontal") {
				$branchOrientation = "row";
				$tileSizeDimention = "height";
			} else {
				$branchOrientation = "column";
				$tileSizeDimention = "width";
			}

			// get branch width or height for tiles
			if (isset($branches[$branchId]["branchFullscreen"]) && $branches[$branchId]["branchFullscreen"] == true) {
				$tileSize = "100%";
			} else if (isset($branches[$branchId]["branchTileSize"])) {
				$tileSize = $branches[$branchId]["branchTileSize"] . "px";
			}

			// get background color
			if (isset($branches[$branchId]["branchTileSize"])) {
				$backgroundColor = $branches[$branchId]["branchBackground"];
			} else {
				$backgroundColor = "#000000";
			}

			// add styling to main#branch-container
			$branchStyle .= "#branch-container {
				flex-direction: $branchOrientation;
				background: $backgroundColor;
			}";

			// add general styling to tiles
			$branchStyle .= ".tile {
				$tileSizeDimention: $tileSize;
			}";
			
			break; 
		}
	}

} else {
	$branchStyle = "";
}



// return the assembled branch content
echo $branchStyle;
