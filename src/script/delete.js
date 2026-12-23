const deviceSection = document.querySelector("#deviceSection");

deviceSection.addEventListener("click", async (e) => {
  if (e.target.tagName !== "BUTTON") return;

  if (e.target.dataset.id === "delete") {
    await Swal.fire({
      title: "Are you sure you want to delete this device?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes, delete it!",
    }).then((result) => {
      if (result.isConfirmed) {
        const id = e.target.closest("article").id;

        window.location.href = `/services/delete.php?id=${encodeURIComponent(id)}`;
      }
    });
  }
});
