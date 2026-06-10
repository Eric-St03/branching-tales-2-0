<?php

require_once __DIR__ . '/../../front-controller.php';

function deleteDirectory($dir) {

if (!is_dir($dir)) {
	return;
}

foreach (scandir($dir) as $item) {

	if ($item === "." || $item === "..") {
		continue;
	}

	$path = $dir . "/" . $item;

	if (is_dir($path)) {
		deleteDirectory($path);
	} else {
		unlink($path);
	}
}

rmdir($dir);
}