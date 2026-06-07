<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/story/saveStoryData.php";


function deleteBranch($storyId, $branchId) {

    $storyData = getStoryData($storyId);

    // prevent deleting of last branch
    if (count($storyData["branches"]) <= 1) {
        return [
            "success" => false,
            "error" => "last_branch"
        ];
    }

    $branchDeleted = false;

    foreach ($storyData["branches"] as $i => $branchWrapper) {

        if (isset($branchWrapper[$branchId])) {

            $branchData = $branchWrapper[$branchId];

            if (isset($branchData["tiles"])) {
                foreach ($branchData["tiles"] as $tileWrapper) {
                    foreach ($tileWrapper as $tile) {
                        if (isset($tile["objects"])) {
                            foreach ($tile["objects"] as $objectWrapper) {
                                foreach ($objectWrapper as $obj) {
                                    if (isset($obj["objectName"])) {
                                        $filePath = APP_ROOT . "/data/" . $storyId . "/" . $obj["objectName"];
                                        if (file_exists($filePath)) {
                                            unlink($filePath);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            unset($storyData["branches"][$i]);

            $branchDeleted = true;
            break;
        }
    }

    if (!$branchDeleted) {
        return [
            "success" => false,
            "error" => "not_found"
        ];
    }

    //  reindex
    $storyData["branches"] = array_values($storyData["branches"]);

    //  remove links pointing to deleted branch
    foreach ($storyData["branches"] as &$branchWrapper) {
        foreach ($branchWrapper as &$branchData) {

            foreach ($branchData["tiles"] as &$tileWrapper) {
                foreach ($tileWrapper as &$tile) {

                    if (isset($tile["links"])) {
                        foreach ($tile["links"] as $key => $linkWrapper) {
                            foreach ($linkWrapper as $link) {
                                if (
                                    $link["linkType"] === "branch" &&
                                    $link["linkContent"] == $branchId
                                ) {
                                    unset($tile["links"][$key]);
                                }
                            }
                        }

                        // reindex links
                        $tile["links"] = array_values($tile["links"]);
                    }
                }
            }
        }
    }

	// go to another branch after deletion
	if (!empty($storyData["branches"])) {
		$firstBranchWrapper = $storyData["branches"][0];
		$nextBranchId = array_key_first($firstBranchWrapper);
	}

    // save
    $success = saveStoryData($storyId, $storyData);

	return [
		"success" => $success,
		"nextBranchId" => $nextBranchId
	];
}