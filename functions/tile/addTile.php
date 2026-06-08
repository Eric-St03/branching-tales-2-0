<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/branch/getBranch.php";
require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/story/saveStoryData.php";
require_once APP_ROOT . "/functions/object/uploadObject.php";
require_once APP_ROOT . "/functions/object/saveMarkdownObject.php";


function addTile($storyId, $branchId, $position, $tileType, $tileContent) {
    $storyData = getStoryData($storyId);

    $branch = &getBranch($storyData, $branchId);

    $createdTileIds = [];

    // blank tile
    if ($tileType === "blank") {

        $tileId = generateId();

        $newTile = [
            $tileId => [
                "tileName" => "blank-" . $tileId,
                "tileContainer" => "branch",
                "tileType" => "blank",
                "tileAspectRatio" => $tileContent["aspectRatio"],
                "objects" => [],
                "links" => []
            ]
        ];

        array_splice($branch["tiles"], $position, 0, [$newTile]);

        $createdTileIds[] = $tileId;
    }

    // text tile
    if ($tileType === "text") {

        $tileId = generateId();
        $objectId = generateId();

        $object = saveMarkdownObject(
            $storyId,
            $objectId,
            $tileContent["markdown"]
        );



        $newTile = [
            $tileId => [
                "tileName" => "text-" . $tileId,
                "tileContainer" => "branch",
                "tileType" => "text",
                "tileAspectRatio" => "auto",
                "objects" => [
                    [
                        $objectId => [
                            "objectName" => $object["objectName"],
                            "objectType" => "text",
                            "objectIndex" => 1,
                            "tileFullscreen" => true,
                            "size" => 100,
                            "left" => 0,
                            "top" => 0
                        ]
                    ]
                ],
                "links" => []
            ]
        ];

        array_splice($branch["tiles"], $position, 0, [$newTile]);

        $createdTileIds[] = $tileId;
    }

    // canvas tile
    if ($tileType === "canvas") {
    
        $uploadedObjects = uploadObjects(
            $storyId,
            normalizeFilesArray($_FILES["files"])
        );
    
        foreach ($uploadedObjects as $uploadedObject) {
            
            foreach ($uploadedObject as $object) {
    
                $tileId = generateId();
                $objectId = generateId();
    
                $newTile = [
                    $tileId => [
                        "tileName" => "canvas-" . $tileId,
                        "tileContainer" => "branch",
                        "tileType" => "canvas",
                        "tileAspectRatio" => "auto",
                        "objects" => [
                            [
                                $objectId => [
                                    "objectName" => $object["objectName"],
                                    "objectType" => $object["objectType"],
                                    "objectIndex" => 1,
                                    "tileFullscreen" => true,
                                    "size" => 100,
                                    "left" => 0,
                                    "top" => 0
                                ]
                            ]
                        ],
                        "links" => []
                    ]
                ];

                if ($object["objectType"] === "animation") {
                    $newTile[$tileId]["objects"][0][$objectId]["playmode"] = "visible";
                }
    
                array_splice($branch["tiles"], $position, 0, [$newTile]);
    
                $position++;
    
                $createdTileIds[] = $tileId;
            }
        }
    }    

    saveStoryData($storyId, $storyData);

    return [
        "success" => true,
        "tileIds" => $createdTileIds
    ];
}
