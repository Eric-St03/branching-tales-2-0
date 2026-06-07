<?php

require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/tile/getTile.php";
require_once APP_ROOT . "/functions/object/getObject.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";


function deleteObject($storyId, $branchId, $tileId, $type, $elementId) {
    $storyData = getStoryData($storyId);
    $branch = &getBranch($storyData, $branchId);
    $tile = &getTile($branch, $tileId);

    $objectDeleted = false;

    if ($type === "object") {
        foreach ($tile['objects'] as $i => $objectWrapper) {
            // Each wrapper is like { "<id>": { ... } }
            if (isset($objectWrapper[$elementId])) {
                $objectData = $objectWrapper[$elementId];
                if (isset($objectData['objectName'])) {
                    $filePath = APP_ROOT . "/data/" . $storyId . "/" . $objectData['objectName'];
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                }

                // remove the wrapper entry (same approach as deleteTile)
                unset($tile['objects'][$i]);

				$tile['objects'] = array_values($tile['objects']);
                $objectDeleted = true;
                break;
            }
        }
    } elseif ($type === "link") {
        foreach ($tile['links'] as $i => $linkWrapper) {    // note 'links'
            if (isset($linkWrapper[$elementId])) {
                unset($tile['links'][$i]);

				$tile['links'] = array_values($tile['links']);
                $objectDeleted = true;
                break;
            }
        }
    }

    if (!$objectDeleted) {
        return [
            'success' => false,
            'error' => 'not_found'
        ];
    }

    $success = saveStoryData($storyId, $storyData);

    return [
        'success' => $success
    ];
}
