<?php
require_once __DIR__ . '/../../front-controller.php';

function getStoryListData()  {
    $jsonFilePath = APP_ROOT . "/data/story-list.json";
	
	if (file_exists($jsonFilePath)) {
		return json_decode(file_get_contents($jsonFilePath), true);
	} else {
		return false;
	}
}

