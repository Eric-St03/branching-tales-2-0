
let tiles = [];
let container = null;

export function setTiles(newContainer) {
    container = newContainer;
    tiles = Array.from(container.querySelectorAll("[data-tile-id]"));

    if (tiles.length == 0) {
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