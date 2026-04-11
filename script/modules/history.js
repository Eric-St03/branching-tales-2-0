// history.js

export const history = {
  stack: [],
  redoStack: [],

  push(action) {
    this.stack.push(action);
    this.redoStack = [];
  },

  undo() {
    const action = this.stack.pop();
    if (!action) return;

    const inverse = getInverse(action);
    dispatch(inverse);

    this.redoStack.push(action);
  }
};