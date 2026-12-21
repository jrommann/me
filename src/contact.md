page: contact
title: Contact Me
---

## Contact Me

<form class="contact-form" action="contact.php" method="post">
<label for="name">Name</label>
<input type="text" id="name" name="name" maxlength="100" required>
<label for="email">Email</label>
<input type="email" id="email" name="email" maxlength="254" required>
<label for="message">Message</label>
<textarea id="message" name="message" rows="8" maxlength="5000" required></textarea>
<div class="hp" aria-hidden="true"><label for="website">Leave this empty</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
<button type="submit">Send</button>
</form>
