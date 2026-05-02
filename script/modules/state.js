export const state = {
  storyId: null,
  branchId: null,

  activeTool: null,

  init() {
    const url = new URL(window.location);

    this.storyId = url.searchParams.get("story") || window.storyId;
    this.branchId = url.searchParams.get("branch") || window.branchId;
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
  }
};


export async function getStoryData() {
	
	const res = await fetch("./api/story/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"},
		body: JSON.stringify({
			storyId: state.storyId
		})
	});

	const data = await res.json();
	if (!data.success) return null;
  console.log(data.story);

	return data.story;
}

export async function getBranchData() {
	
	const res = await fetch("./api/branch/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"},
		body: JSON.stringify({
			storyId: state.storyId,
			branchId: state.branchId
		})
	});

	const data = await res.json();
	if (!data.success) return null;
  console.log(data.branch);
  
	return data.branch;
}