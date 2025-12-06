const images = document.querySelectorAll("[data-preview]");
images.forEach((image) => {
  image.addEventListener("change", function () {
    const previewImg = document.getElementById(image.dataset.preview);
    const file = new FileReader();
    file.readAsDataURL(this.files[0]);
    file.onload = (e) => {
      previewImg.src = e.target.result;
    };
  });
});
