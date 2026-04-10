<?php
require_once __DIR__ . '/../../front-controller.php';

function getStoryData($storyId)  {
    $jsonFilePath = APP_ROOT . "/data/" . $storyId . "/story_data.json";
	
	if (file_exists($jsonFilePath)) {
		return json_decode(file_get_contents($jsonFilePath), true);
	} else {
		return false;
	}
}

