// Front-end validation + UX enhancements
$(function () {
  const $form = $('#applicationForm');

  const validators = {
    fullName: val => val.trim().length >= 3 || 'Enter at least 3 characters.',
    email: val => /^\S+@\S+\.\S+$/.test(val) || 'Enter a valid email.',
    phone: val => /^\d{10}$/.test(val) || 'Enter exactly 10 digits.',
    dob: val => Boolean(val) || 'Select your date of birth.',
    gender: () => $('input[name="gender"]:checked').length ? true : 'Choose a gender.',
    address: val => val.trim().length >= 10 || 'Provide full address (10+ chars).',
    course: val => Boolean(val) || 'Select a course.',
    photo: file => {
      if (!file) return true;
      if (!['image/png', 'image/jpeg'].includes(file.type)) return 'Only PNG or JPG allowed.';
      if (file.size > 2 * 1024 * 1024) return 'File must be ≤ 2MB.';
      return true;
    }
  };

  function setError($field, message) {
    $field.addClass('error-field');
    $field.closest('.form-group').find('small.error').text(message);
  }

  function clearError($field) {
    $field.removeClass('error-field');
    $field.closest('.form-group').find('small.error').text('');
  }

  function validateField(name) {
    const $field = $('[name="' + name + '"]');
    const value = name === 'photo' ? $field[0].files[0] : $field.val();
    const result = validators[name](value || '');
    if (result === true) {
      clearError($field);
      return true;
    }
    setError($field, result);
    return false;
  }

  $('input, textarea, select').on('focus', function () {
    $(this).closest('.form-group').addClass('active');
  }).on('blur', function () {
    $(this).closest('.form-group').removeClass('active');
    if (validators[this.name]) validateField(this.name);
  }).on('input', function () {
    if ($(this).hasClass('error-field')) validateField(this.name);
  });

  $('input[name="gender"]').on('change', () => validateField('gender'));

  $form.on('submit', function (e) {
    let valid = true;
    Object.keys(validators).forEach(name => {
      if (!validateField(name)) valid = false;
    });

    if (!valid) {
      e.preventDefault();
      $('html, body').animate({
        scrollTop: $('.error-field:first').offset().top - 100
      }, 300);
    }
  });
});

