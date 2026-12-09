document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("#registerForm");
  if (!form) return;

  const statusBox = document.querySelector("#formStatus");
  const submitBtn = form.querySelector("button[type=submit]");
  const validateUrl = form.dataset.validateUrl || "/api/validate/register";

  const map = {
    nom: { input: "#nom", err: "#nomError" },
    prenom: { input: "#prenom", err: "#prenomError" },
    email: { input: "#email", err: "#emailError" },
    password: { input: "#password", err: "#passwordError" },
    confirm_password: { input: "#confirm_password", err: "#confirmPasswordError" },
    telephone: { input: "#telephone", err: "#telephoneError" },
  };

  function setStatus(type, msg) {
    if (!statusBox) return;
    if (!msg) {
      statusBox.className = "alert d-none";
      statusBox.textContent = "";
      return;
    }
    statusBox.className = `alert alert-${type}`;
    statusBox.textContent = msg;
  }

  function clearFeedback() {
    Object.keys(map).forEach((k) => {
      const input = document.querySelector(map[k].input);
      const err = document.querySelector(map[k].err);
      input.classList.remove("is-invalid", "is-valid");
      if (err) err.textContent = "";
    });
    setStatus(null, "");
  }

  function applyServerResult(data, only) {
    if ((!only || only === "telephone") && data.values && data.values.telephone) {
      document.querySelector("#telephone").value = data.values.telephone;
    }

    Object.keys(map).forEach((k) => {
      if (only && k !== only) return;
      const input = document.querySelector(map[k].input);
      const err = document.querySelector(map[k].err);
      const msg = (data.errors && data.errors[k]) ? data.errors[k] : "";

      if (msg) {
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.setAttribute("aria-invalid", "true");
        if (err) err.textContent = msg;
      } else {
        input.classList.remove("is-invalid");
        input.classList.add("is-valid");
        input.removeAttribute("aria-invalid");
        if (err) err.textContent = "";
      }
    });

    if (data.errors && data.errors._global) {
      setStatus("warning", data.errors._global);
    }
  }

  async function callValidate() {
    const fd = new FormData(form);
    const res = await fetch(validateUrl, {
      method: "POST",
      body: fd,
      headers: { "X-Requested-With": "XMLHttpRequest" },
    });
    if (!res.ok) throw new Error("Erreur serveur lors de la validation.");
    return res.json();
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (submitBtn.disabled) return;         
    submitBtn.disabled = true;
    clearFeedback();

    try {
      const data = await callValidate();
      applyServerResult(data);

      if (data.ok) {
        setStatus("success", "Validation réussie. Envoi en cours…");
        form.submit();                       
      } else {
        setStatus("danger", "Veuillez corriger les erreurs.");
        submitBtn.disabled = false;
      }
    } catch (err) {
      setStatus("warning", err.message || "Une erreur est survenue. Veuillez réessayer.");
      submitBtn.disabled = false;
    }
  });

  Object.keys(map).forEach((k) => {
    document.querySelector(map[k].input).addEventListener("blur", async () => {
      try {
        const data = await callValidate();
        applyServerResult(data, k);           
      } catch (_) {}
    });
  });

  window.addEventListener("pageshow", (e) => {
    if (e.persisted) submitBtn.disabled = false;
  });
});