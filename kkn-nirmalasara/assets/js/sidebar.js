// assets/js/sidebar.js
document.addEventListener("DOMContentLoaded", function () {
  console.log("=== SIDEBAR.JS LOADED ===");

  const hamburger = document.querySelector(".hamburger-menu");
  const sidebar = document.querySelector(".sidebar");
  const overlay = document.querySelector(".sidebar-overlay");
  const body = document.body;

  console.log("Hamburger:", hamburger);
  console.log("Sidebar:", sidebar);
  console.log("Overlay:", overlay);

  if (!hamburger || !sidebar) {
    console.error("Hamburger or sidebar not found!");
    return;
  }

  // Function to toggle sidebar
  function toggleSidebar() {
    console.log("Toggle sidebar called");
    const isActive = sidebar.classList.contains("active");

    if (isActive) {
      sidebar.classList.remove("active");
      if (overlay) overlay.classList.remove("active");
      body.classList.remove("sidebar-active");
      console.log("Sidebar closed");
    } else {
      sidebar.classList.add("active");
      if (overlay) overlay.classList.add("active");
      body.classList.add("sidebar-active");
      console.log("Sidebar opened");
    }
  }

  // Function to close sidebar
  function closeSidebar() {
    sidebar.classList.remove("active");
    if (overlay) overlay.classList.remove("active");
    body.classList.remove("sidebar-active");
  }

  // Hamburger click
  hamburger.addEventListener("click", function (e) {
    e.preventDefault();
    e.stopPropagation();
    console.log("Hamburger clicked!");
    toggleSidebar();
  });

  // Overlay click
  if (overlay) {
    overlay.addEventListener("click", function () {
      console.log("Overlay clicked");
      closeSidebar();
    });
  }

  // Close with Escape key
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && sidebar.classList.contains("active")) {
      closeSidebar();
    }
  });

  // Make sure hamburger is visible on mobile
  function checkView() {
    if (window.innerWidth <= 768) {
      hamburger.style.display = "flex";
      console.log("Mobile view - hamburger shown");
    } else {
      hamburger.style.display = "none";
      console.log("Desktop view - hamburger hidden");
    }
  }

  checkView();
  window.addEventListener("resize", checkView);

  console.log("=== SIDEBAR.JS INITIALIZED ===");
});
