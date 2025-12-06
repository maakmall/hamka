const inputValidator = (value) => {
  if (!value) return "Tulis nama departemen terlebih dahulu";
  if (!/^[a-zA-Z\s]+$/.test(value)) return "Nama departemen hanya boleh huruf";
  if (value.length > 50) return "Karakter terlalu banyak";
};

const formAdd = document.getElementById("addDepartment");
formAdd.addEventListener("submit", function (e) {
  e.preventDefault();
  Swal.fire({
    title: "Tambah Departemen",
    input: "text",
    inputLabel: "Nama departemen",
    inputPlaceholder: "Masukan nama departemen",
    confirmButtonColor: "#435ebe",
    confirmButtonText: "Tambah",
    inputValidator: inputValidator,
    preConfirm: (value) => {
      this.querySelector('input[name="name"]').value = value;
      e.target.submit();
    },
  });
});

const deleteButtons = document.querySelectorAll(".delete");
deleteButtons.forEach((button) => {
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
});

const editButtons = document.querySelectorAll(".edit");
editButtons.forEach((button) => {
  button.addEventListener("submit", async function (e) {
    e.preventDefault();
    const id = this.dataset.id;

    const inputValue = fetch(`/dashboard/departemen/${id}`)
      .then((response) => response.json())
      .then((data) => data.name);

    Swal.fire({
      title: "Edit Departemen",
      input: "text",
      inputLabel: "Nama departemen",
      inputValue: inputValue,
      showCancelButton: true,
      inputValidator: inputValidator,
      preConfirm: (value) => {
        this.querySelector('input[name="name"]').value = value;
        e.target.submit();
      },
    });
  });
});
