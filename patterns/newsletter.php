<?php
/**
 * Title: Newsletter
 * Slug: realcanvas/newsletter
 * Categories: realcanvas
 * Viewport Width: 1440
 * Description: "Join the cultured list" sign-up band.
 */

// The sign-up form is a MailPoet form. With none set up yet, a button stands in.
$form_id = realcanvas_newsletter_form_id();
?>
<!-- wp:group {"metadata":{"name":"Newsletter"},"templateLock":"contentOnly","align":"full","className":"rc-newsletter","backgroundColor":"wall-deep","layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group alignfull rc-newsletter has-wall-deep-background-color has-background"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow">Members get first look</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Join the cultured list</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"ink-muted"} -->
<p class="has-text-align-center has-ink-muted-color has-text-color">New drops, studio notes and early access. No spam — only art.</p>
<!-- /wp:paragraph -->

<?php if ( $form_id ) : ?><!-- wp:mailpoet/subscription-form-block {"formId":<?php echo (int) $form_id; ?>} /--><?php else : ?><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/newsletter/">Join the list</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><?php endif; ?></div>
<!-- /wp:group -->
