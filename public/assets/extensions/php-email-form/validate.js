/**
 * PHP Email Form Validation - v3.5
 * URL: https://bootstrapmade.com/php-email-form/
 * Author: BootstrapMade.com
 */
(function () {
  "use strict";

  let forms = document.querySelectorAll(".php-form");

  forms.forEach(function (e) {
    e.addEventListener("submit", function (event) {
      event.preventDefault();

      let thisForm = this;

      let action = thisForm.getAttribute("action");
      let recaptcha = thisForm.getAttribute("data-recaptcha-site-key");

      if (!action) {
        console.error("The form action property is not set!");
        return;
      }
      thisForm.querySelector(".loading").classList.add("d-block");
      thisForm
        .querySelector(".message")
        .classList.remove("d-block", "error-message", "sent-message");

      let formData = new FormData(thisForm);

      if (recaptcha) {
        if (typeof grecaptcha !== "undefined") {
          grecaptcha.ready(function () {
            try {
              grecaptcha
                .execute(recaptcha, { action: "php_form_submit" })
                .then((token) => {
                  formData.set("recaptcha-response", token);
                  php_form_submit(thisForm, action, formData);
                });
            } catch (error) {
              console.error(error);
            }
          });
        } else {
          console.error("The reCaptcha javascript API url is not loaded!");
        }
      } else {
        php_form_submit(thisForm, action, formData);
      }
    });
  });

  function php_form_submit(thisForm, action, formData) {
    fetch(action, {
      method: "POST",
      body: formData,
      headers: { "X-Requested-With": "XMLHttpRequest" },
    })
      .then((response) => response.json())
      .then((data) => {
        thisForm.querySelector(".loading").classList.remove("d-block");
        clearError(thisForm);

        if (data.status.trim() == "OK") {
          displayMessage(thisForm, data.message);

          thisForm.reset();
        } else {
          const elements = thisForm.querySelectorAll("input, select, textarea");
          elements.forEach((e) => {
            if (e.name in data.errors) {
              e.classList.add("is-invalid");
              e.name !== "gender" &&
                (e.nextElementSibling.innerHTML = data.errors[e.name]);
            }
          });

          displayMessage(thisForm, data.message, true);
        }
      })
      .catch((error) => {
        console.log(error);
      });
  }

  function displayMessage(thisForm, messages, isError = false) {
    thisForm.querySelector(".loading").classList.remove("d-block");
    const message = thisForm.querySelector(".message");
    message.innerHTML = messages;
    message.classList.add(
      "d-block",
      `${isError ? "error-message" : "sent-message"}`
    );
  }

  function clearError(thisForm) {
    const isInvalid = thisForm.querySelectorAll(".is-invalid");
    isInvalid.forEach((e) => {
      e.classList.remove("is-invalid");
    });
  }
})();
