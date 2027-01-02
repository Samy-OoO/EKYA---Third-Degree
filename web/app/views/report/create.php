<?php
$title = 'Report a need';
?>
<div class="page-head">
    <div>
        <h1>Report a need</h1>
        <p>Write it the way you would text a friend. Say what is needed, where, and how many people.</p>
    </div>
</div>

<div class="form-medium">
    <form method="post" action="<?= url('/report') ?>" id="report-form">
        <?= Csrf::field() ?>
        <div class="field">
            <label for="text">Message</label>
            <textarea id="text" name="text" maxlength="1000" required
                      placeholder="Example: 2 people trapped under a collapsed house in Barhabise, Sindhupalchok. Need rescue and an ambulance."><?= e(old('text')) ?></textarea>
        </div>

        <div class="row">
            <div class="field">
                <label for="contact_name">Name of the person who needs help <span class="hint">(if not you)</span></label>
                <input type="text" id="contact_name" name="contact_name" value="<?= e(old('contact_name')) ?>" maxlength="100">
            </div>
            <div class="field">
                <label for="contact_phone">Phone to call back <?= $user ? '<span class="hint">(optional)</span>' : '' ?></label>
                <input type="tel" id="contact_phone" name="contact_phone" value="<?= e(old('contact_phone', $user['phone'] ?? '')) ?>" <?= $user ? '' : 'required' ?>>
            </div>
        </div>

        <button type="submit">Send report</button>
        <?php if (!$user): ?>
            <p class="small muted">You are not logged in. You will get a report number to track it.
               Reports from <a href="<?= url('/register') ?>">verified accounts</a> are trusted more.</p>
        <?php endif; ?>
    </form>
</div>
