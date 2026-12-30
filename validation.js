$(function () {
  const form = $('#register');
  $('#goal').on('input', function () {
    $('#count').text(this.value.length);
  });
  form.on('reset', function () {
    $('#errorBox').prop('hidden', true);
    $('.invalid').removeClass('invalid');
    $('#count').text('0');
  });
  form.on('submit', function (event) {
    const errors = [];
    $('.invalid').removeClass('invalid');
    function check(id, valid, message) {
      if (!valid) {
        errors.push(message);
        $(id).addClass('invalid');
      }
    }
    check('#fullname', $('#fullname').val().trim().length >= 2, 'Enter a full name.');
    check('#studentid', /^[A-Za-z0-9]{4,12}$/.test($('#studentid').val().trim()), 'Enter a 4–12 character student ID.');
    check('#email', /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('#email').val().trim()), 'Enter a valid email address.');
    ['department', 'semester', 'format', 'track'].forEach(function (id) {
      check('#' + id, Boolean($('#' + id).val()), 'Choose a ' + id + '.');
    });
    if (!$('input[name="level"]:checked').length) errors.push('Select an experience level.');
    if (!$('input[name="topics[]"]:checked').length) errors.push('Select at least one topic.');
    const goal = $('#goal').val().trim();
    check('#goal', goal.length >= 10 && goal.length <= 250, 'Enter a learning goal of 10–250 characters.');
    if (!$('#confirm').is(':checked')) errors.push('Confirm the demo declaration.');
    if (errors.length) {
      event.preventDefault();
      $('#errorList').empty();
      errors.forEach(function (message) { $('<li>').text(message).appendTo('#errorList'); });
      $('#errorBox').prop('hidden', false);
      $('#errorBox')[0].scrollIntoView({behavior:'smooth', block:'center'});
    }
  });
});
