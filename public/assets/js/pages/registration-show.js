const buttonSelection = document.querySelectorAll(".selection");
buttonSelection.forEach((button) => {
  button.addEventListener("click", function (e) {
    e.preventDefault();
    Swal.fire({
      title: "Apakah anda yakin?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#435ebe",
      cancelButtonColor: "#7c8db5",
      confirmButtonText: "Ya",
      cancelButtonText: "Batal",
    }).then((result) => {
      if (result.isConfirmed) {
        document.location.href = e.target.href;
      }
    });
  });
});
