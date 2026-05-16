<?php

function &getLink(&$tileData, $linkId) {
    foreach ($tileData['links'] as &$links) {
		if (isset($links[$linkId])) {
            return $links[$linkId];
        }
    }
    return null;
}