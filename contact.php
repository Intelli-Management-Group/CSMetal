<?php
define('SECURE_ACCESS', true);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
    $captchaFirstNumber = random_int(1, 9);
    $captchaSecondNumber = random_int(1, 9);
    $_SESSION['contact_captcha_answer'] = (string) ($captchaFirstNumber + $captchaSecondNumber);
    $_SESSION['contact_captcha_question'] = $captchaFirstNumber . ' + ' . $captchaSecondNumber;
    $_SESSION['contact_form_started'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'submit-form.php';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'inc/HTMLhead.php'; ?>
    <title>Contact CS Metal | Quote, Support & Metal Solutions </title>
    <meta name="description" content="Get in touch with the CS Metal team for a project quote, expert support, or to learn more about our custom metal fabrication and solutions. ">
</head>

<body>
    <?php include 'inc/header.php'; ?>

    <div class="container">
        <div class="row section-padding">
            <div class="col-12 py-0">
                <h1 class="slash-title"><span class="text-color">/ </span>Contact Us</h1>
                <div class="title">Prepared to Connect with Your Metal Partner?</div>
            </div>
        </div>
    </div>

    <!-- banner -->
    <div class="banner-container" style="z-index: -1;">
        <img src="img/Contact/banner_contact.jpg" alt="Contact Banner" class="banner" style="object-position: left center;">
    </div>

    <div class="container bottom-border">
        <div class="line line-left"></div>
        <div class="line line-1-3"></div>
        <div class="line line-right"></div>

        <div class="row section-padding">
            <div class="col-sm-12 col-md-4 pt-0">
                <h3 class="mb-3">Headquarter Info</h3>
                <div class="customDiv">
                    <p>
                        <div class="" target="_blank" rel="noopener">
                            Chi Sing Metal MFY. CO. LTD. <br>
                            2A/F, Phase 1 <br>
                            Kingsford Industrial Bldg., <br>
                            26-32 Kwai Hei St., Kwai Chung <br>
                            Hong Kong SAR</div>
                    </p>
                </div>
                <div class="customDiv mb-0">
                    <p class="mb-1">
                        <a class="address" href="tel:+85226143700" target="_blank" rel="noopener">+852-2614-3700</a>
                    </p>
                    <p class="mb-0">
                        <a class="address" href="mailto:info@cs-metal.ltd" target="_blank" rel="noopener">info@cs-metal.ltd</a>
                    </p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 pb-0">
                <h3 class="mb-3 pt-md-0 pt-3">Factory Info</h3>
                <div class="customDiv">
                    <p>
                        <div class="" href="#" target="_blank" rel="noopener">
                            Williamson Metal MFY. CO. LTD. <br>
                            Shu Xin Village <br>
                            Changping Town, Dongguan City <br>
                            Guangdong Province, PR China <br>
                            523560</div>
                    </p>
                </div>
                <div class="customDiv mb-0">
                    <p class="mb-1">
                        <a class="address" href="tel:+8676983391265" target="_blank" rel="noopener">
                            +86-769-83391265
                        </a>
                    </p>
                    <p class="mb-0">
                        <a class="address" href="mailto:info@cs-metal.ltd" target="_blank" rel="noopener">info@cs-metal.ltd</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="container">
        <div class="line line-left"></div>
        <div class="line line-2-3"></div>
        <div class="line line-right"></div>

        <div class="row section-padding pb-0">
            <div class="col-sm-12 col-md-8 py-0">
                <div class="title">We want to hear from you</div>
            </div>
        </div>

        <div class="row section-padding padding-bottom align-items-stretch">
            <div class="col-sm-12 col-md-8 d-flex p-0">
                <div class="elementor-widget-container flex-fill mr-md-4">
                    <form class="elementor-form" action="contact.php" method="POST" name="Contact From" id="form">
                        <input type="hidden" name="post_id" value="133">
                        <input type="hidden" name="form_id" value="cf6c9c3">
                        <input type="hidden" name="referer_title" value="Contact Us">
                        <input type="hidden" name="queried_id" value="133">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['contact_csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <div style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="elementor-form-fields-wrapper elementor-labels-above">
                          
                            <div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-first_name elementor-col-50 elementor-field-required">
                                <label for="first_name" class="elementor-field-label">First Name </label>
                                <input size="1" type="text" name="form_fields[first_name]" id="first_name" class="elementor-field elementor-size-md elementor-field-textual" required="required" aria-required="true">
                            </div>
                            <div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-last_name elementor-col-50 elementor-field-required">
                                <label for="last_name" class="elementor-field-label">Last Name </label>
                                <input size="1" type="text" name="form_fields[last_name]" id="last_name" class="elementor-field elementor-size-md elementor-field-textual" required="required" aria-required="true">
                            </div>
                            <div class="elementor-field-type-email elementor-field-group elementor-column elementor-field-group-email elementor-col-50">
                                <label for="email" class="elementor-field-label">Email Address </label>
                                <input size="1" type="email" name="form_fields[email]" id="email" class="elementor-field elementor-size-md elementor-field-textual" required="required" aria-required="true">
                            </div>
                            <div class="elementor-field-type-tel elementor-field-group elementor-column elementor-field-group-tel elementor-col-50 elementor-field-required">
                                <label for="tel" class="elementor-field-label">Phone Number </label>
                                <input size="1" type="tel" name="form_fields[tel]" id="tel" class="elementor-field elementor-size-md elementor-field-textual" required="required" aria-required="true" pattern="[0-9()#&amp;+*-=.]+" title="Only numbers and phone characters (#, -, *, etc) are accepted.">
                            </div>
                            <div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-company_name elementor-col-50 elementor-field-required">
                                <label for="company_name" class="elementor-field-label">Company Name </label>
                                <input size="1" type="text" name="form_fields[company_name]" id="company_name" class="elementor-field elementor-size-md elementor-field-textual" required="required" aria-required="true">
                            </div>
                            <div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-company_address elementor-col-50 elementor-field-required">
                                <label for="company_address" class="elementor-field-label">Interested In </label>
                                <input size="1" type="text" name="form_fields[company_address]" id="company_address" class="elementor-field elementor-size-md elementor-field-textual" required="required" aria-required="true">
                            </div>
                            <div class="elementor-field-type-textarea elementor-field-group elementor-column elementor-field-group-messages elementor-col-100 elementor-field-required">
                                <label for="messages" class="elementor-field-label">Messages </label>
                                <textarea class="elementor-field-textual elementor-field elementor-size-md" name="form_fields[messages]" id="messages" rows="3" required="required" aria-required="true"></textarea>
                            </div>
                              <div class="elementor-field-group elementor-column elementor-col-100">
                                <label for="captcha_answer" class="elementor-field-label">Security check: What is <?= htmlspecialchars($_SESSION['contact_captcha_question'], ENT_QUOTES, 'UTF-8') ?>?</label>
                                <input type="number" name="captcha_answer" id="captcha_answer" class="elementor-field elementor-size-md elementor-field-textual" required aria-required="true" inputmode="numeric">
                            </div>
                            
                            <!-- Form Messages -->
                            <?php if (isset($_GET['success'])): ?>
                                <div class="elementor-field-group elementor-column elementor-col-100">
                                    <div class="alert alert-success mb-0" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 12px; border-radius: 4px;">
                                        <i class="fa fa-check-circle" style="margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($_GET['success']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($_GET['error'])): ?>
                                <div class="elementor-field-group elementor-column elementor-col-100">
                                    <div class="alert alert-danger mb-0" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 12px; border-radius: 4px;">
                                        <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($_GET['error']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="elementor-field-group elementor-column elementor-field-type-submit elementor-col-100 e-form__buttons">
                                <button class="elementor-button elementor-size-sm" type="submit">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-icon">
                                            <i aria-hidden="true" class="vamtamtheme- vamtam-theme-arrow-right"></i>
                                        </span>
                                        <span class="elementor-button-text">Submit</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 d-md-flex align-items-center d-none d-md-block">
                <div class="banner-container" style="z-index: -1;">
                    <img src="img/Contact/img_1.jpg" alt="Contact" class="banner">
                </div>
            </div>
        </div>
    </div>

    <?php include 'inc/footer.php'; ?>
</body>

</html>