document.addEventListener("DOMContentLoaded", () => {
  // Quantity selector
  const quantityInput = document.getElementById("quantity")
  const quantityMinus = document.getElementById("quantityMinus")
  const quantityPlus = document.getElementById("quantityPlus")
  const addToCartBtn = document.getElementById("addToCartBtn")

  // Declare addToCart function (replace with actual implementation or import)
  const addToCart = (productId, quantity) => {
    console.log(`Adding product ${productId} with quantity ${quantity} to cart`)
    // Replace this with your actual addToCart logic (e.g., AJAX call)
  }

  if (quantityInput && quantityMinus && quantityPlus && addToCartBtn) {
    // Decrease quantity
    quantityMinus.addEventListener("click", () => {
      const value = Number.parseInt(quantityInput.value)
      if (value > 1) {
        quantityInput.value = value - 1
      }
    })

    // Increase quantity
    quantityPlus.addEventListener("click", () => {
      const value = Number.parseInt(quantityInput.value)
      const max = Number.parseInt(quantityInput.getAttribute("max"))
      if (value < max) {
        quantityInput.value = value + 1
      }
    })

    // Validate quantity input
    quantityInput.addEventListener("change", () => {
      const value = Number.parseInt(quantityInput.value)
      const max = Number.parseInt(quantityInput.getAttribute("max"))

      if (isNaN(value) || value < 1) {
        quantityInput.value = 1
      } else if (value > max) {
        quantityInput.value = max
      }
    })

    // Add to cart with quantity
    addToCartBtn.addEventListener("click", () => {
      const productId = addToCartBtn.getAttribute("data-product-id")
      const quantity = Number.parseInt(quantityInput.value)

      if (productId && quantity > 0) {
        addToCart(productId, quantity)
      }
    })
  }
})
