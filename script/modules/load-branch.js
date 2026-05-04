import { state } from "./state.js";
import { setupVisible, setupClick } from "./lottie-playmode.js";
import { setTiles, updateTileUI } from "./tiles.js";
import { selectDefaultCursor } from "./edit.js";

let controller = null;

export async function loadBranch(storyId, branchId) {
    
    if (controller) controller.abort();
    controller = new AbortController();

    const container = document.getElementById('story-container');
    container.innerHTML = '<div>Loading…</div>';

    try {
        const [branchRes, styleRes] = await Promise.all([
            fetch('api/branch/assemble.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ storyId, branchId }),
                signal: controller.signal
            }),
            fetch('api/branch/style.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ storyId, branchId }),
                signal: controller.signal
            })
        ]);

        if (!branchRes.ok || !styleRes.ok) throw new Error('Network error');

        const html = await branchRes.text();
        const styles = await styleRes.text();

        document.querySelectorAll('[id^="branch-styles-"]').forEach(el => el.remove());

        const styleEl = document.createElement('style');
        styleEl.textContent = styles;
        styleEl.id = 'branch-styles-' + branchId;
        document.head.appendChild(styleEl);


        // Insert content into page
        container.innerHTML = html;
        
        initInsertedLotties(container);

        if (typeof initBranch === 'function') initBranch(container);

    } catch (err) {
        if (err.name !== 'AbortError') {
            container.innerHTML = '<div style="color:red">Load failed</div>';
        }
    }

    // Update Tile Counter
    const branchContainer = container.querySelector(".branch-container");

    setTiles(branchContainer);
    updateTileUI();

    // add a horizontal class for editor ui changes
    const branchEl = document.getElementById('branch_' + branchId);
    const main = document.querySelector('main');

    const isHorizontal = branchEl?.classList.contains('horizontal-scroll');

    if (main) {
        main.classList.toggle('horizontal', !!isHorizontal);
    }

    // Scrollcontainer horizontal scrooll + tile update
    const scrollContainer = container.querySelector(".branch-container");

    if (scrollContainer) {

        function onScrollUpdate() {
            requestAnimationFrame(() => {
                updateTileUI(scrollContainer || document.body);
            });
        }

        if (scrollContainer?.classList.contains("horizontal-scroll")) {

            scrollContainer.addEventListener("scroll", onScrollUpdate);

            scrollContainer.addEventListener("wheel", (evt) => {
                evt.preventDefault();

                const delta = Math.abs(evt.deltaX) > 0
                    ? evt.deltaX
                    : evt.deltaY;

                scrollContainer.scrollLeft += delta;
            }, { passive: false });
        } else {
            window.addEventListener("scroll", onScrollUpdate);
        }
    }
    window.dispatchEvent(new CustomEvent('app-branch-ready', { detail: { branchId } }));
}


function initInsertedLotties(container) {
    container.querySelectorAll('[data-animation-path]').forEach(el => {
        const path = el.dataset.animationPath;
        const playmode = el.dataset.animationPlaymode || 'autoplay';

        if (!el.clientWidth || !el.clientHeight) {
            el.style.height = el.style.height || '300px';
        }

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


export function reloadBranch() {
	
	loadBranch(state.storyId, state.branchId).then(() => {
		
		if (state.activeTool == "cursor" || state.activeTool == null) {
			selectDefaultCursor();
		}
	});
  
}