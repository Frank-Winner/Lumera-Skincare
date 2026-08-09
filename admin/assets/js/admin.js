/* ==========================================================
   LUMERA ADMIN
========================================================== */

document.addEventListener("DOMContentLoaded", () => {
  /* ======================================================
       LUCIDE
    ====================================================== */

  if (window.lucide) {
    lucide.createIcons();
  }

  /* ======================================================
       ELEMENTS
    ====================================================== */

  const body = document.body;

  const sidebar = document.querySelector(".admin-sidebar");

  const sidebarToggle = document.getElementById("sidebarToggle");

  const overlay = document.getElementById("sidebarOverlay");

  const themeToggle = document.getElementById("themeToggle");

  const salesChart = document.getElementById("salesChart");

  /* ======================================================
       SIDEBAR
    ====================================================== */

  function openSidebar() {
    if (!sidebar) return;

    sidebar.classList.add("show");

    overlay?.classList.add("show");
  }

  function closeSidebar() {
    if (!sidebar) return;

    sidebar.classList.remove("show");

    overlay?.classList.remove("show");
  }

  function toggleSidebar() {
    if (!sidebar) return;

    sidebar.classList.toggle("show");

    overlay?.classList.toggle("show");
  }

  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", (e) => {
      e.stopPropagation();

      toggleSidebar();
    });
  }

  if (overlay) {
    overlay.addEventListener("click", closeSidebar);
  }

  document.addEventListener("click", (e) => {
    if (
      window.innerWidth <= 992 &&
      sidebar &&
      sidebar.classList.contains("show") &&
      !sidebar.contains(e.target) &&
      !sidebarToggle?.contains(e.target)
    ) {
      closeSidebar();
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeSidebar();
    }
  });

  /* ======================================================
       DARK MODE
    ====================================================== */

  function updateThemeIcon() {
    if (!themeToggle) return;

    themeToggle.innerHTML = body.classList.contains("dark")
      ? '<i data-lucide="sun"></i>'
      : '<i data-lucide="moon"></i>';

    lucide.createIcons();
  }

  function applyTheme(theme) {
    body.classList.toggle("dark", theme === "dark");

    localStorage.setItem("admin-theme", theme);

    updateThemeIcon();
  }

  const savedTheme = localStorage.getItem("admin-theme");

  if (savedTheme) {
    applyTheme(savedTheme);
  } else {
    applyTheme("light");
  }

  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      applyTheme(body.classList.contains("dark") ? "light" : "dark");
    });
  }

  /* ======================================================
       CHART
    ====================================================== */

  if (salesChart && typeof Chart !== "undefined") {
    new Chart(salesChart, {
      type: "line",

      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],

        datasets: [
          {
            data: [
              420,

              610,

              520,

              840,

              760,

              980,
            ],

            borderColor: "#c99a5d",

            backgroundColor: "rgba(201,154,93,.12)",

            borderWidth: 3,

            tension: 0.45,

            fill: true,

            pointRadius: 4,

            pointHoverRadius: 6,
          },
        ],
      },

      options: {
        responsive: true,

        maintainAspectRatio: false,

        plugins: {
          legend: {
            display: false,
          },
        },

        scales: {
          x: {
            grid: {
              display: false,
            },
          },

          y: {
            beginAtZero: true,

            ticks: {
              stepSize: 250,
            },
          },
        },
      },
    });
  }
});
