// Toggle Sidebar Mobile
document.addEventListener("DOMContentLoaded", function () {
  const hamburgerBtn = document.getElementById("hamburgerBtn");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebarOverlay");
  const body = document.body;

  if (hamburgerBtn && sidebar) {
    // Toggle sidebar
    hamburgerBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      this.classList.toggle("active");
      sidebar.classList.toggle("active");
      overlay.classList.toggle("active");
      body.classList.toggle("sidebar-active");
    });

    // Close sidebar when clicking overlay
    overlay.addEventListener("click", function () {
      hamburgerBtn.classList.remove("active");
      sidebar.classList.remove("active");
      this.classList.remove("active");
      body.classList.remove("sidebar-active");
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener("click", function (e) {
      if (window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !hamburgerBtn.contains(e.target)) {
          hamburgerBtn.classList.remove("active");
          sidebar.classList.remove("active");
          overlay.classList.remove("active");
          body.classList.remove("sidebar-active");
        }
      }
    });

    // Close sidebar when pressing Escape key
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        hamburgerBtn.classList.remove("active");
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
        body.classList.remove("sidebar-active");
      }
    });
  }
});

class SidebarManager {
  constructor() {
    this.sidebar = document.querySelector(".sidebar");
    this.hamburger = document.querySelector(".hamburger-menu");
    this.mainContent = document.querySelector(".main-content");
    this.overlay = document.querySelector(".sidebar-overlay");

    this.init();
  }

