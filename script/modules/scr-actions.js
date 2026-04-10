export const actions = {
  preview: (el, state) => {
    const url = `view-prototype.php?story=${state.storyId}&branch=${state.branchId}`;
    window.open(url, "_blank");
  }
};