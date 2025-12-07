document.addEventListener("DOMContentLoaded", () => {
  // Mobile menu toggle
  const mobileMenuBtn = document.getElementById("mobileMenuBtn")
  const mainNav = document.getElementById("mainNav")

  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => {
      mainNav.classList.toggle("active")
      mobileMenuBtn.classList.toggle("active")
    })
  }

  // Set current year in footer
  const currentYearElement = document.getElementById("currentYear")
  if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear()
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

  // Add to cart buttons
  const addToCartButtons = document.querySelectorAll(".add-to-cart-btn")

  addToCartButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const productId = this.getAttribute("data-product-id")
      addToCart(productId, 1)
    })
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

// Add to cart function
function addToCart(productId, quantity) {
  fetch("ajax/add-to-cart.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `product_id=${productId}&quantity=${quantity}`,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        // Show success message
        showMessage("Produit ajouté au panier", "success")

        // Update cart count
        const cartCountElement = document.querySelector(".cart-count")
        if (cartCountElement) {
          cartCountElement.textContent = data.cart_count
          cartCountElement.style.display = "inline-block"
        } else {
          const cartIcon = document.querySelector(".fa-cart-shopping")
          if (cartIcon) {
            const span = document.createElement("span")
            span.className = "cart-count"
            span.textContent = data.cart_count
            cartIcon.parentNode.appendChild(span)
          }
        }
      } else {
        showMessage(data.message || "Erreur lors de l'ajout au panier", "error")
      }
    })
    .catch((error) => {
      console.error("Error:", error)
      showMessage("Erreur lors de l'ajout au panier", "error")
    })
}

// Show message function
function showMessage(message, type) {
  const messageElement = document.createElement("div")
  messageElement.className = `alert alert-${type === "success" ? "success" : "danger"}`
  messageElement.textContent = message

  const container = document.querySelector(".container")
  container.insertBefore(messageElement, container.firstChild)

  setTimeout(() => {
    messageElement.classList.add("fade-out")
    setTimeout(() => {
      messageElement.remove()
    }, 500)
  }, 3000)
}
