<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";

function getLinkType($storyId, $link) {
	$storyData = getStoryData($storyId);

	$link = rtrim($link);

	foreach ($storyData['branches'] as &$branches) {
		foreach ($branches as $branchId => $branch) {
			if (strtolower($branch["branchName"]) == strtolower($link)) {
				return ["branch", $branchId];
			}
		}
		
    }

	if (str_contains($link, "mailto:")) {
		return ["mailto"];
	} elseif (str_contains($link, "tel:")) {
		return ["tel"];
	} elseif (filter_var($link, FILTER_VALIDATE_URL) !== false) {
		return ["url"];
	} else {
		return false;
	}
}

