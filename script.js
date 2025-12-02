$(function () {
  const form = $("#applicationForm");

  function showError($field, message) {
    const group = $field.closest(".form-group");
    group.find(".error-message").text(message || "");
    if (message) {
      $field.addClass("error");
    } else {
      $field.removeClass("error");
    }
  }

  function validateEmail(value) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(value).toLowerCase());
  }

  function validatePhone(value) {
    // Basic: allow digits, spaces, +, -, parentheses; require at least 7 digits
    const digits = value.replace(/\D/g, "");
    return digits.length >= 7;
  }

  form.on("submit", function (e) {
    let isValid = true;

    const fullName = $("#fullName");
    const email = $("#email");
    const phone = $("#phone");
    const dob = $("#dob");
    const gender = $('input[name="gender"]:checked');
    const course = $("#course");
    const address = $("#address");
    const terms = $("#terms");

    // Clear previous errors
    $(".error-message").text("");
    form.find(".error").removeClass("error");

    // Full name
    if (!fullName.val().trim()) {
      showError(fullName, "Full name is required.");
      isValid = false;
    }

    // Email
    const emailVal = email.val().trim();
    if (!emailVal) {
      showError(email, "Email is required.");
      isValid = false;
    } else if (!validateEmail(emailVal)) {
      showError(email, "Please enter a valid email address.");
      isValid = false;
    }

    // Phone
    const phoneVal = phone.val().trim();
    if (!phoneVal) {
      showError(phone, "Phone number is required.");
      isValid = false;
    } else if (!validatePhone(phoneVal)) {
      showError(phone, "Please enter a valid phone number.");
      isValid = false;
    }

    // Date of birth
    if (!dob.val()) {
      showError(dob, "Date of birth is required.");
      isValid = false;
    }

    // Gender
    if (!gender.length) {
      const group = $('input[name="gender"]').closest(".form-group");
      group.find(".error-message").text("Please select your gender.");
      isValid = false;
    }

    // Course
    if (!course.val()) {
      showError(course, "Please select a course or program.");
      isValid = false;
    }

    // Address
    if (!address.val().trim()) {
      showError(address, "Address is required.");
      isValid = false;
    }

    // Terms
    if (!terms.is(":checked")) {
      const group = terms.closest(".form-group");
      group.find(".error-message").text("You must confirm the information is accurate.");
      terms.addClass("error");
      isValid = false;
    } else {
      terms.removeClass("error");
    }

    if (!isValid) {
      e.preventDefault();
    }
  });

  // Real-time validation on blur
  $("#fullName, #email, #phone, #dob, #course, #address").on("blur change", function () {
    form.triggerHandler("submit"); // quick way to reuse validation; doesn't submit because we don't pass event
  });
});


