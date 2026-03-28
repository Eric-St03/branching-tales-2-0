<?php
header('Content-Type: text/html; charset=utf-8');

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);

$storyId = isset($input['storyId']) ? $input['storyId'] : '';
$branchId = isset($input['branchId']) ? $input['branchId'] : '';

// get the story data from the json file
include_once "../functions/fun-get-story-data.php";

$storyData = getStoryData($storyId);

if ($storyData) {
	
	$branchContent = "";
	
	// get the tiles of the current branch
	foreach ($storyData['branches'] as $branches) {
		if (isset($branches[$branchId])) {
			$tiles = $branches[$branchId]['tiles'];
			

			foreach ($tiles as $tileWrapper) {
				foreach ($tileWrapper as $tileId => $tile) {
					
					$branchContent .= "<div class='tile'>";
						// test if tiles get found
						$branchContent .= "<p>" . $tile["tileName"] . "</p>";

					$branchContent .= "</div>";
				}
			}
			
			break; 
		}
	}

} else {
	$branchContent = "<div class='error'><h2>404</h2><p>No story found with this ID.</p></div>";
}



// return the assembled branch content
echo $branchContent;
