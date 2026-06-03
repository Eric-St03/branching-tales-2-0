import { dispatch } from "./dispatch.js";
import { state } from "./state.js";
import { enableTileInsertMode } from "./edit.js";

let tiles = [];
let container = null;

export function setTiles(newContainer) {
    container = newContainer;
    tiles = Array.from(container.querySelectorAll("[data-tile-id]"));

    if (tiles.length == 0) {
        createTilePlaceholder();
    }

}

export async function createTile(tileType) {

	const formData = await getTileContent(tileType);

	formData.append("type", "ADD_TILE");

	formData.append("storyId", state.storyId);
	formData.append("branchId", state.branchId);
	formData.append("position", state.newTilePosition);
	formData.append("tileType", tileType);

	const result = await dispatch(formData);

	if (!result || !result.success) return;

	const tileIds = result.tileIds || [];

	const renderedTiles = await Promise.all(
		tileIds.map(tileId =>
			fetch("api/tile/render.php", {
				method: "POST",
				headers: {
					"Content-Type": "application/json"
				},
				body: JSON.stringify({
					storyId: state.storyId,
					branchId: state.branchId,
					tileId
				})
			}).then(res => res.text())
		)
	);

	renderedTiles.forEach((html, i) => {
		insertTileIntoDOM(
			state.newTilePosition + i,
			html,
			false
		);
	});
	
	const container = document.querySelector(".branch-container");
	refreshTiles(container);
	enableTileInsertMode(state.activeTool);
}


function getTileContent(tileType) {

    const formData = new FormData();

    switch (tileType) {

        case "blank":

            formData.append(
                "aspectRatio",
                document.getElementById("aspect-ratio-width").value
                + " / " +
                document.getElementById("aspect-ratio-height").value
            );

            break;

        case "text":

            formData.append(
                "markdown",
                document.getElementById("text-tile-content").value
            );

            break;

        case "canvas":

            const files = Array.from(document.getElementById("canvas-file").files);

            files.forEach(file => {
            formData.append("files[]", file);
            });
    }

    return formData;
}

function insertTileIntoDOM(position, html, refresh = true) {
    const container = document.querySelector(".branch-container");
    if (!container) return;

    const tiles = container.querySelectorAll(".tile");

    const wrapper = document.createElement("div");
    wrapper.innerHTML = html;
    const newTile = wrapper.firstElementChild;

    if (!newTile) return;

    if (position >= tiles.length) {
    container.appendChild(newTile);
    } else {
    tiles[position].before(newTile);
    }

    if (refresh) {
        refreshTiles(container);
        enableTileInsertMode(state.activeTool);
    }
}


export async function moveTile(el, direction) {

    const tileId = el.closest('[data-tile-id]').dataset.tileId;
    const branch = document.querySelector(".branch-container");
    const tile = branch.querySelector('[data-tile-id="' + tileId + '"]');


    const result = await dispatch({
        type: "MOVE_TILE",
        payload: {
            storyId: state.storyId,
            branchId: state.branchId,
            tileId: tileId,
            direction: direction
        }
    });

    if (!result || !result.success) return;

    const container = tile.parentElement;


    const tiles = [...container.querySelectorAll('.tile')];

    const index = tiles.indexOf(tile);
    
    if (index === -1) return;
    if (direction === "up" && index > 0) {
        const previousTile = tiles[index - 1];

        container.insertBefore(tile, previousTile);
    }	


    if (direction === "down" && index < tiles.length - 1) {
        const nextTile = tiles[index + 1];

        container.insertBefore(nextTile, tile);
    }


}

export async function deleteTile(el) {

    const tileId = el.closest('[data-tile-id]').dataset.tileId;
    const branch = document.querySelector(".branch-container");
    const tile = branch.querySelector('[data-tile-id="' + tileId + '"]');

    if (!confirm("Delete this tile?")) return;

    const result = await dispatch({
        type: "DELETE_TILE",
        payload: {
            storyId: state.storyId,
            branchId: state.branchId,
            tileId: tileId
        }
    });

    if (!result || !result.success) return;

    tile.remove();
    if (result.lastTile) {
        createTilePlaceholder();
    }

}


export function createTilePlaceholder() {
    const placeholder = document.createElement("div");
    placeholder.className = "tile-placeholder";
    placeholder.textContent = "Add your first tile";
    
    container.appendChild(placeholder);
}


export function getCurrentTileIndex() {
    if (!tiles.length || !container) return 0;

    const isHorizontal = container.classList.contains("horizontal-scroll");

    const viewportCenter = isHorizontal
        ? window.innerWidth / 2
        : window.innerHeight / 2;

    let closestIndex = 0;
    let closestDistance = Infinity;

    tiles.forEach((tile, index) => {
        const rect = tile.getBoundingClientRect();

        const tileCenter = isHorizontal
            ? rect.left + rect.width / 2
            : rect.top + rect.height / 2;

        const distance = Math.abs(viewportCenter - tileCenter);

        if (distance < closestDistance) {
            closestDistance = distance;
            closestIndex = index;
        }
    });

    return closestIndex;
}

export function updateTileUI() {
    if (!container) return;

    const total = tiles.length;
    const current = getCurrentTileIndex() + 1;

    const el = document.querySelector(".tile-nr");
    if (el) el.textContent = `${current}`;
}


// scroll to tile functions
function scrollToTile(index) {
    if (!container) return;

    const tile = tiles[index];
    if (!tile) return;

    const isHorizontal = container.classList.contains("horizontal-scroll");

    if (isHorizontal) {
        container.scrollTo({
            left: tile.offsetLeft,
            behavior: "smooth"
        });
    } else {
        window.scrollTo({
            top: tile.offsetTop,
            behavior: "smooth"
        });
    }
}

export function scrollToStartTile() {
    scrollToTile(0);
}

export function scrollToEndTile() {
    scrollToTile(tiles.length - 1);
}

export function scrollToNextTile() {
    const current = getCurrentTileIndex();
    scrollToTile(Math.min(current + 1, tiles.length - 1));
}

export function scrollToPreviousTile() {
    const current = getCurrentTileIndex();
    scrollToTile(Math.max(current - 1, 0));
}

export function refreshTiles(container) {
    setTiles(container);
    updateTileUI(container);
  }