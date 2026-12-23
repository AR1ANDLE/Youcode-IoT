const modal = document.getElementById("crud-modal");

const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  iconColor: "red",
  customClass: {
    popup: "colored-toast",
  },
  showConfirmButton: false,
  timer: 1500,
  timerProgressBar: true,
});

function openModal() {
  modal.classList.remove("hidden");
  modal.classList.add("flex");
}

function closeModal() {
  modal.classList.add("hidden");
  modal.classList.remove("flex");
}

document.getElementById("open-modal").addEventListener("click", (e) => {
  openModal();
});
document.getElementById("close-modal").addEventListener("click", closeModal);
document.getElementById("cancel-modal").addEventListener("click", closeModal);

modal.addEventListener("click", (event) => {
  if (event.target === modal) {
    closeModal();
  }
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && !modal.classList.contains("hidden")) {
    closeModal();
  }
});

const form = document.querySelector("form");
form.addEventListener("submit", (e) => {
  e.preventDefault();

  const regex = {
    name: /^[\p{L}\p{N}][\p{L}\p{N} _-]{1,49}$/u,
    serial: /^[a-zA-Z0-9_-]{3,50}$/,
  };

  const formData = Object.fromEntries(new FormData(form));
  let isValid = true;

  for (let key in regex) {
    const input = form.querySelector(`[name='${key}']`);

    const isFieldValid = regex[key].test(formData[key].trim());

    input.classList.remove("outline-green-400", "outline-red-400");

    if (isFieldValid) {
      input.classList.add("outline-green-400");
    } else {
      input.classList.add("outline-red-400");
      (async () => {
        await Toast.fire({
          icon: "error",
          title: `Invalid ${key}`,
        });
      })();
      isValid = false;
    }
  }

  if (isValid) {
    console.log("Form is valid");
    form.submit();
  }
});
