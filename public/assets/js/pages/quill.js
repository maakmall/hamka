const options = {
  theme: "bubble",
  modules: {
    toolbar: [
      ["bold", "italic", "underline", "strike", "link"],
      [{ list: "ordered" }, { list: "bullet" }],
      ["clean"]
    ]
  }
}

const editors = document.querySelectorAll('form div[id]');
editors.forEach(e => {
  const editor = new Quill(e, options)
  editor.on('text-change', () => {
    document.querySelector(`[name=${e.id}]`).value = editor.root.innerHTML
  })
})
