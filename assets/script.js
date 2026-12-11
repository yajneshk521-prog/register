$(function () {
  const $form = $('#regForm'), $btn = $('#submitBtn');
  const esc = s => $('<div>').text(s).html();

  function setErr($el, msg) {
    $el.toggleClass('invalid', !!msg);
    $el.closest('.field').find('.err').first().text(msg || '');
  }

  function validate() {
    let ok = true;
    const v = n => $.trim($form.find('[name="' + n + '"]').val());
    const rules = {
      fullName: [/^[A-Za-z][A-Za-z .'-]{1,59}$/, 'Enter your full name (letters only).'],
      email: [/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/, 'Enter a valid email address.'],
      phone: [/^[6-9]\d{9}$/, 'Enter a 10-digit mobile number starting with 6-9.'],
      organization: [/.{2,}/, 'Enter your organization or college.'],
      city: [/^[A-Za-z .'-]{2,}$/, 'Enter your city.']
    };
    $.each(rules, function (name, r) {
      const $el = $form.find('[name="' + name + '"]');
      const bad = !r[0].test(v(name));
      setErr($el, bad ? r[1] : ''); if (bad) ok = false;
    });
    const dob = v('dob'), $dob = $('#dob');
    const badDob = !dob || new Date(dob) > new Date();
    setErr($dob, badDob ? 'Choose a valid date of birth.' : ''); if (badDob) ok = false;
    const $t = $('#ticket'); setErr($t, $t.val() ? '' : 'Select a ticket type.'); if (!$t.val()) ok = false;
    const g = $form.find('[name="gender"]:checked').length;
    $form.find('[name="gender"]').first().closest('.field').find('.err').text(g ? '' : 'Select a gender.'); if (!g) ok = false;
    const s = $form.find('[name="sessions[]"]:checked').length;
    $form.find('[name="sessions[]"]').first().closest('.field').find('.err').text(s ? '' : 'Pick at least one session.'); if (!s) ok = false;
    const a = $('#agree').is(':checked'); $('#agreeErr').text(a ? '' : 'Please confirm before submitting.'); if (!a) ok = false;
    return ok;
  }

  $('#phone').on('input', function () { this.value = this.value.replace(/\D/g, ''); });

  function render(d) {
    const sessions = d.sessions.map(x => '<span class="tag">' + esc(x) + '</span>').join('');
    const rows = [
      ['Full name', d.fullName], ['Email', d.email], ['Phone', d.phone], ['Date of birth', d.dob],
      ['Gender', d.gender], ['Organization', d.organization], ['City', d.city], ['Ticket', d.ticket]
    ].map(r => '<tr><th>' + r[0] + '</th><td>' + esc(r[1]) + '</td></tr>').join('');
    $('#result').html(
      '<div class="banner">Registration successful. Your seat is reserved.</div>' +
      '<div class="ref"><h2>Registration confirmation</h2><span>Ref: <strong>' + esc(d.ref) + '</strong></span></div>' +
      '<table class="summary">' + rows +
      '<tr><th>Sessions</th><td>' + sessions + '</td></tr>' +
      '<tr><th>Comments</th><td>' + (d.comments ? esc(d.comments) : '&mdash;') + '</td></tr>' +
      '<tr><th>Submitted on</th><td>' + esc(d.submittedAt) + '</td></tr></table>' +
      '<div class="actions"><button class="btn" id="printBtn">Print confirmation</button>' +
      '<button class="btn ghost" id="newBtn">New registration</button></div>'
    ).removeClass('hidden');
    $('#formCard').addClass('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  $form.on('submit', function (e) {
    e.preventDefault();
    if (!validate()) { $form.find('.invalid').first().trigger('focus'); return; }
    $btn.prop('disabled', true).text('Submitting…');
    $.ajax({ url: 'submit.php', method: 'POST', data: $form.serialize(), dataType: 'json' })
      .done(function (res) {
        if (res.success) { render(res.data); }
        else {
          $.each(res.errors || {}, function (k, m) {
            $form.find('[name="' + k + '"], [name="' + k + '[]"]').first().closest('.field').find('.err').first().text(m);
          });
          if (res.errors && res.errors.agree) $('#agreeErr').text(res.errors.agree);
        }
      })
      .fail(function () {
        $('#result').html('<div class="banner fail">Something went wrong. Check your connection and try again.</div>').removeClass('hidden');
      })
      .always(function () { $btn.prop('disabled', false).text('Submit registration'); });
  });

  $('#result').on('click', '#printBtn', () => window.print());
  $('#result').on('click', '#newBtn', function () {
    $form[0].reset(); $('.err').text(''); $('#result').addClass('hidden').empty(); $('#formCard').removeClass('hidden');
  });
});
