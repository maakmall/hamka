const deleteButtons = document.querySelectorAll(".delete");
deleteButtons.forEach(button => {
  button.addEventListener("submit", function (e) {
    e.preventDefault();
    Swal.fire({
      title: "Apakah anda yakin?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#435ebe",
      cancelButtonColor: "#7c8db5",
      confirmButtonText: "Ya, Hapus",
      cancelButtonText: "Batal",
    }).then((result) => {
      if (result.isConfirmed) {
        e.target.submit();
      }
    });
  });
})
