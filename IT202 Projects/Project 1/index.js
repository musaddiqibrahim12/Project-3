const password = document.getElementById("passwordBox");
const eyeButton = document.getElementById("eyeClick");
const emailCheckBox = document.getElementById("emailCheckBox");

const nameList = [
  ["Michael","Sam","Sarah","Ahmed","Max","Thomas","John","Alfred","Carl","Rick"],
  ["Hawthorne","Doyle","Marquez","Blackwell","Kramer","Valdez","Nunn","Allaband","Alderwood","Cromwell"],
  ["#Kk%2","$LL@1","$LL*1","$kJ&1","$LL@1","$Lk@0","$LL@1","$LL@1","#Kk%2","#Kk%2"],
  ["123","456","677","890","202","001","007","865","145","787"],
  ["800-588-2300 ext 5","908-528-2301 ext 78","908-400-2301 ext 67","732-420-2378 ext 69","733-410-2378 ext 655","905-400-2311 ext 08","808-420-6769 ext 123","352-020-6731 ext 103","566-930-6002 ext 505","877-999-0123 ext 007"],
  ["MicHaw@kk.net","SamDoyy2@gmail.com","SarahMaqueee@stock.lol","Ahmed7@yaho.com","MaxKramer007@mail.net","ThomasValid@hotmail.edu","JohnNONE@taco.bell","AlfryBandz@facebook.g","CarlAldo@tomex.com","RickWellcrom@njit.edu"]
];

eyeButton.addEventListener("click", function () {
  if (password.type === "password") {
    password.type = "text";
  } else {
    password.type = "password";
  }
});

let activeErrorInput = null;

document.getElementById("submitButton").addEventListener("click", function () {
  if (activeErrorInput && !isFieldValid(activeErrorInput)) {
    activeErrorInput.focus();
    return;
  }
  validate();
});

// clears errors
document.getElementById("resetButton").addEventListener("click", function () {
  clearError(document.getElementById("designerFirstName"));
  clearError(document.getElementById("designerLastName"));
  clearError(document.getElementById("passwordBox"));
  clearError(document.getElementById("designerID"));
  clearError(document.getElementById("designerPhoneNumber"));
  clearError(document.getElementById("designerEmail"));
  activeErrorInput = null;
});

function validate() {
  const firstNameInput = document.getElementById("designerFirstName");
  const lastNameInput  = document.getElementById("designerLastName");
  const passwordInput  = document.getElementById("passwordBox");
  const idInput        = document.getElementById("designerID");
  const phoneInput     = document.getElementById("designerPhoneNumber");
  const emailInput     = document.getElementById("designerEmail");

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
      message: "First name may only contain letters a-z, A-Z and hyphens."
    },
    {
      input: lastNameInput,
      valid: nameRegex.test(lastNameInput.value.trim()),
      message: "Last name may only contain letters a-z, A-Z and hyphens."
    },
    {
      input: passwordInput,
      valid: passwordRegex.test(passwordInput.value.trim()),
      message: "Password must be max 6 characters, start with a special character, and contain at least 1 uppercase letter, 1 number, and 1 special character."
    },
    {
      input: idInput,
      valid: idRegex.test(idInput.value.trim()),
      message: "Designer ID must be exactly 3 digits long"
    },
    {
      input: phoneInput,
      valid: phoneRegex.test(phoneInput.value.trim()),
      message: "Phone must be 10 digits and include extension (example: 555-555-5555 ext 555)."
    }
  ];

  // ✅ Only validate email if checkbox checked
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

      field.input.addEventListener("input", function removeError() {
        field.input.classList.remove("invalidField");
        field.input.removeEventListener("input", removeError);
      });
    }
  });

  if (firstInvalidInput) {
    alert(firstErrorMessage);
    firstInvalidInput.focus();
    return;
  }

  // ✅ NOW that validation passed, run verification
  verifyDesigner();
}

function verifyDesigner() {
  const firstName = document.getElementById("designerFirstName").value.trim();
  const lastName = document.getElementById("designerLastName").value.trim();
  const pass = document.getElementById("passwordBox").value.trim();
  const id = document.getElementById("designerID").value.trim();
  const phone = document.getElementById("designerPhoneNumber").value.trim();
  const email = document.getElementById("designerEmail").value.trim();

  const transactionSelect = document.getElementById("transactionSelect");
  const selectedTransaction = transactionSelect.options[transactionSelect.selectedIndex].text;

  const fullName = firstName + " " + lastName;

  for (let i = 0; i < nameList[0].length; i++) {
    const firstMatch = nameList[0][i] === firstName;
    const lastMatch = nameList[1][i] === lastName;
    const passwordMatch = nameList[2][i] === pass;
    const idMatch = nameList[3][i] === id;
    const phoneMatch = nameList[4][i] === phone;

    if (emailCheckBox.checked) {
      const emailMatch = nameList[5][i] === email;
      if (firstMatch && lastMatch && passwordMatch && idMatch && phoneMatch && emailMatch) {
        alert("Welcome " + fullName + "!\nTransaction Selected: " + selectedTransaction);
        return true;
      }
    } else {
      if (firstMatch && lastMatch && passwordMatch && idMatch && phoneMatch) {
        alert("Welcome " + fullName + "!\nTransaction Selected: " + selectedTransaction);
        return true;
      }
    }
  }

  alert("A match hasn't been found for: " + fullName);
  return false;
}

// regex code
function isFieldValid(inputEl) {
  const value = inputEl.value.trim();

  if (inputEl.id === "designerFirstName" || inputEl.id === "designerLastName") {
    return /^[A-Za-z-]+$/.test(value);
  }

  if (inputEl.id === "passwordBox") {
    return /^[^A-Za-z0-9](?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{0,5}$/.test(value);
  }

  if (inputEl.id === "designerID") {
    return /^\d{3}$/.test(value);
  }

  if (inputEl.id === "designerPhoneNumber") {
    return /^(\d{3}[- ]?\d{3}[- ]?\d{4})\s*(ext|x)\s*\d+$/i.test(value);
  }

  if (inputEl.id === "designerEmail") {
    if (!emailCheckBox.checked) return true;
    return /^[^\s@]+@[^\s@]+\.[A-Za-z]{1,4}$/.test(value);
  }

  return true;
}

function clearError(inputEl) {
  inputEl.classList.remove("invalidField");
}