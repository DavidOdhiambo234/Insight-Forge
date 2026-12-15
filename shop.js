const cartIcon = document.querySelector("#cart-icon");
const cart = document.querySelector(".cart");
const cartClose = document.querySelector("#cart-close");
const cartContent = document.querySelector(".cart-content");
const totalPriceEl = document.querySelector(".total-price");
const cartCountEl = document.querySelector(".cart-item-count");
const buyNowButton = document.querySelector(".btn-buy");

// Tell the CSS how tall the header is so the cart panel starts underneath it
const header = document.querySelector("header");
const setHeaderHeight = () => {
  document.documentElement.style.setProperty("--header-h", header.offsetHeight + "px");
};
setHeaderHeight();
window.addEventListener("load", setHeaderHeight);
window.addEventListener("resize", setHeaderHeight);

cartIcon.addEventListener("click", event => {
  event.preventDefault();               // the icon is a link, so don't jump to the top
  cart.classList.add("active");
});
cartClose.addEventListener("click", () => cart.classList.remove("active"));

document.querySelectorAll(".add-cart").forEach(button => {
  button.addEventListener("click", event => {
    addToCart(event.target.closest(".product-box"));
  });
});

const addToCart = (productBox) => {
  const productImgSrc = productBox.querySelector("img").src;
  const productTitle = productBox.querySelector(".product-title").textContent;
  const productPrice = productBox.querySelector(".price").textContent;

  for (let item of cartContent.querySelectorAll(".cart-product-title")) {
    if (item.textContent === productTitle) {
      alert("This item is already added to the cart");
      return;
    }
  }

  const cartBox = document.createElement("div");
  cartBox.classList.add("cart-box");
  cartBox.innerHTML = `
    <img src="${productImgSrc}" alt="" class="cart-img">
    <div class="cart-detail">
      <h2 class="cart-product-title">${productTitle}</h2>
      <span class="cart-price">${productPrice}</span>
      <div class="cart-quantity">
        <button class="decrement">-</button>
        <span class="number">1</span>
        <button class="increment">+</button>
      </div>
    </div>
    <i class="ri-delete-bin-line cart-remove"></i>
  `;
  cartContent.appendChild(cartBox);

  const decrementButton = cartBox.querySelector(".decrement");

  cartBox.querySelector(".cart-remove").addEventListener("click", () => {
    cartBox.remove();
    updateCart();
  });

  cartBox.querySelector(".cart-quantity").addEventListener("click", event => {
    const numberElement = cartBox.querySelector(".number");
    let quantity = parseInt(numberElement.textContent);

    if (event.target.classList.contains("decrement") && quantity > 1) {
      quantity--;
    } else if (event.target.classList.contains("increment")) {
      quantity++;
    }

    numberElement.textContent = quantity;
    decrementButton.style.color = quantity === 1 ? "#999" : "#333";
    updateCart();
  });

  updateCart();
};

// Recalculates the total price AND the badge from what is actually in the cart
const updateCart = () => {
  let total = 0;
  let count = 0;

  cartContent.querySelectorAll(".cart-box").forEach(box => {
    const price = parseFloat(box.querySelector(".cart-price").textContent.replace("$", ""));
    const quantity = parseInt(box.querySelector(".number").textContent);
    total += price * quantity;
    count += quantity;
  });

  totalPriceEl.textContent = `sh${total.toFixed(2)}`;
  cartCountEl.textContent = count > 0 ? count : "";
  cartCountEl.style.visibility = count > 0 ? "visible" : "hidden";
};

buyNowButton.addEventListener("click", () => {
  const cartBoxes = cartContent.querySelectorAll(".cart-box");
  if (cartBoxes.length === 0) {
    alert("Your cart is empty. Please add items to the cart before proceeding to checkout.");
    return;
  }
  cartBoxes.forEach(box => box.remove());
  updateCart();
  alert("Thank you for your purchase!");
});

updateCart();