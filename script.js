$(function () {
  const $form = $("#registrationForm");
  const today = new Date().toISOString().split("T")[0];
  $("#dob").attr("max", today);

  function showError($field, message) {
    $field.closest(".field").find(".error").text(message);
    $field.attr("aria-invalid", message ? "true" : "false");
  }
  function validate() {
    let valid = true;
    const name = $("#full_name").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const pin = $("#pincode").val().trim();

    $(".field .error").text("");
    $(".field input, .field select, .field textarea").attr("aria-invalid", "false");
    $(".declaration-error").text("");

    const required = ["full_name","dob","gender","email","phone","course","semester","college","address","city","pincode"];
    required.forEach(id => {
      const $el = $("#" + id);
      if (!$el.val().trim()) { showError($el, "This field is required."); valid = false; }
    });
    if (name && !/^[\p{L} .'-]{2,80}$/u.test(name)) { showError($("#full_name"), "Enter a valid name."); valid = false; }
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError($("#email"), "Enter a valid email address."); valid = false; }
    if (phone && !/^[0-9]{10}$/.test(phone)) { showError($("#phone"), "Enter exactly 10 digits."); valid = false; }
    if (pin && !/^[0-9]{6}$/.test(pin)) { showError($("#pincode"), "Enter a 6-digit PIN code."); valid = false; }
    if (!$("#declaration").is(":checked")) { $(".declaration-error").text("Please accept the declaration."); valid = false; }
    return valid;
  }

  $("#phone, #pincode").on("input", function () {
    this.value = this.value.replace(/\D/g, "").slice(0, this.id === "phone" ? 10 : 6);
  });
  $form.on("submit", function (event) {
    if (!validate()) {
      event.preventDefault();
      $("#formMessage").text("Please correct the highlighted fields before submitting.");
      const $first = $(".field .error").filter(function(){return $(this).text() !== "";}).first();
      if ($first.length) $("html, body").animate({scrollTop: $first.offset().top - 120}, 350);
    } else {
      $("#formMessage").text("");
    }
  });
  $form.find("input, select, textarea").on("blur", function () {
    if ($(this).val().trim() || $(this).is(":checkbox")) {
      if ($(this).attr("aria-invalid") === "true") validate();
    }
  });
});