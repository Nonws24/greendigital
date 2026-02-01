// === Sidebar ===
let sidebar = document.querySelector(".sidebar");
let mainDisplay = document.querySelector(".main-display");
let sidebarBtn = document.getElementById("sidebarBtn");

sidebarBtn.addEventListener("click", function () {
  sidebar.classList.toggle("active");
  mainDisplay.classList.toggle("shifted");
});

// === ฟังก์ชันเปิด Popup ===
function openPopup(e) {
  document.querySelector(e).classList.toggle("active");
}

// === รอให้ DOM โหลดครบก่อน ===

// === Image Slide ===
const slides = document.querySelector(".slides");
const images = document.querySelectorAll(".slides img");
const prev = document.querySelector(".prev");
const next = document.querySelector(".next");

if (slides && images.length && prev && next) {
  let index = 0;

  function showSlide(i) {
    index = (i + images.length) % images.length;
    slides.style.transform = "translateX(-" + index * 100 + "%)";
  }

  prev.addEventListener("click", () => showSlide(index - 1));
  next.addEventListener("click", () => showSlide(index + 1));

  setInterval(() => showSlide(index + 1), 4000);
}

// === กล่องข้อความ ===
let massager_box = document.querySelector(".massager_box");
let icon_msg = document.querySelector(".icon_msg");
let close = document.querySelector("#close");

if (icon_msg && close && massager_box) {
  icon_msg.addEventListener("click", () => {
    massager_box.classList.toggle("active");
  });

  close.addEventListener("click", () => {
    massager_box.classList.toggle("active");
  });
}

