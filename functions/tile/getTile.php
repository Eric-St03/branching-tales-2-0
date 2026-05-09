<?php

function &getTile(&$branchData, $tileId) {
    foreach ($branchData['tiles'] as &$tile) {
        if (isset($tile[$tileId])) {
            return $tile[$tileId];
        }
    }
    return null;
}