  init() {
    // Create overlay if not exists
    if (!this.overlay) {
      this.overlay = document.createElement("div");
      this.overlay.className = "sidebar-overlay";
      document.body.appendChild(this.overlay);
    }

    // Hamburger click event
    if (this.hamburger) {
      this.hamburger.addEventListener("click", (e) => {
        e.stopPropagation();
        this.toggleSidebar();
      });
    }

    // Overlay click event
    this.overlay.addEventListener("click", () => {
      this.closeSidebar();
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener("click", (e) => {
      if (
        window.innerWidth <= 768 &&
        !this.sidebar.contains(e.target) &&
        !this.hamburger.contains(e.target) &&
        this.sidebar.classList.contains("mobile-open")
      ) {
        this.closeSidebar();
      }
    });

    // Handle window resize
    window.addEventListener("resize", () => {
      this.handleResize();
    });

    // Initial check
    this.handleResize();
  }

  toggleSidebar() {
    if (window.innerWidth <= 768) {
      // Mobile toggle
      this.sidebar.classList.toggle("mobile-open");
      this.hamburger.classList.toggle("active");
      this.overlay.style.display = this.sidebar.classList.contains(
        "mobile-open"
      )
        ? "block"
        : "none";
      document.body.style.overflow = this.sidebar.classList.contains(
        "mobile-open"
      )
        ? "hidden"
        : "";
    } else {
      // Desktop toggle (collapse/expand)
      this.sidebar.classList.toggle("collapsed");
      this.mainContent.classList.toggle("sidebar-collapsed");

      // Save state to localStorage
      const isCollapsed = this.sidebar.classList.contains("collapsed");
      localStorage.setItem("sidebarCollapsed", isCollapsed);
    }
  }

  closeSidebar() {
    this.sidebar.classList.remove("mobile-open");
    this.hamburger.classList.remove("active");
    this.overlay.style.display = "none";
    document.body.style.overflow = "";
  }

  handleResize() {
    if (window.innerWidth > 768) {
      // Desktop
      this.closeSidebar();
      this.overlay.style.display = "none";
      document.body.style.overflow = "";

      // Restore sidebar state from localStorage
      const isCollapsed = localStorage.getItem("sidebarCollapsed") === "true";
      if (isCollapsed) {
        this.sidebar.classList.add("collapsed");
        this.mainContent.classList.add("sidebar-collapsed");
      } else {
        this.sidebar.classList.remove("collapsed");
        this.mainContent.classList.remove("sidebar-collapsed");
      }
    } else {
      // Mobile
      this.sidebar.classList.remove("collapsed");
      this.mainContent.classList.remove("sidebar-collapsed");
      this.sidebar.classList.remove("mobile-open");
      this.hamburger.classList.remove("active");
    }
  }
}

// Form validation
class FormValidator {
  static init() {
    const forms = document.querySelectorAll("form[data-validate]");

    forms.forEach((form) => {
      form.addEventListener("submit", (e) => {
        if (!this.validateForm(form)) {
          e.preventDefault();
        }
      });

      // Add real-time validation
      const inputs = form.querySelectorAll(
        "input[required], select[required], textarea[required]"
      );
      inputs.forEach((input) => {
        input.addEventListener("blur", () => {
          this.validateField(input);
        });

        input.addEventListener("input", () => {
          this.clearError(input);
        });
      });
    });
  }

  static validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll(
      "input[required], select[required], textarea[required]"
    );

    inputs.forEach((input) => {
      if (!this.validateField(input)) {
        isValid = false;
      }
    });

    return isValid;
  }

  static validateField(field) {
    this.clearError(field);

    let isValid = true;
    let message = "";

    if (!field.value.trim()) {
      isValid = false;
      message = "Field ini wajib diisi";
    } else if (field.type === "email" && !this.isValidEmail(field.value)) {
      isValid = false;
      message = "Email tidak valid";
    } else if (field.type === "tel" && !this.isValidPhone(field.value)) {
      isValid = false;
      message = "Nomor telepon tidak valid";
    } else if (
      field.type === "number" &&
      field.min &&
      parseFloat(field.value) < parseFloat(field.min)
    ) {
      isValid = false;
      message = `Nilai minimum adalah ${field.min}`;
    } else if (
      field.type === "number" &&
      field.max &&
      parseFloat(field.value) > parseFloat(field.max)
    ) {
      isValid = false;
      message = `Nilai maksimum adalah ${field.max}`;
    }

    if (!isValid) {
      this.showError(field, message);
    }

    return isValid;
  }

  static isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  static isValidPhone(phone) {
    const re = /^[\d\s\-\+\(\)]+$/;
    return re.test(phone);
  }

  static showError(field, message) {
    const errorDiv = document.createElement("div");
    errorDiv.className = "error-message";
    errorDiv.style.color = "#e74a3b";
    errorDiv.style.fontSize = "0.8rem";
    errorDiv.style.marginTop = "5px";
    errorDiv.textContent = message;

    field.parentNode.appendChild(errorDiv);
    field.style.borderColor = "#e74a3b";
  }

  static clearError(field) {
    const errorDiv = field.parentNode.querySelector(".error-message");
    if (errorDiv) {
      errorDiv.remove();
    }
    field.style.borderColor = "#d1d3e2";
  }
}

// Countdown Timer
class CountdownTimer {
  constructor(elementId, endDate) {
    this.element = document.getElementById(elementId);
    this.endDate = new Date(endDate).getTime();

    if (this.element) {
      this.update();
      this.interval = setInterval(() => this.update(), 1000);
    }
  }

  update() {
    const now = new Date().getTime();
    const distance = this.endDate - now;

    if (distance < 0) {
      this.element.innerHTML = "Waktu Habis!";
      clearInterval(this.interval);
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
      (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
    );
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    this.element.innerHTML = `
            <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                <div class="countdown-item">
                    <div class="countdown-number">${days}</div>
                    <div class="countdown-label">Hari</div>
                </div>
                <div class="countdown-item">
                    <div class="countdown-number">${hours}</div>
                    <div class="countdown-label">Jam</div>
                </div>
                <div class="countdown-item">
                    <div class="countdown-number">${minutes}</div>
                    <div class="countdown-label">Menit</div>
                </div>
                <div class="countdown-item">
                    <div class="countdown-number">${seconds}</div>
                    <div class="countdown-label">Detik</div>
                </div>
            </div>
        `;
  }
}

// DataTable functionality
class DataTable {
  constructor(tableId, options = {}) {
    this.table = document.getElementById(tableId);
    this.options = {
      searchable: true,
      sortable: true,
      pagination: true,
      pageSize: 10,
      ...options,
    };

    if (this.table) {
      this.init();
    }
  }

