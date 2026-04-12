<?php

function &getBranch(&$storyData, $branchId) {
    foreach ($storyData['branches'] as &$branches) {
        if (isset($branches[$branchId])) {
            return $branches[$branchId];
        }
    }
    return null;
}