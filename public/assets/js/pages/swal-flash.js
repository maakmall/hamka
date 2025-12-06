const status = document.querySelector("[data-status]").dataset.status;
if (status) {
  Swal.fire({
    title: status.includes("gagal") ? "Gagal!" : "Berhasil!",
    text: status,
    icon: status.includes("gagal") ? "error" : "success",
    showConfirmButton: false,
    timer: 2500,
  });
}
