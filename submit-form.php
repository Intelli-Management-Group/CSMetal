<?php
// Prevent direct access
if (!defined('SECURE_ACCESS')) {
    die('Direct access not allowed');
}

// Simple email validation
function isValidEmail($email)
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

// Simple input sanitization
function sanitizeInput($input)
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function removeHeaderBreaks($input)
{
    return preg_replace('/[\r\n]+/', ' ', trim($input));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_fields'])) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!isset($_SESSION['contact_csrf']) || !hash_equals($_SESSION['contact_csrf'], $csrfToken)) {
        header('Location: ./contact.php?error=Invalid form session. Please refresh and try again.#form');
        exit;
    }

    if (!empty($_POST['website'] ?? '')) {
        header('Location: ./contact.php?success=Your message has been sent#form');
        exit;
    }

    $captchaAnswer = $_POST['captcha_answer'] ?? '';
    if (
        !is_string($captchaAnswer) ||
        !isset($_SESSION['contact_captcha_answer']) ||
        !hash_equals($_SESSION['contact_captcha_answer'], trim($captchaAnswer))
    ) {
        unset($_SESSION['contact_captcha_answer'], $_SESSION['contact_captcha_question'], $_SESSION['contact_form_started']);
        header('Location: ./contact.php?error=Please answer the security check correctly.#form');
        exit;
    }

    unset($_SESSION['contact_captcha_answer'], $_SESSION['contact_captcha_question']);

    $elapsed = time() - (int) ($_SESSION['contact_form_started'] ?? 0);
    if ($elapsed < 3) {
        header('Location: ./contact.php?error=Please wait a moment before submitting.#form');
        exit;
    }

    $now = time();
    $_SESSION['contact_attempts'] = array_values(array_filter(
        $_SESSION['contact_attempts'] ?? [],
        static fn($timestamp) => $timestamp >= $now - 60
    ));
    if (count($_SESSION['contact_attempts']) >= 5) {
        header('Location: ./contact.php?error=Too many submissions. Please try again later.#form');
        exit;
    }
    $_SESSION['contact_attempts'][] = $now;

    // Extract and sanitize form data
    $fields = $_POST['form_fields'];
    $firstName = sanitizeInput($fields['first_name'] ?? '');
    $lastName = sanitizeInput($fields['last_name'] ?? '');
    $email = trim($fields['email'] ?? '');
    $phone = sanitizeInput($fields['tel'] ?? '');
    $companyName = sanitizeInput($fields['company_name'] ?? '');
    $interestedIn = sanitizeInput($fields['company_address'] ?? '');
    $message = sanitizeInput($fields['messages'] ?? '');

    // Validate required fields
    if (
        empty($firstName) || empty($lastName) || empty($phone) ||
        empty($companyName) || empty($interestedIn) || empty($message) ||
        !isValidEmail($email)
    ) {
        header('Location: ./contact.php?error=Please fill all fields correctly.#form');
        exit;
    }

    // Email configuration
    $to = 'info@csmetal-int.com';
    $subject = removeHeaderBreaks(
        'CS Metal Website Inquiry from ' . strip_tags(html_entity_decode($firstName, ENT_QUOTES, 'UTF-8')) . ' ' .
        strip_tags(html_entity_decode($lastName, ENT_QUOTES, 'UTF-8'))
    );

    // Email body
    $emailBody = "
    Name: $firstName $lastName
    Email: $email
    Phone: $phone
    Company: $companyName
    Interested In: $interestedIn

    Message:
    $message

    ---
    This message was sent from the CS Metal website contact form.
    ";

    // Headers
    $headers = [
        'From: noreply@csmetal-int.com',
        'Reply-To: ' . $email,
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion()
    ];

    // Send email
    $mailSent = mail($to, $subject, $emailBody, implode("\r\n", $headers));

    if ($mailSent) {
        header('Location: ./contact.php?success=Your message has been sent#form');
    } else {
        header('Location: ./contact.php?error=Failed to send message. Please try again#form');
    }
    exit;
}
