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

/* function getTileSizeDimention($branch) {
	if (getBranchOrientation($branch) == "row") {
		$tileSizeDimention = "height";
	} else {
		$tileSizeDimention = "width";
	}
	return $tileSizeDimention;
} 
	



			$branchOrientation = getBranchOrientation($branches[$branchId]);
			$tileSizeDimention = getTileSizeDimention($branches[$branchId]);
			$horizontalObjectSizing = getHorizontalObjectSizing($branches[$branchId]);
			
			
			
			
			*/

function getWidthDimention($branch, $direction) {
	if (getBranchOrientation($branch) == "row") {
		if ($direction == "lenghtwise") {
			$widthDimention = "width";
		} else if ($direction == "crosswise") {
			$widthDimention = "height";
		}
	} else {
		if ($direction == "lenghtwise") {
			$widthDimention = "height";
		} else if ($direction == "crosswise") {
			$widthDimention = "width";
		}
	}
	return $widthDimention;
}

function getWidthDimentionUnit($branch) {
	if (getBranchOrientation($branch) == "row") {
		$unit = "vh";
	} else {
		$unit = "%";
	}
	return $unit;
}

// get branch crosswidth
function getBranchTileSize($branch) {
	if (getBranchOrientation($branch) == "row") {
		$tileSize = "100vh;";
	} else {
		if (isset($branch["branchFullscreen"]) && $branch["branchFullscreen"] == true) {
			$tileSize = "100%";
		} else if (isset($branch["branchTileSize"])) {
			$tileSize = $branch["branchTileSize"] . "px";
		}
	}
	return $tileSize;
}

function getHorizontalObjectSizing($branch) {
	if (getBranchOrientation($branch) == "row") {
		$horizontalObjectSizing = "max-height: 100vh; width: auto !important;";
	} else {
		$horizontalObjectSizing = "";
	}
	return $horizontalObjectSizing;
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


function pickContrastColor(string $hex): array {
    $h = ltrim($hex, '#');
    if (strlen($h) === 3) $h = preg_replace('/./', '$0$0', $h);
    $r = hexdec(substr($h,0,2)); $g = hexdec(substr($h,2,2)); $b = hexdec(substr($h,4,2));
    $f = fn($c)=>($c/=255)<=0.03928? $c/12.92 : pow((($c+0.055)/1.055),2.4);
    $L = 0.2126*$f($r)+0.7152*$f($g)+0.0722*$f($b);
    $cW = (1+0.05)/($L+0.05); $cB = ($L+0.05)/(0+0.05);
    $fg = $cW >= $cB ? '#ffffff' : '#000000';
    return ['foreground'=>$fg, 'backgroundType'=>($L>0.5?'light':'dark'), 'contrast'=>round(max($cW,$cB),2)];
}