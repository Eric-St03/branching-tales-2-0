<?php
require_once 'front-controller.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Story Viewer</title>
	<?php 
	
		include "include/inc-head.php";
		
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
		<button data-action="exportStory">Export <img src="media/download.svg" alt="Export Story"></button>
		<button data-action="close">Close <img src="media/x.svg" alt="Close Story"></button>
	</header>

	<div id="device-blocker" class="device-blocker">
		<div class="device-blocker-content">
			<h2>Screen too small</h2>
			<p>The comic editor is optimized for desktop browsers and larger screens. Please access it from a computer or resize the window.</p>
		</div>
	</div>

	<main class="workspace">

		<dialog class="modal" id="modal-large"></dialog>

		<dialog class="modal" id="modal-medium"></dialog>

		<dialog class="modal" id="modal-small" closedby="any"></dialog>

		<section class="branch-navigation">
			<h2 class="story-name">Story</h2>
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
				<button data-action="setToolVideo" class="tool deactivated"><img src="media/video.svg" alt="Video Tool"></button>
				<button data-action="setToolAudio" class="tool deactivated"><img src="media/audio.svg" alt="Audio Tool"></button>
				<button data-action="setToolLink" class="tool"><img src="media/link.svg" alt="Link Tool"></button>
				<hr>
				<button data-action="setToolNewTile" class="tool"><img src="media/new-tile.svg" alt="Add New Tile"></button>
			</div>
		</aside>
		
        <article id="story-container"></article>
		
		<aside class="scroll-navigation">
			<div class="button-container">
				<button data-action="scrollToStartTile" class="tool"><img class="button-start" src="media/arrow-to-top.svg" alt="scroll to top"></button>
				<button data-action="scrollToPreviousTile" class="tool"><img class="button-start" src="media/arrow-up.svg" alt="scroll one tile up"></button>
				<span class="tile-nr">1</span>
				<button data-action="scrollToNextTile" class="tool"><img class="button-end" src="media/arrow-down.svg" alt="scroll one tile down"></button>
				<button data-action="scrollToEndTile" class="tool"><img class="button-end" src="media/arrow-to-bottom.svg" alt="scroll to bottom"></button>
			</div>
		</aside>

    </main>

	<?php 
        include "include/inc-footer.php"; 
	?>

	<script type="module" src="script/editor.js"></script>
</body>
</html>
