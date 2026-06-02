<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";


function deleteTile($storyId, $branchId, $tileId) {
    $storyData = getStoryData($storyId);
    $branch = &getBranch($storyData, $branchId);

	$tileDeleted = false;

    foreach ($branch["tiles"] as $i => $tileWrapper) {

        if (isset($tileWrapper[$tileId])) {

            $tileData = $tileWrapper[$tileId];
			if (isset($tileData["objects"])) {
				foreach ($tileData["objects"] as $obj) {
					if (isset($obj["objectName"])) {
						$filePath = APP_ROOT . "/data/" . $storyId . "/" . $obj["objectName"];
						if (file_exists($filePath)) {
							unlink($filePath);
						}
					}
				}
			}
		
            

            unset($branch["tiles"][$i]);

            $tileDeleted = true;
            break;
        }
    }

    if (!$tileDeleted) {
        return [
            "success" => false,
            "error" => "not_found"
        ];
    }

	// prevent deleting of last branch
	$lastTile = false;
    if (count($branch["tiles"]) < 1) {
        $lastTile = true;
    }

    $success = saveStoryData($storyId, $storyData);

    return [
		"success" => $success,
		"lastTile" => $lastTile
	];
}