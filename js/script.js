// Show/hide password toggle (optional)
document.addEventListener("DOMContentLoaded", () => {
  const passwordFields = document.querySelectorAll("input[type='password']");

  passwordFields.forEach((field) => {
    const toggle = document.createElement("span");
    toggle.textContent = "s";
    toggle.style.cursor = "pointer";
    toggle.style.marginLeft = "10px";

    field.after(toggle);

    toggle.addEventListener("click", () => {
      field.type = field.type === "password" ? "text" : "password";
      toggle.textContent = field.type === "password" ? "s" : "h";
    });
  });


  // Disable password inputs on edit pages
  if (
    window.location.pathname.includes("edit-student.html") ||
    window.location.pathname.includes("edit-teacher.html")
  ) {
    const passField = document.querySelector("input[name='password']");
    if (passField) {
      passField.disabled = true;
    }
  }

  // Form validation
  const forms = document.querySelectorAll("form");

  forms.forEach((form) => {
    form.addEventListener("submit", (e) => {
      let valid = true;

      // check required fields
      const inputs = form.querySelectorAll(
        "input[required], textarea[required]"
      );
      inputs.forEach((input) => {
        if (!input.value.trim()) {
          valid = false;
          input.style.border = "2px solid red";
        } else {
          input.style.border = "1px solid #ccc";
        }
      });

      if (!valid) {
        e.preventDefault();
        alert("Please fill all required fields.");
      }

      // Confirm before update (for edit forms only)
      if (form.action.includes("edit") || form.action.includes("update")) {
        if (!confirm("Are you sure you want to update?")) {
          e.preventDefault();
        }
      }
    });
  });
});
