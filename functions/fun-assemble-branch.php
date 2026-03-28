<?php
header('Content-Type: text/html; charset=utf-8');

// decode JSON body from ajax request
$input = json_decode(file_get_contents('php://input'), true);

$storyId = isset($input['storyId']) ? $input['storyId'] : '';
$branchId = isset($input['branchId']) ? $input['branchId'] : '';

include_once "../functions/fun-get-story-data.php";

$storyData = getStoryData($storyId);

if ($storyData) {
		$branchContent = '
			<div class="branch-inner">
				<h2>Test Element</h2>
				<p>I can display html content on the viewer page from the branch assembler.</p>
			</div>
		';
} else {
	$branchContent = "<div class='error'><h2>404</h2><p>No story found with this ID.</p></div>";
}



// return the assembled branch content
echo $branchContent;
