const cartIcon = document.querySelector("#cart-icon");
const cart = document.querySelector(".cart");
const cartClose = document.querySelector("#cart-close");
const cartContent = document.querySelector(".cart-content");
const totalPriceEl = document.querySelector(".total-price");
const cartCountEl = document.querySelector(".cart-item-count");
const buyNowButton = document.querySelector(".btn-buy");
const orderNameInput  = document.querySelector("#order-name");
const orderPhoneInput = document.querySelector("#order-phone");

// Tell the CSS how tall the header is so the cart panel starts underneath it
const header = document.querySelector("header");
const setHeaderHeight = () => {
  if (!header) return;
  document.documentElement.style.setProperty("--header-h", header.offsetHeight + "px");
};
setHeaderHeight();
window.addEventListener("load", setHeaderHeight);
window.addEventListener("resize", setHeaderHeight);

// Turns "2900.99 sh" or "40,000 sh" into a number
const toNumber = (text) => parseFloat(String(text).replace(/[^\d.]/g, "")) || 0;
const money = (n) => n.toLocaleString("en-KE", { minimumFractionDigits: 2, maximumFractionDigits: 2 });

if (cartIcon) {
  cartIcon.addEventListener("click", event => {
    event.preventDefault();
    cart.classList.add("active");
  });
}
if (cartClose) {
  cartClose.addEventListener("click", () => cart.classList.remove("active"));
}

document.querySelectorAll(".add-cart").forEach(button => {
  button.addEventListener("click", event => {
    addToCart(event.target.closest(".product-box"));
  });
});

const addToCart = (productBox) => {
  if (!productBox) return;

  const productImgSrc = productBox.querySelector("img").src;
  const productTitle = productBox.querySelector(".product-title").textContent.trim();
  const productPrice = productBox.querySelector(".price").textContent.trim();
  const productId    = productBox.dataset.id || "";   // comes from shop.php

  for (let item of cartContent.querySelectorAll(".cart-product-title")) {
    if (item.textContent.trim() === productTitle) {
      alert("This item is already added to the cart");
      return;
    }
  }

  const cartBox = document.createElement("div");
  cartBox.classList.add("cart-box");
  cartBox.dataset.id = productId;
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
    const price = toNumber(box.querySelector(".cart-price").textContent);
    const quantity = parseInt(box.querySelector(".number").textContent);
    total += price * quantity;
    count += quantity;
  });

  totalPriceEl.textContent = `${money(total)} sh`;
  cartCountEl.textContent = count > 0 ? count : "";
  cartCountEl.style.visibility = count > 0 ? "visible" : "hidden";
};

// "Order on WhatsApp": asks for name/phone, saves order to DB, then opens WhatsApp
buyNowButton.addEventListener("click", () => {
  const cartBoxes = cartContent.querySelectorAll(".cart-box");
  if (cartBoxes.length === 0) {
    alert("Your cart is empty. Please add items to the cart before ordering.");
    return;
  }

  const customerName  = (orderNameInput?.value  || "").trim();
  const customerPhone = (orderPhoneInput?.value || "").trim();

  if (!customerName || !customerPhone) {
    alert("Please enter your name and phone number before ordering.");
    return;
  }

  const lines = [];
  const orderItems = [];

  cartBoxes.forEach(box => {
    const title = box.querySelector(".cart-product-title").textContent.trim();
    const price = box.querySelector(".cart-price").textContent.trim();
    const qty   = parseInt(box.querySelector(".number").textContent, 10);
    lines.push(`- ${title} x${qty} (${price} each)`);

    // Get product ID from data-id (set by shop.php), fallback to matching by title in DOM
    let id = parseInt(box.dataset.id, 10);
    if (!id) {
      const card = [...document.querySelectorAll(".product-box")].find(
        c => c.querySelector(".product-title")?.textContent.trim() === title
      );
      id = card ? parseInt(card.dataset.id, 10) : 0;
    }

    if (id && qty > 0) {
      orderItems.push({ id, qty });
    }
  });

  // 1. Save order to database in the background with real name & phone
  if (orderItems.length > 0) {
    fetch("api/order.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        name:  customerName,
        phone: customerPhone,
        items: orderItems
      })
    }).catch(() => {});
  }

  // 2. Open WhatsApp with the order text
  const message =
    "Hello Insight Forge, I would like to order:\n" +
    lines.join("\n") +
    `\n\nTotal: ${totalPriceEl.textContent}` +
    `\nName: ${customerName}` +
    `\nPhone: ${customerPhone}` +
    "\n\nPlease confirm availability and delivery.";

  const number = (window.SITE && window.SITE.whatsapp) || "254791567667";
  window.open("https://wa.me/" + number + "?text=" + encodeURIComponent(message), "_blank", "noopener");

  cartBoxes.forEach(box => box.remove());
  updateCart();
  cart.classList.remove("active");
});

updateCart();