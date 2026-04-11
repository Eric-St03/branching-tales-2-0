<?php

function getBranchList($storyData) {

    $branches = [];

    foreach ($storyData['branches'] as $group) {
        foreach ($group as $branchId => $branch) {
            $branches[] = $branchId;
        }
    }

    return $branches;
}