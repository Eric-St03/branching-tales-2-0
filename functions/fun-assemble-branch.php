<?php
header('Content-Type: text/html; charset=utf-8');

// Decode JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Retrieve validated IDs from previous step (they're already validated)
$storyId = isset($input['storyId']) ? $input['storyId'] : '';
$branchId = isset($input['branchId']) ? $input['branchId'] : '';

// Build branch content — escape IDs when interpolating into HTML
$branchContent = '
  <div class="branch-inner">
    <h2>Test Element</h2>
    <p>I can display html content on the viewer page from the branch assembler.</p>
  </div>
';

// Return the fragment
echo $branchContent;
