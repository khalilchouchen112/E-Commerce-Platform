document.addEventListener("DOMContentLoaded", () => {
  // Sidebar toggle
  const sidebarToggle = document.getElementById("sidebarToggle")
  const adminSidebar = document.querySelector(".admin-sidebar")
  const adminMain = document.querySelector(".admin-main")

  if (sidebarToggle && adminSidebar && adminMain) {
    sidebarToggle.addEventListener("click", () => {
      adminSidebar.classList.toggle("collapsed")
      adminMain.classList.toggle("expanded")
    })
  }

  // Dropdown menu
  const dropdownToggles = document.querySelectorAll(".dropdown-toggle")

  dropdownToggles.forEach((toggle) => {
    toggle.addEventListener("click", function (e) {
      e.preventDefault()
      const dropdown = this.nextElementSibling
      dropdown.classList.toggle("show")

      // Close other dropdowns
      dropdownToggles.forEach((otherToggle) => {
        if (otherToggle !== toggle) {
          otherToggle.nextElementSibling.classList.remove("show")
        }
      })
    })
  })

  // Close dropdowns when clicking outside
  document.addEventListener("click", (e) => {
    if (!e.target.closest(".dropdown")) {
      document.querySelectorAll(".dropdown-menu").forEach((menu) => {
        menu.classList.remove("show")
      })
    }
  })

  // Flash messages
  const flashMessages = document.querySelectorAll(".alert")

  flashMessages.forEach((message) => {
    setTimeout(() => {
      message.classList.add("fade-out")
      setTimeout(() => {
        message.remove()
      }, 500)
    }, 5000)
  })
})
