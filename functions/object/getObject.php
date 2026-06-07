<?php

function &getObject(&$tileData, $objectId) {
    foreach ($tileData['objects'] as &$objects) {
		if (isset($objects[$objectId])) {
            return $objects[$objectId];
        }
    }
    return null;
}

function &getLink(&$tileData, $linkId) {
    foreach ($tileData['links'] as &$links) {
		if (isset($links[$linkId])) {
            return $links[$linkId];
        }
    }
    return null;
}