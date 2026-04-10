<?php

function getBranchList($storyData) {

    $branches = [];

    foreach ($storyData['branches'] as $group) {
        foreach ($group as $branchId => $branch) {
            $branches[] = (int)$branchId;
        }
    }

    sort($branches);

    return $branches;
}