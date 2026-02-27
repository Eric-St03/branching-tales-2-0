<?php

$branchList = [];
$branchNameList = [];


// Extract branches and branch names
foreach ($existingData['branches'] as $branchListItems) {
    $branchListId = key($branchListItems);
    $branchData = reset($branchListItems);
    $branchList[] = $branchListId;
    $branchNameList[] = $branchData['branchName'];
}

?>