  init() {
    this.wrapTable();

    if (this.options.searchable) {
      this.addSearch();
    }

    if (this.options.sortable) {
      this.makeSortable();
    }

    if (this.options.pagination) {
      this.addPagination();
    }
  }

  wrapTable() {
    const wrapper = document.createElement("div");
    wrapper.className = "table-wrapper";
    this.table.parentNode.insertBefore(wrapper, this.table);
    wrapper.appendChild(this.table);
  }

  addSearch() {
    const searchDiv = document.createElement("div");
    searchDiv.className = "table-search mb-3";
    searchDiv.innerHTML = `
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Cari data...">
                <button class="btn btn-outline-secondary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        `;

    this.table.parentNode.insertBefore(searchDiv, this.table);

    const searchInput = searchDiv.querySelector("input");
    searchInput.addEventListener("input", (e) => {
      this.filterTable(e.target.value);
    });
  }

  filterTable(searchTerm) {
    const rows = this.table.querySelectorAll("tbody tr");
    const term = searchTerm.toLowerCase();

    rows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(term) ? "" : "none";
    });
  }

  makeSortable() {
    const headers = this.table.querySelectorAll("thead th[data-sortable]");

    headers.forEach((header) => {
      header.style.cursor = "pointer";
      header.addEventListener("click", () => {
        this.sortTable(header.cellIndex);
      });
    });
  }

  sortTable(columnIndex) {
    const tbody = this.table.querySelector("tbody");
    const rows = Array.from(tbody.querySelectorAll("tr"));

    rows.sort((a, b) => {
      const aText = a.cells[columnIndex].textContent.trim();
      const bText = b.cells[columnIndex].textContent.trim();

      // Try to compare as numbers first
      const aNum = parseFloat(aText.replace(/[^\d.-]/g, ""));
      const bNum = parseFloat(bText.replace(/[^\d.-]/g, ""));

      if (!isNaN(aNum) && !isNaN(bNum)) {
        return aNum - bNum;
      }

      // Otherwise compare as strings
      return aText.localeCompare(bText);
    });

    // Remove existing rows
    while (tbody.firstChild) {
      tbody.removeChild(tbody.firstChild);
    }

    // Add sorted rows
    rows.forEach((row) => tbody.appendChild(row));
  }

  addPagination() {
    // Implementation for pagination
  }
}

// Notification System
class Notification {
  static show(message, type = "info", duration = 5000) {
    const notification = document.createElement("div");
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${this.getIcon(type)}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close">
                <i class="fas fa-times"></i>
            </button>
        `;

    // Add styles
    notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${this.getColor(type)};
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
            max-width: 400px;
            z-index: 9999;
            animation: slideInRight 0.3s ease;
            font-size: 14px;
        `;

    document.body.appendChild(notification);

    // Close button
    const closeBtn = notification.querySelector(".notification-close");
    closeBtn.addEventListener("click", () => {
      notification.remove();
    });

    // Auto remove
    if (duration > 0) {
      setTimeout(() => {
        if (notification.parentNode) {
          notification.style.animation = "slideOutRight 0.3s ease";
          setTimeout(() => {
            if (notification.parentNode) {
              notification.remove();
            }
          }, 300);
        }
      }, duration);
    }

    // Add animation keyframes
    this.addAnimationStyles();
  }

  static getIcon(type) {
    const icons = {
      success: "check-circle",
      error: "exclamation-circle",
      warning: "exclamation-triangle",
      info: "info-circle",
    };
    return icons[type] || "info-circle";
  }

