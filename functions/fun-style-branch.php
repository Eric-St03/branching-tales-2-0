<?php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/../front-controller.php';

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);

$storyId = isset($input['storyId']) ? $input['storyId'] : '';
$branchId = isset($input['branchId']) ? $input['branchId'] : '';

include_once  APP_ROOT . "/functions/fun-get-story-data.php";
include_once  APP_ROOT . "/functions/fun-display-tile.php";
include_once  APP_ROOT . "/functions/fun-get-story-styles.php";

// get the story data from the json file
$storyData = getStoryData($storyId);

if ($storyData) {

	$branchStyle = "";
	
	// get the tiles of the current branch
	foreach ($storyData['branches'] as $branches) {
		if (isset($branches[$branchId])) {
			
			// get branch orientation
			$branchOrientation = getBranchOrientation($branches[$branchId]);
			$crossWidth = getWidthDimention($branches[$branchId], "crosswise");
			$horizontalObjectSizing = getHorizontalObjectSizing($branches[$branchId]);

			// get branch crossWidth for tiles
			$branchTileSize = getBranchTileSize($branches[$branchId]);

			// get background color
			$backgroundColor = getBranchBackground($branches[$branchId]);

			// add styling to main#branch-container
			$branchStyle .= ".branch-container {
				flex-direction: $branchOrientation;
				background: $backgroundColor;
			}";

			// add general styling/crosswidth to tiles
			$crossWidthType = $crossWidth;
			if (getBranchOrientation($branches[$branchId]) == "column") {
				$crossWidthType = "max-" . $crossWidth;
			}
			$branchStyle .= ".tile {
				$crossWidthType: $branchTileSize;
				$horizontalObjectSizing
			}";
			
			// add object sizing when horizontal
			$branchStyle .= ".object {
				$horizontalObjectSizing
			}";
			
			
			break; 
		}
	}

} else {
	$branchStyle = "";
}



// return the assembled branch content
echo $branchStyle;
