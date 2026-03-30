<?php

// get branch orientation
function getBranchOrientation($branch) {
	if (isset($branch["branchOrientation"]) && $branch["branchOrientation"] == "horizontal") {
		$branchOrientation = "row";
	} else {
		$branchOrientation = "column";
	}
	return $branchOrientation;
}

function getTileSizeDimention($branch) {
	if (getBranchOrientation($branch) == "row") {
		$tileSizeDimention = "height";
	} else {
		$tileSizeDimention = "width";
	}
	return $tileSizeDimention;
}

function getHorizontalObjectSizing($branch) {
	if (getBranchOrientation($branch) == "row") {
		$horizontalObjectSizing = "max-height: 100vh; width: auto !important;";
	} else {
		$horizontalObjectSizing = "";
	}
	return $horizontalObjectSizing;
}

// get branch width or height for tiles
function getTileSize($branch) {
	if (isset($branch["branchFullscreen"]) && $branch["branchFullscreen"] == true) {
		$tileSize = "100%";
	} else if (isset($branch["branchTileSize"])) {
		$tileSize = $branch["branchTileSize"] . "px";
	}
	return $tileSize;
}

// get background color
function getBranchBackground($branch) {
	if (isset($branch["branchBackground"])) {
		$backgroundColor = $branch["branchBackground"];
	} else {
		$backgroundColor = "#ffffff";
	}
	return $backgroundColor;
}


