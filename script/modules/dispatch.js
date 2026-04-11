import { api } from "./api.js";

export async function dispatch(action) {
  try {
    const response = await api.sendAction(action);
    const data = await response.json();

    if (!data.success) {
      console.error("Action failed:", action);
      return null;
    }

    return data;

  } catch (err) {
    console.error("Dispatch error:", err);
    return null;
  }
}