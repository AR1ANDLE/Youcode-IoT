const deviceSection = document.querySelector("#deviceSection");

deviceSection.addEventListener("click", async (e) => {
  if (e.target.tagName !== "BUTTON") return;

  if (e.target.dataset.id === "modify") {
    const id = e.target.closest("article").id;

    window.location.href = `/pages/modify.php?id=${encodeURIComponent(id)}`
  }
});
