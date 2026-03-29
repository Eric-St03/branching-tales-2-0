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
			
			// test styling
			$branchStyle .= "#branch-container{background:#2277dd;} .tile {width: 960px;}";
			
			break; 
		}
	}

} else {
	$branchStyle = "";
}



// return the assembled branch content
echo $branchStyle;
