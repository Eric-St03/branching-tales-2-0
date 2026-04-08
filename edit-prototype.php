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
		
	?>

	<link rel="stylesheet" href="css/viewer.css">

</head>
<body>

	<header>
		<div class="logo">
			<img src="media/favicon.svg" alt="Logo Branching Tales">
			<h1>Branching Tales</h1>
		</div>
		<button>Preview <img src="media/eye.svg" alt="Preview Story"></button>
		<button>Export <img src="media/download.svg" alt="Export Story"></button>
		<button>Close <img src="media/x.svg" alt="Close Story"></button>
	</header>

	<main class="workspace">

		<section class="branch-navigation">
			<h2>Story Title/Name</h2>
			<nav>
				<button id="button-settings"><img src="media/settings.svg" alt="Settings"></button>
				<button><img src="media/arrow-left.svg" alt="Previous Branch"></button>
				<div id="branch-dropdown">
					<h3>Branch Name <img src="media/arrow-down.svg" alt="Dropdown branches"></h3>
				</div>
				<button><img src="media/arrow-right.svg" alt="Next Branch"></button>
				<button id="button-new-branch"><img src="media/plus.svg" alt="New Branch"></button>
			</nav>
		</section>
		
		<aside class="tools">
			<div>
				<button><img src="media/cursor-select.svg" alt="Select Tool"></button>
				<button><img src="media/image.svg" alt="Image Tool"></button>
				<button><img src="media/text.svg" alt="Text Tool"></button>
				<button><img src="media/video.svg" alt="Video Tool"></button>
				<button><img src="media/audio.svg" alt="Audio Tool"></button>
			</div>
		</aside>

        <article id="story-container"></article>

		<aside class="scroll-navigation">
			<div>
				<button><img src="media/arrow-up.svg" alt="scroll to top"></button>
				<div class="branch-preview"></div>
				<button><img src="media/arrow-down.svg" alt="scroll to bottom"></button>
			</div>
		</aside>

		<section class="new-tiles">
			<span>Add new Tile:</span>
			<div>
				<button>Canvas</button>
				<button>Text</button>
				<button>Blank</button>
			</div>
		</section>

    </main>

	<?php 
        include "include/inc-footer.php"; 
	?>

	<script>

		// display branch via ajax request
		let controller = null;

		async function loadBranch(storyId, branchId) {
			
			if (controller) controller.abort();
			controller = new AbortController();

			const container = document.getElementById('story-container');
			container.innerHTML = '<div>Loading…</div>';

			try {
				const [branchRes, styleRes] = await Promise.all([
					fetch('functions/fun-assemble-branch.php', {
						method: 'POST',
						headers: {'Content-Type': 'application/json'},
						body: JSON.stringify({ storyId: storyId, branchId: branchId }),
						signal: controller.signal
					}),
					fetch('functions/fun-style-branch.php', {
						method: 'POST',
						headers: {'Content-Type': 'application/json'},
						body: JSON.stringify({ storyId: storyId, branchId: branchId }),
						signal: controller.signal
					})
				]);

				if (!branchRes.ok || !styleRes.ok) throw new Error('Network error');

				const html = await branchRes.text();
				const styles = await styleRes.text();

				// Remove old branch styles and insert new ones
				document.querySelectorAll('[id^="branch-styles-"]').forEach(el => el.remove());
				const styleEl = document.createElement('style');
				styleEl.textContent = styles;
				styleEl.id = 'branch-styles-' + branchId;
				document.head.appendChild(styleEl);

				// Insert branch HTML
				container.innerHTML = html;
				
				initInsertedLotties(container);
				if (typeof initBranch === 'function') initBranch(container);
			} catch (err) {
				if (err.name !== 'AbortError') container.innerHTML = '<div style="color:red">Load failed</div>';
			}

			const branchEl = document.getElementById('branch_<?= $branchId ?>');
			if (branchEl && branchEl.classList.contains('horizontal-scroll')) {
				document.querySelector('main')?.classList.add('horizontal');
			}


			// enable horizontal scrolling
			const scrollContainer = document.querySelector(".horizontal-scroll");
			if (scrollContainer) {
				scrollContainer.addEventListener("wheel", (evt) => {
					evt.preventDefault();
					const horiz = Math.abs(evt.deltaX) > 0 ? evt.deltaX : evt.deltaY;
					scrollContainer.scrollLeft += horiz;
				}, { passive: false });
			}
		}

		// Helper function to init all animations in a container
		function initInsertedLotties(container) {
			container.querySelectorAll('[data-animation-path]').forEach(el => {
				const path = el.dataset.animationPath;
				const playmode = el.dataset.animationPlaymode || 'autoplay';

				if (!el.clientWidth || !el.clientHeight) el.style.height = el.style.height || '300px';

				const anim = bodymovin.loadAnimation({
					container: el,
					path,
					renderer: 'svg',
					loop: true,
					autoplay: playmode === 'autoplay'
				});

				if (playmode === 'visible') setupVisible(anim);
				if (playmode === 'click') setupClick(anim);
			});
		}

		// Initial load
		loadBranch("<?= $storyId ?>", "<?= $branchId ?>");



		// load new branch after button click
		document.addEventListener('click', e => {
			const link = e.target.closest('.link[data-branch]');
			if (!link) return;

			const branchId = link.dataset.branch;

			// Update URL without reload
			const url = new URL(window.location);
			url.searchParams.set('branch', branchId);
			history.pushState({ branchId }, '', url);

			// Load the new branch
			loadBranch("<?= $storyId ?>", branchId);
		});

		// Handle browser back/forward
		window.addEventListener('popstate', e => {
			const branchId = e.state?.branchId ?? new URL(window.location).searchParams.get('branch');
			if (branchId) loadBranch("<?= $storyId ?>", branchId);
		});



		// controll playmode with lottie animation
        function setupVisible(animation) {
            const container = animation.wrapper;

            const observer = new IntersectionObserver(
                (entries) => {
                entries.forEach(entry => {
                    const elementHeight = entry.boundingClientRect.height;
                    const visibleHeight = Math.min(entry.intersectionRect.height, window.innerHeight);
                    const visibleScreenRatio = visibleHeight / window.innerHeight;
                    const elementVisibilityRatio = entry.intersectionRatio;

                    // Play if element is at least 50% visible OR covers 40% of viewport height
                    if (entry.isIntersecting && (elementVisibilityRatio > 0.5 || visibleScreenRatio > 0.4)) {
                    animation.play();
                    } else {
                    animation.pause();
                    }
                });
                },
                { threshold: Array.from({length: 101}, (_, i) => i / 100) }
            );

            observer.observe(container);
        }

        function setupClick(animation) {
            var container = animation.wrapper;
            container.style.cursor = 'pointer';
            container.addEventListener('click', () => {
                if (animation.isPaused) animation.play();
                else animation.pause();
            });
        }
	</script>
</body>
</html>
