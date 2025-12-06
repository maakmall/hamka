const inputValidator = (value) => {
  if (!value) return "Tulis periode terlebih dahulu";
  if (!/^(?=.*[0-9])(?=.*\/)[0-9\/]+$/.test(value))
    return "Periode tidak sesuai";
  if (value.length > 9) return "Karakter terlalu banyak";
};

const formAdd = document.getElementById("addPeriod");
formAdd.addEventListener("submit", function (e) {
  e.preventDefault();
  Swal.fire({
    title: "Tambah Periode",
    input: "text",
    inputLabel: "Contoh : 2021/2022",
    inputPlaceholder: "Masukan periode kepengurusan",
    confirmButtonColor: "#435ebe",
    confirmButtonText: "Tambah",
    inputValidator: inputValidator,
    preConfirm: (value) => {
      document.querySelector('input[name="period"]').value = value;
      e.target.submit();
    },
  });
});

const editButtons = document.querySelectorAll(".edit");
editButtons.forEach((button) => {
  button.addEventListener("submit", async function (e) {
    e.preventDefault();
    const id = this.dataset.id;

    const inputValue = fetch(`/dashboard/periode/${id}`)
      .then((response) => response.json())
      .then((data) => data.period);

    Swal.fire({
      title: "Edit Periode",
      input: "text",
      inputLabel: "Contoh : 2021/2022",
      inputValue: inputValue,
      showCancelButton: true,
      inputValidator: inputValidator,
      preConfirm: (value) => {
        this.querySelector('input[name="period"]').value = value;
        e.target.submit();
      },
    });
  });
});
