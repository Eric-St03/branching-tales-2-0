<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

function addTile($storyId, $branchId, $position, $tileType) {

    $storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $tileId = generateId();

	$aspectRation = $tileType == "blank" ? "1 / 1" : "auto";

    $newTile = [
        $tileId => [
            "tileName" => "New Tile",
            "tileContainer" => "branch",
            "tileType" => $tileType,
            "tileAspectRatio" => $aspectRation,
            "objects" => [],
            "links" => []
        ]
    ];

    // insert at position
    array_splice($branch["tiles"], $position, 0, [$newTile]);

    saveStoryData($storyId, $storyData);

    return [
        "success" => true,
        "tileId" => $tileId
    ];
}