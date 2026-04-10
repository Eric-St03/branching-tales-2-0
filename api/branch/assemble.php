<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../../front-controller.php';

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);

$storyId = isset($input['storyId']) ? $input['storyId'] : '';
$branchId = isset($input['branchId']) ? $input['branchId'] : '';

include_once  APP_ROOT . "/functions/story/getStoryData.php";
include_once  APP_ROOT . "/functions/ui/displayTile.php";

// get the story data from the json file
$storyData = getStoryData($storyId);

if ($storyData) {

	$branchContent = "";
	
	// get the tiles of the current branch
	foreach ($storyData['branches'] as $branches) {
		if (isset($branches[$branchId])) {
			// give branch with horizontal scroll set class for js to change scroll directoin
			$branchClass = "";
			if (getBranchOrientation($branches[$branchId]) == "row") {
				$branchClass = "horizontal-scroll";
			}
			$branchContent = "<div id='branch_$branchId' class='branch-container $branchClass'>";
			
			$tiles = $branches[$branchId]['tiles'];
			
			foreach ($tiles as $tileWrapper) {
				foreach ($tileWrapper as $tileId => $tile) {
					
					$branchContent .= displayTile($tile, $tileId, $storyId, $branches[$branchId]);
				}
			}
			
			$branchContent .= "</div>";
			break; 
		}
	}

} else {
	$branchContent = "<div class='error'><h2>404</h2><p>No story found with this ID.</p></div>";
}



// return the assembled branch content
echo $branchContent;
