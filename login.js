// Order matches each panel's --idx in login.php
const views = ["login", "signup", "forgot"];
const container = document.querySelector(".container");
const panels = document.querySelectorAll(".panel");

function showView(view) {
  const index = views.indexOf(view);
  if (index === -1) return;

  container.style.setProperty("--active", index);

  panels.forEach(panel => {
    panel.classList.toggle("is-active", panel.dataset.view === view);
  });

  const firstInput = document.querySelector(`.panel[data-view="${view}"] input`);
  setTimeout(() => firstInput && firstInput.focus(), 500);
}

// Any link with data-go="signup" | "login" | "forgot" switches panels
document.querySelectorAll("[data-go]").forEach(link => {
  link.addEventListener("click", event => {
    event.preventDefault();
    showView(link.dataset.go);
  });
});

// Lets other pages open a panel directly: login.php#signup
const startView = location.hash.replace("#", "");
if (views.includes(startView)) showView(startView);

// Handle login & signup form submission via fetch
document.querySelectorAll("[data-auth-form]").forEach(form => {
  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const statusEl = form.querySelector(".auth-status");
    const submitBtn = form.querySelector("button[type='submit']");
    if (submitBtn) submitBtn.disabled = true;

    try {
      const res = await fetch("api/auth.php", {
        method: "POST",
        body: new FormData(form)
      });
      const data = await res.json();

      if (data.ok) {
        if (form.dataset.authForm === "signup") {
          // Account created — go to Login panel
          const email = form.elements["email"]?.value || "";
          form.reset();

          // Pre-fill email in the login form
          const loginEmail = document.querySelector('#login-email');
          if (loginEmail) loginEmail.value = email;

          showView("login");

          const loginForm = document.querySelector('[data-auth-form="login"]');
          const loginStatus = loginForm ? loginForm.querySelector(".auth-status") : null;
          if (loginStatus) {
            loginStatus.textContent = "Account created. Please log in.";
            loginStatus.classList.add("show");
          } else {
            alert("Account created. Please log in.");
          }
        } else {
          // Login successful — go to home page
          window.location.href = "index.php";
        }
      } else {
        const msg = data.error || "Something went wrong.";
        if (statusEl) {
          statusEl.textContent = msg;
          statusEl.classList.add("show");
        } else {
          alert(msg);
        }
      }
    } catch (err) {
      const msg = "Network error. Please try again.";
      if (statusEl) {
        statusEl.textContent = msg;
        statusEl.classList.add("show");
      } else {
        alert(msg);
      }
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  });
});

// Handle forgot password form (placeholder)
const forgotForm = document.querySelector('.panel[data-view="forgot"] form');
if (forgotForm) {
  forgotForm.addEventListener("submit", (event) => {
    event.preventDefault();
    alert("Password reset is coming soon. Please contact us on WhatsApp for help.");
  });
}