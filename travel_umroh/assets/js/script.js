/* ===========================
   MODAL CONTROLLER (GLOBAL)
   =========================== */

function openModal(id) {
  const modal = document.getElementById(id);
  if (!modal) {
    console.warn("Modal dengan ID '" + id + "' tidak ditemukan");
    return;
  }
  modal.style.display = "flex";
}

function closeModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.style.display = "none";
}

/* ===========================
   CLOSE MODAL SAAT KLIK LUAR
   =========================== */
window.addEventListener("click", function (e) {
  document.querySelectorAll(".modal").forEach(function (modal) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  });
});

/* ===========================
   NOTIFIKASI TOAST
   =========================== */
function showToast(message, type = "success") {
  const toast = document.createElement("div");
  toast.className = "toast " + type;
  toast.innerText = message;

  document.body.appendChild(toast);

  setTimeout(() => toast.classList.add("show"), 100);
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

/* ===========================
   FORMAT RUPIAH (INPUT)
   =========================== */
function formatRupiah(input) {
  let value = input.value.replace(/[^0-9]/g, "");
  if (value === "") {
    input.value = "";
    return;
  }
  input.value = new Intl.NumberFormat("id-ID").format(value);
}

/* ===========================
   AUTO HITUNG TOTAL PEMESANAN
   (UNTUK PEMESANAN)
   =========================== */
function hitungTotal(hargaInputId, totalInputId) {
  const harga = document.getElementById(hargaInputId);
  const total = document.getElementById(totalInputId);

  if (!harga || !total) return;
  total.value = harga.value;
}

/* ===========================
   VALIDASI FORM SEDERHANA
   =========================== */
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return true;

  let valid = true;

  form.querySelectorAll("[required]").forEach(function (input) {
    if (!input.value.trim()) {
      input.style.borderColor = "#ff4d4d";
      valid = false;
    } else {
      input.style.borderColor = "";
    }
  });

  if (!valid) {
    showToast("Lengkapi semua field wajib", "error");
  }

  return valid;
}

/* ===========================
   AUTO CLOSE MODAL SETELAH SUBMIT
   (TANPA AJAX – AMAN)
   =========================== */
document.querySelectorAll("form").forEach(function (form) {
  form.addEventListener("submit", function () {
    const modal = form.closest(".modal");
    if (modal) {
      setTimeout(() => {
        modal.style.display = "none";
      }, 300);
    }
  });
});

/* ===========================
   DEBUG (AMAN DIHAPUS)
   =========================== */
console.log("script.js berhasil dimuat dan siap digunakan");
