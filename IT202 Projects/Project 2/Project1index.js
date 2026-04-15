const password = document.getElementById("passwordBox");
const eyeButton = document.getElementById("eyeClick");
const emailCheckBox = document.getElementById("emailCheckBox");
const loginForm = document.getElementById("loginForm");

eyeButton.addEventListener("click", function () {
  if (password.type === "password") {
    password.type = "text";
  } else {
    password.type = "password";
  }
});

document.getElementById("resetButton").addEventListener("click", function () {
  clearError(document.getElementById("designerFirstName"));
  clearError(document.getElementById("designerLastName"));
  clearError(document.getElementById("passwordBox"));
  clearError(document.getElementById("designerID"));
  clearError(document.getElementById("designerPhoneNumber"));
  clearError(document.getElementById("designerEmail"));
});

loginForm.addEventListener("submit", function (event) {
  if (!validate()) {
    event.preventDefault();
  }
});

function validate() {
  const firstNameInput = document.getElementById("designerFirstName");
  const lastNameInput  = document.getElementById("designerLastName");
  const passwordInput  = document.getElementById("passwordBox");
  const idInput        = document.getElementById("designerID");
  const phoneInput     = document.getElementById("designerPhoneNumber");
  const emailInput     = document.getElementById("designerEmail");
  const transactionInput = document.getElementById("transactionSelect");

  const nameRegex = /^[A-Za-z-]+$/;
  const passwordRegex = /^[^A-Za-z0-9](?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{0,5}$/;
  const idRegex = /^\d{3}$/;
  const phoneRegex = /^(\d{3}[- ]?\d{3}[- ]?\d{4})\s*(ext|x)\s*\d+$/i;
  const emailRegex = /^[^\s@]+@[^\s@]+\.[A-Za-z]{1,4}$/;

  let firstInvalidInput = null;
  let firstErrorMessage = "";

  const fields = [
    {
      input: firstNameInput,
      valid: nameRegex.test(firstNameInput.value.trim()),
      message: "First name may only contain letters and hyphens."
    },
    {
      input: lastNameInput,
      valid: nameRegex.test(lastNameInput.value.trim()),
      message: "Last name may only contain letters and hyphens."
    },
    {
      input: passwordInput,
      valid: passwordRegex.test(passwordInput.value.trim()),
      message: "Password must be max 6 characters, start with a special character, and contain at least 1 uppercase letter, 1 number, and 1 special character."
    },
    {
      input: idInput,
      valid: idRegex.test(idInput.value.trim()),
      message: "Designer ID must be exactly 3 digits long."
    },
    {
      input: phoneInput,
      valid: phoneRegex.test(phoneInput.value.trim()),
      message: "Phone must be 10 digits and include extension."
    }
  ];

  if (emailCheckBox.checked) {
    fields.push({
      input: emailInput,
      valid: emailRegex.test(emailInput.value.trim()),
      message: "Email must contain @, a period, and a domain of 1-4 letters."
    });
  } else {
    emailInput.classList.remove("invalidField");
  }

  fields.forEach(field => {
    field.input.classList.remove("invalidField");

    if (!field.valid) {
      field.input.classList.add("invalidField");

      if (!firstInvalidInput) {
        firstInvalidInput = field.input;
        firstErrorMessage = field.message;
      }
    }
  });

  if (transactionInput.value === "") {
    if (!firstInvalidInput) {
      firstInvalidInput = transactionInput;
      firstErrorMessage = "Please select a transaction.";
    }
  }

  if (firstInvalidInput) {
    alert(firstErrorMessage);
    firstInvalidInput.focus();
    return false;
  }

  return true;
}

function clearError(inputEl) {
  inputEl.classList.remove("invalidField");
}