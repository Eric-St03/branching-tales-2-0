import { api } from "./api.js";

export async function dispatch(action) {
  try {
    const response = await api.sendAction(action);
    const text = await response.text();
	console.log("RAW RESPONSE:", text);

	const data = JSON.parse(text);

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