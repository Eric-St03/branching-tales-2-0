<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";
require_once APP_ROOT . "/functions/object/getLink.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";

function moveTile($storyId, $branchId, $tileId, $direction) {
    $storyData = getStoryData($storyId);
    $branch = &getBranch($storyData, $branchId);

    $tileKey = (string)$tileId;

    $keys = array_map(function($item) {
        return (string) array_keys($item)[0];
    }, $branch['tiles']);

    $index = array_search($tileKey, $keys, true);
    if ($index === false) return false;

    if ($direction === 'up') {
        if ($index === 0) return false;
        $swapWith = $index - 1;
    } elseif ($direction === 'down') {
        if ($index === count($keys) - 1) return false;
        $swapWith = $index + 1;
    } else {
        return false;
    }

    $tiles = $branch['tiles'];
    $tmp = $tiles[$swapWith];
    $tiles[$swapWith] = $tiles[$index];
    $tiles[$index] = $tmp;

    $branch['tiles'] = $tiles;

    $success = saveStoryData($storyId, $storyData);

    return ["success" => $success];
}
