<?php
require_once 'front-controller.php';

include_once APP_ROOT . "/functions/fun-get-story-infos.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Story Viewer</title>
	<?php 
	
		include "include/inc-head.php";

		// get and validate story id
		$rawStoryId = isset($_GET['story']) ? trim($_GET['story']) : '';
		if (preg_match('/^[0-9a-f]{8,13}$/i', $rawStoryId)) {
			$storyId = strtolower($rawStoryId);
		} else {
			echo "No story selected.";
		}

		// get and validate branch id
		$rawBranchId = isset($_GET['branch']) ? trim($_GET['branch']) : '';
		if (preg_match('/^[0-9]+$/', $rawBranchId)) {
			$branchId = $rawBranchId;
		} else {
			$branchId = 1;
		}

		$storyName = getStoryName($storyId);
		
	?>

	<link rel="stylesheet" href="css/viewer.css">

</head>
<body>

	<header>
		<div class="logo">
			<img src="media/favicon.svg" alt="Logo Branching Tales">
			<h1>Branching Tales</h1>
		</div>
		<button data-action="preview">Preview <img src="media/eye.svg" alt="Preview Story"></button>
		<button>Export <img src="media/download.svg" alt="Export Story"></button>
		<button>Close <img src="media/x.svg" alt="Close Story"></button>
	</header>



	<main class="workspace">

		<dialog class="modal" id="modal-large"></dialog>

		<dialog class="modal" id="modal-small">
			<h2>Story</h2><button id="button-settings" command="close()" commandfor="modal-large" autofocus><img src="media/x.svg" alt="Close Settings"></button>
		</dialog>

		<section class="branch-navigation">
			<h2 class="story-name"><?= $storyName ?></h2>
			<nav>
				<button id="button-settings" data-action="openSettings"><img src="media/settings.svg" alt="Settings"></button>
				<button data-action="previousBranch"><img src="media/arrow-left.svg" alt="Previous Branch"></button>
				<button popovertarget="branch-dropdown" id="branch-name-container">
					<h3 id="current-branch-name">Branch</h3>
					<img src="media/arrow-down.svg" alt="Dropdown branches">
				</button>

				<div popover id="branch-dropdown">
					<input type="text" placeholder="Search.." id="filter-search">
					<div id="branch-list"></div>
				</div>
				<button data-action="nextBranch"><img src="media/arrow-right.svg" alt="Next Branch"></button>
				<button data-action="addBranch" id="button-new-branch"><img src="media/plus.svg" alt="New Branch"></button>
			</nav>
		</section>
		
		<aside class="tools">
			<div class="button-container">
				<button data-action="setToolCursor" class="tool active-tool"><img src="media/cursor-select.svg" alt="Select Tool"></button>
				<hr>
				<button data-action="setToolImage" class="tool"><img src="media/image.svg" alt="Image Tool"></button>
				<button data-action="setToolText" class="tool"><img src="media/text.svg" alt="Text Tool"></button>
				<button data-action="setToolVideo" class="tool"><img src="media/video.svg" alt="Video Tool"></button>
				<button data-action="setToolAudio" class="tool"><img src="media/audio.svg" alt="Audio Tool"></button>
				<button data-action="setToolLink" class="tool"><img src="media/link.svg" alt="Link Tool"></button>
				<hr>
				<button data-action="setToolCanvasTile" class="tool"><img src="media/image-block.svg" alt="Add Canvas Tile"></button>
				<button data-action="setToolTextTile" class="tool"><img src="media/text-block.svg" alt="Add Text Tile"></button>
				<button data-action="setToolBlankTile" class="tool"><img src="media/blank-block.svg" alt="Add Blank Tile"></button>
			</div>
		</aside>
		
        <article id="story-container"></article>
		
		<aside class="scroll-navigation">
			<div class="button-container">
				<button data-action="scrollToStartTile"><img class="button-start" src="media/arrow-to-top.svg" alt="scroll to top"></button>
				<button data-action="scrollToPreviousTile"><img class="button-start" src="media/arrow-up.svg" alt="scroll one tile up"></button>
				<span class="tile-nr">1</span>
				<button data-action="scrollToNextTile"><img class="button-end" src="media/arrow-down.svg" alt="scroll one tile down"></button>
				<button data-action="scrollToEndTile"><img class="button-end" src="media/arrow-to-bottom.svg" alt="scroll to bottom"></button>
			</div>
		</aside>

    </main>

	<?php 
        include "include/inc-footer.php"; 
	?>

	<script>
		window.storyId = "<?= $storyId ?>";
		window.branchId = "<?= $branchId ?>";
	</script>

	<script type="module" src="script/editor.js"></script>
</body>
</html>
