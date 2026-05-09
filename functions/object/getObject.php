<?php

function &getObject(&$tileData, $objectName) {
    foreach ($tileData['objects'] as &$object) {
        if ($object["objectName"] == $objectName) {
            return $object;
        }
    }
    return null;
}