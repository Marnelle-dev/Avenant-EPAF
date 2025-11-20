
const blockRightClick = {
  mounted(el) {
    el.addEventListener('contextmenu', (e) => {
      e.preventDefault();
    });
  },
};

export default blockRightClickDirective;
