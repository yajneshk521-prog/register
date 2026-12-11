<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration | Bengaluru Tech Summit 2027</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="wrap">
  <header class="intro">
    <h1>Register for the Tech Summit</h1>
    <p>Fill in your details to reserve a seat. You will get a printable confirmation right after you submit.</p>
  </header>

  <section id="formCard" class="card">
    <form id="regForm" novalidate>
      <div class="grid">
        <div class="field"><label for="fullName">Full name</label>
          <input id="fullName" name="fullName" type="text" autocomplete="name" required>
          <span class="err"></span></div>
        <div class="field"><label for="email">Email</label>
          <input id="email" name="email" type="email" autocomplete="email" required>
          <span class="err"></span></div>
        <div class="field"><label for="phone">Phone (10 digits)</label>
          <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="10" required>
          <span class="err"></span></div>
        <div class="field"><label for="dob">Date of birth</label>
          <input id="dob" name="dob" type="date" required>
          <span class="err"></span></div>
        <div class="field"><label for="organization">Organization / college</label>
          <input id="organization" name="organization" type="text" required>
          <span class="err"></span></div>
        <div class="field"><label for="city">City</label>
          <input id="city" name="city" type="text" required>
          <span class="err"></span></div>
        <div class="field"><label for="ticket">Ticket type</label>
          <select id="ticket" name="ticket" required>
            <option value="">Select a ticket</option>
            <option>Student</option><option>Professional</option><option>Speaker</option>
          </select><span class="err"></span></div>
        <fieldset class="field">
          <legend>Gender</legend>
          <label class="inline"><input type="radio" name="gender" value="Female"> Female</label>
          <label class="inline"><input type="radio" name="gender" value="Male"> Male</label>
          <label class="inline"><input type="radio" name="gender" value="Other"> Other</label>
          <span class="err"></span>
        </fieldset>
      </div>

      <fieldset class="field">
        <legend>Sessions you want to attend</legend>
        <label class="inline"><input type="checkbox" name="sessions[]" value="AI &amp; ML"> AI &amp; ML</label>
        <label class="inline"><input type="checkbox" name="sessions[]" value="Cloud"> Cloud</label>
        <label class="inline"><input type="checkbox" name="sessions[]" value="Web Development"> Web Development</label>
        <label class="inline"><input type="checkbox" name="sessions[]" value="Cybersecurity"> Cybersecurity</label>
        <span class="err"></span>
      </fieldset>

      <div class="field"><label for="comments">Anything we should know? (optional)</label>
        <textarea id="comments" name="comments" rows="3" maxlength="300"></textarea></div>

      <label class="inline consent"><input type="checkbox" name="agree" id="agree" value="1"> I confirm the details above are correct.</label>
      <span class="err" id="agreeErr"></span>

      <button type="submit" id="submitBtn" class="btn">Submit registration</button>
    </form>
  </section>

  <section id="result" class="card hidden" aria-live="polite"></section>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="assets/script.js"></script>
</body>
</html>
