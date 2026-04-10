<?php

function renderBranch($branch, $storyId) {
    $branchId = $branch['id'] ?? '';

    $branchClass = "";
    if (getBranchOrientation($branch) == "row") {
        $branchClass = "horizontal-scroll";
    }

    $html = "<div id='branch_$branchId' class='branch-container $branchClass'>";

    foreach ($branch['tiles'] as $tileWrapper) {
        foreach ($tileWrapper as $tileId => $tile) {
            $html .= renderTile($tile, $tileId, $storyId, $branch);
        }
    }

    $html .= "</div>";

    return $html;
}