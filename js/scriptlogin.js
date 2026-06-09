document.addEventListener("DOMContentLoaded", function () {
  const prism = document.querySelector(".rec-prism");
  const menuIcon = document.getElementById("menu-icon");
  const navig = document.querySelector(".navside");
  const loginBtn = document.querySelector(".nav li:nth-child(1)");
  const signupBtn = document.querySelector(".nav li:nth-child(2)");
  const forgotPasswordBtn = document.querySelector(".nav li:nth-child(3)");
  const contactUsBtn = document.querySelector(".nav li:nth-child(4)");


  if (!prism || !menuIcon || !navig) {
    console.error("ไม่พบองค์ประกอบที่จำเป็นใน HTML");
    return;
  }

  // ควบคุม Nav Menu
  menuIcon.addEventListener("change", function () {
    navig.classList.toggle("active", menuIcon.checked);
  });

  // ฟังก์ชันสำหรับหมุนกล่อง 3D
  function showPage(transformValue) {
    prism.style.transform = `translateZ(-100px) ${transformValue}`;
  }

  // ผูกฟังก์ชันกับปุ่มต่าง ๆ
  loginBtn?.addEventListener("click", () => showPage("rotateY(0deg)"));
  signupBtn?.addEventListener("click", () => showPage("rotateY(-90deg)"));
  forgotPasswordBtn?.addEventListener("click", () => showPage("rotateY(-180deg)"));
  contactUsBtn?.addEventListener("click", () => showPage("rotateY(90deg)"));

  
  // เมื่อกดปุ่ม Submit Login
  document.getElementById("loginForm")?.addEventListener("submit", async function (event) {
    event.preventDefault();

    const formData = new FormData(this);
    const response = await fetch("login_api.php", { method: "POST", body: formData });
    const result = await response.json();

    if (result.status === "success") {
      alert(result.message);
      window.location.href = "dashboard.php"; 
    } else {
      alert(result.message);
    }
  });
});
