<?php

require_once APP_ROOT . "/functions/ui/getStoryStyles.php";

function renderBranchStyle($branch) {

	$style = "";
		
	// get branch orientation
	$branchOrientation = getBranchOrientation($branch);
	$crossWidth = getWidthDimention($branch, "crosswise");
	$horizontalObjectSizing = getHorizontalObjectSizing($branch);

	// get branch crossWidth for tiles
	$branchTileSize = getBranchTileSize($branch);

	// get background color
	$backgroundColor = getBranchBackground($branch);

	// add styling to main#branch-container
	$style .= ".branch-container {
		flex-direction: $branchOrientation;
		background: $backgroundColor;
	}";

	// add general styling/crosswidth to tiles
	$crossWidthType = $crossWidth;
	if (getBranchOrientation($branch) == "column") {
		$crossWidthType = "max-" . $crossWidth;
	}
	$style .= ".tile {
		$crossWidthType: $branchTileSize;
		$horizontalObjectSizing
	}";
	
	// add object sizing when horizontal
	$style .= ".object {
		$horizontalObjectSizing
	}";
		
    return $style;
}