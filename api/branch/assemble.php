<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../../front-controller.php';

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);

$storyId = $input['storyId'] ?? null;
$branchId = $input['branchId'] ?? null;

// validate
if (!$storyId || !$branchId) {
    http_response_code(400);
    echo "<div class='error'>Invalid request</div>";
    exit;
}

require_once  APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once  APP_ROOT . "/functions/ui/renderTile.php";
require_once APP_ROOT . "/functions/ui/renderBranch.php";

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
					
					$branchContent .= renderTile($tile, $tileId, $storyId, $branches[$branchId]);
				}
			}
			
			$branchContent .= "</div>";
			break; 
		}
	}

} else {
	$branchContent = "<div class='error'><h2>404</h2><p>No story found with this ID.</p></div>";
}

if (!$storyData) {
    echo "<div class='error'><h2>404</h2><p>No story found.</p></div>";
    exit;
}

$branch = getBranch($storyData, $branchId);

if (!$branch) {
    echo "<div class='error'>Branch not found</div>";
    exit;
}

// render
echo renderBranch($branch, $storyId);
