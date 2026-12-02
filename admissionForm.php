<?php
/*
  ===== ADMISSION ENQUIRY FORM =====
  Put this file where you want the form (or include it in index.php).
  1) Change $to below to the email address that should receive enquiries.
  2) Needs the Oswald font + the "display" font family in your <head> (same as the other sections).
  3) Sending uses PHP mail(). It works on most shared hosting; if mail doesn't arrive,
     ask your host for SMTP settings (PHPMailer is the usual next step).
*/
$to = 'info@example.com';   // <-- change this

$programs = ['Infantcare', 'Playground', 'Nursery', 'Kindergarten', 'Daycare', 'After School Activities'];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$errors = [];
$sent   = false;
$old    = ['parent' => '', 'phone' => '', 'email' => '', 'child' => '', 'program' => '', 'visit' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admission_form'])) {

  if (!empty($_POST['website'])) {
    // Hidden "honeypot" field was filled in, so this is a bot. Pretend success.
    $sent = true;
  } else {
    foreach ($old as $k => $_) {
      $old[$k] = isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : '';
    }

    if (mb_strlen($old['parent']) < 2 || mb_strlen($old['parent']) > 80)         $errors['parent']  = 'Please enter your name.';
    if (!preg_match('/^[0-9+\-\s()]{8,15}$/', $old['phone']))                    $errors['phone']   = 'Please enter a valid phone number.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))                       $errors['email']   = 'Please enter a valid email address.';
    if (mb_strlen($old['child']) < 2 || mb_strlen($old['child']) > 80)           $errors['child']   = "Please enter your child's name.";
    if (!in_array($old['program'], $programs, true))                             $errors['program'] = 'Please choose a program.';
    if ($old['visit'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $old['visit'])) $errors['visit'] = 'Please choose a valid date.';
    if (mb_strlen($old['message']) > 1000)                                       $errors['message'] = 'Please keep your message under 1000 characters.';
    if (empty($_POST['consent']))                                                $errors['consent'] = 'Please tick this box to continue.';

    if (!$errors) {
      $clean = function ($v) { return preg_replace('/[\r\n]+/', ' ', $v); };   // blocks email header injection
      $subject = 'New admission enquiry: ' . $clean($old['child']) . ' (' . $old['program'] . ')';
      $body = "New admission enquiry from the website\n\n"
            . "Parent name: " . $clean($old['parent']) . "\n"
            . "Phone: " . $old['phone'] . "\n"
            . "Email: " . $old['email'] . "\n"
            . "Child's name: " . $clean($old['child']) . "\n"
            . "Program: " . $old['program'] . "\n"
            . "Preferred visit date: " . ($old['visit'] ?: 'Not given') . "\n\n"
            . "Message:\n" . ($old['message'] ?: 'None') . "\n";
      $headers = "From: " . $to . "\r\nReply-To: " . $old['email'] . "\r\nContent-Type: text/plain; charset=UTF-8";

      if (@mail($to, $subject, $body, $headers)) {
        $sent = true;
      } else {
        $errors['send'] = 'Sorry, we could not send your enquiry just now. Please call us instead.';
      }
    }
  }
}

