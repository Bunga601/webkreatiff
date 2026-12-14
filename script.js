// GANTI dengan nomor WhatsApp admin. Gunakan kode negara tanpa tanda + atau 0 di depan.
// Contoh nomor Indonesia: 6281234567890
const WHATSAPP_NUMBER = "087719949163";

const menuBtn = document.getElementById("menuBtn");
const navLinks = document.getElementById("navLinks");
menuBtn.addEventListener("click", () => navLinks.classList.toggle("open"));
navLinks.querySelectorAll("a").forEach(link => {
  link.addEventListener("click", () => navLinks.classList.remove("open"));
});
document.getElementById("year").textContent = new Date().getFullYear();

document.querySelectorAll(".order-btn").forEach(button => {
  button.addEventListener("click", () => {
    const packageName = button.dataset.package || "";
    const select = document.getElementById("paket");
    if (packageName.includes("Basic")) select.value = "Website Basic";
    else if (packageName.includes("Company")) select.value = "Website Company Profile";
    else if (packageName.includes("E-Commerce")) select.value = "Website E-Commerce";
  });
});

document.getElementById("contactForm").addEventListener("submit", function(event) {
  event.preventDefault();
  const data = new FormData(this);
  const nama = data.get("nama").trim();
  const telepon = data.get("telepon").trim();
  const paket = data.get("paket");
  const pesan = data.get("pesan").trim();

  const text = `Halo WebKreatif, saya ingin konsultasi.%0A%0ANama: ${encodeURIComponent(nama)}%0ANomor WhatsApp: ${encodeURIComponent(telepon)}%0ALayanan: ${encodeURIComponent(paket)}%0AKebutuhan: ${encodeURIComponent(pesan)}`;
  if (!WHATSAPP_NUMBER || WHATSAPP_NUMBER === "6281234567890") {
    alert("Silakan ganti nomor contoh 6281234567890 pada file script.js dengan nomor WhatsApp admin WebKreatif terlebih dahulu. Setelah itu formulir dapat digunakan.");
    return;
  }
  window.open(`https://wa.me/${WHATSAPP_NUMBER}?text=${text}`, "_blank", "noopener,noreferrer");
});