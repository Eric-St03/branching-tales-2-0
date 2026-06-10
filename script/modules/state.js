export const state = {
  storyId: null,
  branchId: null,

  activeTool: null,
  selectedObject: null,
  newTilePosition: null,

  async init() {
    const url = new URL(window.location);

    this.storyId = url.searchParams.get("story");
	if (url.searchParams.get("branch")) {
		this.branchId = url.searchParams.get("branch")
	} else {
		const data = await getStoryData(this.storyId)
		this.setBranch(Object.keys(data.branches[0])[0]);
	}
  },

  setBranch(newBranchId) {
    this.branchId = newBranchId;

    const url = new URL(window.location);
    url.searchParams.set("branch", newBranchId);

    history.pushState({ branchId: newBranchId }, "", url);

    // notify the app
    document.dispatchEvent(new CustomEvent("branchChanged"));
  },
  
  setTool(tool) {
    this.activeTool = tool;

    document.dispatchEvent(new CustomEvent("toolChanged", {
      detail: { tool }
    }));
  },

  setSelectedObject(el) {
    this.selectedObject = el;

    document.dispatchEvent(new CustomEvent("objectSelected", {
      detail: { el }
    }));
    
  },

  clearSelectedObject() {
    this.selectedObject = null;

    document.dispatchEvent(new CustomEvent("objectDeselected"));
  }
};


export async function getStoryListData() {
	const res = await fetch("./api/storyList/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"}
	});

	const data = await res.json();
	if (!data.success) return null;

	return data.storyList;
}


export async function getStoryData(storyId = state.storyId) {
	
	const res = await fetch("./api/story/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"},
		body: JSON.stringify({
			storyId: storyId
		})
	});

	const data = await res.json();
	if (!data.success) return null;

	return data.story;
}

export async function getBranchData(branchId = state.branchId) {
	
	const res = await fetch("./api/branch/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"},
		body: JSON.stringify({
			storyId: state.storyId,
			branchId: branchId
		})
	});

	const data = await res.json();
	if (!data.success) return null;
  
	return data.branch;
}

export async function getObjectData(tileId, objectId) {

  const branchData = await getBranchData();
  
	if (!branchData.tiles) return null;

	// Find the tile by tileId
	for (const tileWrapper of branchData.tiles) {
		const tile = tileWrapper[tileId];
		if (!tile || !tile.objects) continue;

		// Find the object by objectId within the tile
		for (const objectWrapper of tile.objects) {
			const foundObject = objectWrapper[objectId];
			if (foundObject) {
				return foundObject;
			}
		}
	}

	return null;
}

export async function getLinkData(tileId, linkId) {

  const branchData = await getBranchData();
  
	if (!branchData.tiles) return null;

	// Find the tile by tileId
	for (const tileWrapper of branchData.tiles) {
		const tile = tileWrapper[tileId];
		if (!tile || !tile.links) continue;

		// Find the object by objectId within the tile
		for (const linkWrapper of tile.links) {
			const foundLink = linkWrapper[linkId];
			if (foundLink) {
				return foundLink;
			}
		}
	}

	return null;
}


export async function getBranchOrientation() {
	
  const branchData = await getBranchData();
  
	return branchData.branchOrientation || "vertical";;
}