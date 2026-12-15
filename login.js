// Order matches each panel's --idx in login.html
const views = ["login", "signup", "forgot"];
const container = document.querySelector(".container");
const panels = document.querySelectorAll(".panel");

function showView(view) {
  const index = views.indexOf(view);
  if (index === -1) return;

  // CSS slides every panel by (its position - active position) x 120%
  container.style.setProperty("--active", index);

  panels.forEach(panel => {
    panel.classList.toggle("is-active", panel.dataset.view === view);
  });

  // Put the cursor in the first field once the slide has finished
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

// Lets other pages open a panel directly: login.html#signup
const startView = location.hash.replace("#", "");
if (views.includes(startView)) showView(startView);