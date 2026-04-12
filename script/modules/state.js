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