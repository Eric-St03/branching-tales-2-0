export const api = {
  async branchExists(storyId, branchId) {
    const res = await fetch("/api/branch-exists.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ storyId, branchId })
    });

    const data = await res.json();
    return data.exists;
  }
};