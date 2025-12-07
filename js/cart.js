document.addEventListener("DOMContentLoaded", () => {
  // Update quantity
  const quantityInputs = document.querySelectorAll(".quantity-input")

  quantityInputs.forEach((input) => {
    input.addEventListener("change", function () {
      const itemId = this.getAttribute("data-item-id")
      const quantity = this.value

      if (quantity < 1) {
        this.value = 1
        return
      }

      updateCartItem(itemId, quantity)
    })
  })

  // Remove item
  const removeButtons = document.querySelectorAll(".remove-btn")

  removeButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const itemId = this.getAttribute("data-item-id")
      removeCartItem(itemId)
    })
  })
})

// Show message function (assuming it's defined elsewhere or needs to be)
// You might need to adjust this based on how showMessage is actually used
function showMessage(message, type) {
  // Example implementation:  Replace with your actual showMessage implementation
  if (type === "error") {
    console.error(message)
    alert(message) // Or use a more sophisticated alert mechanism
  } else {
    console.log(message)
    alert(message) // Or use a more sophisticated alert mechanism
  }
}

// Update cart item function
function updateCartItem(itemId, quantity) {
  fetch("ajax/update-cart.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `item_id=${itemId}&quantity=${quantity}`,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        // Update item total
        const itemTotalElement = document.querySelector(`.cart-item[data-item-id="${itemId}"] .item-total`)
        if (itemTotalElement) {
          itemTotalElement.textContent = `${data.item_total.toFixed(2)} TND`
        }

        // Update subtotal and total
        const subtotalElement = document.getElementById("subtotal")
        const totalElement = document.getElementById("cart-total")

        if (subtotalElement) {
          subtotalElement.textContent = `${data.subtotal.toFixed(2)} TND`
        }

        if (totalElement) {
          totalElement.textContent = `${data.total.toFixed(2)} TND`
        }

        // Update cart count
        const cartCountElement = document.querySelector(".cart-count")
        if (cartCountElement) {
          cartCountElement.textContent = data.cart_count
        }
      } else {
        showMessage(data.message || "Erreur lors de la mise à jour du panier", "error")
      }
    })
    .catch((error) => {
      console.error("Error:", error)
      showMessage("Erreur lors de la mise à jour du panier", "error")
    })
}

// Remove cart item function
function removeCartItem(itemId) {
  fetch("ajax/remove-from-cart.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `item_id=${itemId}`,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        // Remove item from DOM
        const itemElement = document.querySelector(`.cart-item[data-item-id="${itemId}"]`)
        if (itemElement) {
          itemElement.remove()
        }

        // Update subtotal and total
        const subtotalElement = document.getElementById("subtotal")
        const totalElement = document.getElementById("cart-total")

        if (subtotalElement) {
          subtotalElement.textContent = `${data.subtotal.toFixed(2)} TND`
        }

        if (totalElement) {
          totalElement.textContent = `${data.total.toFixed(2)} TND`
        }

        // Update cart count
        const cartCountElement = document.querySelector(".cart-count")
        if (cartCountElement) {
          cartCountElement.textContent = data.cart_count

          if (data.cart_count === 0) {
            cartCountElement.style.display = "none"

            // Show empty cart message
            const cartGrid = document.querySelector(".cart-grid")
            if (cartGrid) {
              cartGrid.innerHTML = `
                            <div class="empty-cart">
                                <p>Votre panier est vide.</p>
                                <a href="index.php" class="btn btn-primary">Continuer vos achats</a>
                            </div>
                        `
            }
          }
        }
      } else {
        showMessage(data.message || "Erreur lors de la suppression de l'article", "error")
      }
    })
    .catch((error) => {
      console.error("Error:", error)
      showMessage("Erreur lors de la suppression de l'article", "error")
    })
}