  static getColor(type) {
    const colors = {
      success: "#1cc88a",
      error: "#e74a3b",
      warning: "#f6c23e",
      info: "#36b9cc",
    };
    return colors[type] || "#36b9cc";
  }

  static addAnimationStyles() {
    if (!document.getElementById("notification-styles")) {
      const style = document.createElement("style");
      style.id = "notification-styles";
      style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
      document.head.appendChild(style);
    }
  }
}

// Initialize everything when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
  // Initialize sidebar
  new SidebarManager();

  // Initialize form validation
  FormValidator.init();

  // Initialize countdown timer if exists
  if (document.getElementById("countdown-timer")) {
    new CountdownTimer("countdown-timer", "2026-02-04T23:59:59");
  }

  // Initialize data tables
  document.querySelectorAll(".table[data-datatable]").forEach((table) => {
    const tableId = table.id;
    if (tableId) {
      new DataTable(tableId);
    }
  });

  // Add animation to cards
  const cards = document.querySelectorAll(".card");
  cards.forEach((card, index) => {
    card.style.animationDelay = `${index * 0.1}s`;
  });

  // Add hover effect to table rows
  const tableRows = document.querySelectorAll(".table tbody tr");
  tableRows.forEach((row) => {
    row.addEventListener("mouseenter", function () {
      this.style.transform = "translateX(5px)";
      this.style.transition = "transform 0.2s ease";
    });

    row.addEventListener("mouseleave", function () {
      this.style.transform = "translateX(0)";
    });
  });

  // Add loading state to buttons
  const buttons = document.querySelectorAll('.btn[type="submit"]');
  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      const originalText = this.innerHTML;
      this.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                Memproses...
            `;
      this.disabled = true;

      // Reset after 5 seconds (in case form fails)
      setTimeout(() => {
        this.innerHTML = originalText;
        this.disabled = false;
      }, 5000);
    });
  });

  // Add confirmation to delete buttons
  const deleteButtons = document.querySelectorAll(
    'a[href*="delete"], button[onclick*="delete"]'
  );
  deleteButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        e.preventDefault();
        return false;
      }
    });
  });

  // Auto-hide alerts after 5 seconds
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0";
      alert.style.transform = "translateX(20px)";
      alert.style.transition = "all 0.3s ease";
      setTimeout(() => {
        if (alert.parentNode) {
          alert.remove();
        }
      }, 300);
    }, 5000);
  });

  // Add tooltips to buttons with title attribute
  const tooltipButtons = document.querySelectorAll("[title]");
  tooltipButtons.forEach((button) => {
    button.addEventListener("mouseenter", function (e) {
      const tooltip = document.createElement("div");
      tooltip.className = "tooltip";
      tooltip.textContent = this.title;
      tooltip.style.cssText = `
                position: absolute;
                background: rgba(0,0,0,0.8);
                color: white;
                padding: 5px 10px;
                border-radius: 4px;
                font-size: 12px;
                z-index: 10000;
                white-space: nowrap;
                pointer-events: none;
            `;

      document.body.appendChild(tooltip);

      const rect = this.getBoundingClientRect();
      tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
      tooltip.style.left = `${
        rect.left + rect.width / 2 - tooltip.offsetWidth / 2
      }px`;

      this._tooltip = tooltip;
    });

    button.addEventListener("mouseleave", function () {
      if (this._tooltip) {
        this._tooltip.remove();
        delete this._tooltip;
      }
    });
  });
});

// Utility function for formatting numbers (currency)
function formatCurrency(amount) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  }).format(amount);
}

// Utility function for formatting dates
function formatDate(dateString, format = "id-ID") {
  const date = new Date(dateString);
  return date.toLocaleDateString(format, {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

// Utility function for debouncing
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

// Export for use in other scripts
window.app = {
  SidebarManager,
  FormValidator,
  CountdownTimer,
  DataTable,
  Notification,
  formatCurrency,
  formatDate,
  debounce,
};
