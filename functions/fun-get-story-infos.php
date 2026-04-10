<?php
require_once __DIR__ . '/../front-controller.php';

include_once APP_ROOT . "/functions/story/getStoryData.php";

function getStoryName($storyId) {
	$story = getStoryData($storyId);
	return $story["storyName"];
}