// Shared input styling
$input = 'block w-full border border-brand-navy/20 bg-white px-4 py-3 text-sm text-brand-navy placeholder:text-brand-navy/40 transition focus:border-brand-purple focus:outline-none focus:ring-2 focus:ring-brand-purple/20';
$label = 'mb-2 block font-display text-xs font-normal uppercase tracking-[0.18em] text-brand-navy';
$err   = 'mt-1.5 text-xs font-medium text-red-600';
?>
<section id="admission" aria-labelledby="admission-heading" class="relative overflow-hidden bg-[#f4f4f6] py-14 sm:py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <!-- Heading -->
    <div class="mx-auto max-w-2xl text-center">
      <h2 id="admission-heading" class="font-display text-2xl font-normal uppercase tracking-[0.2em] text-brand-navy sm:text-3xl sm:tracking-[0.3em]">
        Admission Enquiry
      </h2>
      <div class="mx-auto mt-4 h-0.5 w-14 bg-brand-purple sm:w-16"></div>
      <p class="mx-auto mt-6 max-w-xl text-sm leading-relaxed text-brand-navy/75 sm:text-base">
        Tell us a little about your child and our team will get in touch with you.
      </p>
    </div>

    <div class="mt-10 grid gap-0 shadow-xl shadow-brand-navy/10 sm:mt-12 lg:grid-cols-[2fr_3fr]">

      <!-- Left: info panel -->
      <div class="bg-brand-navy px-6 py-8 text-white sm:px-10 sm:py-10">
        <h3 class="font-display text-xl font-normal uppercase tracking-[0.15em] sm:text-2xl">Admissions open</h3>
        <div class="mt-4 h-0.5 w-12 bg-brand-green"></div>
        <p class="mt-5 text-sm leading-relaxed text-white/75">
          Fill in the form and we will contact you about programs, fees and a visit to our campus.
          You are always welcome to call or write to us directly.
        </p>

        <ul class="mt-8 space-y-5 text-sm">
          <li>
            <a href="tel:+919999999999" class="group flex items-center gap-4">
              <span class="flex h-11 w-11 shrink-0 items-center justify-center bg-white/10 text-brand-green transition group-hover:bg-brand-green group-hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.25 11.4 11.4 0 003.6.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.45.57 3.57a1 1 0 01-.25 1z"/></svg>
              </span>
              <span>
                <span class="block font-display text-xs uppercase tracking-[0.18em] text-white/60">Call us</span>
                <span class="block font-medium">+91 99999 99999</span>
              </span>
            </a>
          </li>
          <li>
            <a href="mailto:info@example.com" class="group flex items-center gap-4">
              <span class="flex h-11 w-11 shrink-0 items-center justify-center bg-white/10 text-brand-green transition group-hover:bg-brand-green group-hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4.2l-8 5-8-5V6l8 5 8-5v2.2z"/></svg>
              </span>
              <span class="min-w-0">
                <span class="block font-display text-xs uppercase tracking-[0.18em] text-white/60">Email us</span>
                <span class="block break-all font-medium">info@example.com</span>
              </span>
            </a>
          </li>
        </ul>

        <p class="mt-10 hidden font-display text-lg font-normal uppercase tracking-[0.2em] text-brand-green lg:block">
          Nurture &middot; Learn &middot; Grow
        </p>
      </div>

      <!-- Right: form -->
      <div class="bg-white px-6 py-8 sm:px-10 sm:py-10">

        <?php if ($sent): ?>
          <div class="flex h-full min-h-[18rem] flex-col items-center justify-center text-center" role="status">
            <span class="flex h-16 w-16 items-center justify-center bg-brand-green text-white">
              <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <h3 class="mt-6 font-display text-xl font-normal uppercase tracking-[0.15em] text-brand-navy sm:text-2xl">Thank you</h3>
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-brand-navy/75">
              Your enquiry has been sent. Our team will get in touch with you soon.
            </p>
            <a href="#admission" class="mt-6 inline-flex items-center justify-center border-2 border-brand-navy px-6 py-3 font-display text-xs font-medium uppercase tracking-[0.2em] text-brand-navy transition hover:bg-brand-navy hover:text-white">
              Back to form
            </a>
          </div>

        <?php else: ?>
          <form method="post" action="#admission" novalidate>
            <input type="hidden" name="admission_form" value="1" />
            <!-- Honeypot: hidden from people, bots fill it in -->
            <div class="absolute -left-[9999px]" aria-hidden="true">
              <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
            </div>

            <?php if (!empty($errors['send'])): ?>
              <p class="mb-6 border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"><?= e($errors['send']) ?></p>
            <?php elseif ($errors): ?>
              <p class="mb-6 border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">Please check the highlighted fields and try again.</p>
            <?php endif; ?>

            <div class="grid gap-5 sm:grid-cols-2">

              <div>
                <label for="f-parent" class="<?= $label ?>">Parent name *</label>
                <input id="f-parent" name="parent" type="text" required maxlength="80" autocomplete="name" value="<?= e($old['parent']) ?>" placeholder="Your full name" class="<?= $input ?>" <?= isset($errors['parent']) ? 'aria-invalid="true"' : '' ?> />
                <?php if (isset($errors['parent'])): ?><p class="<?= $err ?>"><?= e($errors['parent']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="f-phone" class="<?= $label ?>">Phone *</label>
                <input id="f-phone" name="phone" type="tel" required inputmode="tel" autocomplete="tel" value="<?= e($old['phone']) ?>" placeholder="+91 99999 99999" class="<?= $input ?>" <?= isset($errors['phone']) ? 'aria-invalid="true"' : '' ?> />
                <?php if (isset($errors['phone'])): ?><p class="<?= $err ?>"><?= e($errors['phone']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="f-email" class="<?= $label ?>">Email *</label>
                <input id="f-email" name="email" type="email" required autocomplete="email" value="<?= e($old['email']) ?>" placeholder="you@example.com" class="<?= $input ?>" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?> />
                <?php if (isset($errors['email'])): ?><p class="<?= $err ?>"><?= e($errors['email']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="f-child" class="<?= $label ?>">Child's name *</label>
                <input id="f-child" name="child" type="text" required maxlength="80" value="<?= e($old['child']) ?>" placeholder="Your child's name" class="<?= $input ?>" <?= isset($errors['child']) ? 'aria-invalid="true"' : '' ?> />
                <?php if (isset($errors['child'])): ?><p class="<?= $err ?>"><?= e($errors['child']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="f-program" class="<?= $label ?>">Program *</label>
                <div class="relative">
                  <select id="f-program" name="program" required class="<?= $input ?> appearance-none pr-10" <?= isset($errors['program']) ? 'aria-invalid="true"' : '' ?>>
                    <option value="" disabled <?= $old['program'] === '' ? 'selected' : '' ?>>Select a program</option>
                    <?php foreach ($programs as $p): ?>
                      <option value="<?= e($p) ?>" <?= $old['program'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-brand-navy" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </div>
                <?php if (isset($errors['program'])): ?><p class="<?= $err ?>"><?= e($errors['program']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="f-visit" class="<?= $label ?>">Preferred visit date</label>
                <input id="f-visit" name="visit" type="date" min="<?= date('Y-m-d') ?>" value="<?= e($old['visit']) ?>" class="<?= $input ?>" />
                <?php if (isset($errors['visit'])): ?><p class="<?= $err ?>"><?= e($errors['visit']) ?></p><?php endif; ?>
              </div>

              <div class="sm:col-span-2">
                <label for="f-message" class="<?= $label ?>">Message</label>
                <textarea id="f-message" name="message" rows="4" maxlength="1000" placeholder="Anything you would like us to know?" class="<?= $input ?> resize-y"><?= e($old['message']) ?></textarea>
                <?php if (isset($errors['message'])): ?><p class="<?= $err ?>"><?= e($errors['message']) ?></p><?php endif; ?>
              </div>

              <div class="sm:col-span-2">
                <label class="flex items-start gap-3 text-sm leading-relaxed text-brand-navy/75">
                  <input type="checkbox" name="consent" value="1" required <?= !empty($_POST['consent']) ? 'checked' : '' ?> class="mt-1 h-4 w-4 shrink-0 accent-brand-purple" />
                  <span>I agree to be contacted by VIKcare about this enquiry. *</span>
                </label>
                <?php if (isset($errors['consent'])): ?><p class="<?= $err ?>"><?= e($errors['consent']) ?></p><?php endif; ?>
              </div>

            </div>

            <button type="submit" class="mt-8 inline-flex w-full items-center justify-center bg-brand-purple px-10 py-4 font-display text-sm font-medium uppercase tracking-[0.2em] text-white transition hover:bg-brand-navy focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-purple/30 sm:w-auto">
              Send Enquiry
            </button>
          </form>
        <?php endif; ?>

      </div>
    </div>
  </div>
</section>