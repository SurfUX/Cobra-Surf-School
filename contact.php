<?php
$page='Contact'; $title='Contact & Book Surf Lessons in Weligama | Cobra Surf School';
$description='Contact Cobra Surf School in Weligama, Sri Lanka to book surf lessons, meet local surf instructors or arrange a guided surf tour. WhatsApp and email enquiries welcome.';require 'includes/header.php';
$sent = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_submit'])) {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $experience = trim((string)($_POST['experience'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $error = 'Please enter your name, a valid email address and a message.';
    } elseif (!defined('GMAIL_APP_PASSWORD') || GMAIL_APP_PASSWORD === 'PASTE_YOUR_16_CHARACTER_APP_PASSWORD_HERE') {
        $error = 'The enquiry form is ready, but Gmail SMTP is not configured yet. Add your Google App Password in config.php.';
    } else {
        $subject = 'New website enquiry - Cobra Surf School';
        $body = "New enquiry from Cobra Surf School website\r\n\r\nName: {$name}\r\nEmail: {$email}\r\nWhatsApp: {$phone}\r\nInterested in: {$experience}\r\n\r\nMessage:\r\n{$message}\r\n";
        $sent = cobra_smtp_mail(CONTACT_EMAIL, $subject, $body, $email, $name);
        if (!$sent) $error = 'Sorry, your message could not be sent right now. Please contact us on WhatsApp.';
    }
}
function smtp_read($socket) { $data=''; while ($line=fgets($socket, 515)) { $data.=$line; if (isset($line[3]) && $line[3]===' ') break; } return $data; }
function smtp_cmd($socket, $command, $expect) { fwrite($socket, $command."\r\n"); $response=smtp_read($socket); return (int)substr($response,0,3)===$expect; }
function cobra_smtp_mail($to, $subject, $body, $replyEmail, $replyName) {
    $socket=@stream_socket_client('tcp://smtp.gmail.com:587', $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
    if (!$socket) return false;
    stream_set_timeout($socket, 20); $ok=(int)substr(smtp_read($socket),0,3)===220;
    $ok=$ok && smtp_cmd($socket,'EHLO localhost',250);
    $ok=$ok && smtp_cmd($socket,'STARTTLS',220);
    $ok=$ok && stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT);
    $ok=$ok && smtp_cmd($socket,'EHLO localhost',250);
    $ok=$ok && smtp_cmd($socket,'AUTH LOGIN',334);
    $ok=$ok && smtp_cmd($socket,base64_encode(CONTACT_EMAIL),334);
    $ok=$ok && smtp_cmd($socket,base64_encode(str_replace(' ','',GMAIL_APP_PASSWORD)),235);
    $ok=$ok && smtp_cmd($socket,'MAIL FROM:<'.CONTACT_EMAIL.'>',250);
    $ok=$ok && smtp_cmd($socket,'RCPT TO:<'.$to.'>',250);
    $ok=$ok && smtp_cmd($socket,'DATA',354);
    if ($ok) {
        $headers="From: Cobra Surf School <".CONTACT_EMAIL.">\r\nReply-To: ".(function_exists('mb_encode_mimeheader') ? mb_encode_mimeheader($replyName) : $replyName)." <".$replyEmail.">\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $payload="Subject: ".(function_exists('mb_encode_mimeheader') ? mb_encode_mimeheader($subject) : $subject)."\r\n".$headers."\r\n".$body;
        $payload=preg_replace('/\r?\n\./',"\r\n..",$payload);
        fwrite($socket,$payload."\r\n.\r\n"); $ok=(int)substr(smtp_read($socket),0,3)===250;
    }
    smtp_cmd($socket,'QUIT',221); fclose($socket); return $ok;
}
?>
<section class="page-hero"><span class="eyebrow">LET'S MAKE A PLAN</span><h1 class="section-title">Your next wave<br><em>starts here.</em></h1><p>Tell us when you're coming, who's joining and where you are on your surf journey. We'll help you take it from there.</p></section>
<section class="section wrap contact-layout"><div class="reveal"><span class="eyebrow">SAY ALOHA</span><h2 class="section-title">Talk to<br><em>the Cobra crew.</em></h2><p class="body-copy">For the quickest response, message us directly on WhatsApp. You can also send an enquiry using the form.</p>
<div class="contact-details"><div><small>EMAIL</small><a href="mailto:<?=e(CONTACT_EMAIL)?>"><?=e(CONTACT_EMAIL)?> ↗</a></div><div><small>WHATSAPP</small><a href="<?=e(wa_link())?>" target="_blank" rel="noopener">+94 77 897 3255 ↗</a></div><div><small>LOCATION</small><a href="<?=e(GOOGLE_MAPS_URL)?>" target="_blank" rel="noopener">Weligama, Sri Lanka · Open in Google Maps ↗</a></div><div><small>OPENING HOURS</small><span><?=e(OPENING_HOURS)?></span></div></div>
<div class="social-links"><a class="social-icon facebook" href="<?=e(FACEBOOK_URL)?>" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8z"/></svg></a><a class="social-icon instagram" href="<?=e(INSTAGRAM_URL)?>" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.8" r="1" class="solid"/></svg></a></div>
</div>
<div class="map-panel reveal delay-1"><iframe title="Cobra Surf School location in Weligama" src="https://www.google.com/maps?q=Weligama%2C%20Sri%20Lanka&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe><a class="map-link" href="<?=e(GOOGLE_MAPS_URL)?>" target="_blank" rel="noopener">OPEN EXACT LOCATION IN GOOGLE MAPS ↗</a></div>
<form class="contact-form reveal delay-1" id="booking-form" method="post" action="contact.php"><h3>Send us an enquiry</h3><?php if($sent): ?><p class="form-success">Thanks! Your enquiry has been sent to our inbox.</p><?php elseif($error!==''): ?><p class="form-error"><?=e($error)?></p><?php endif; ?><label>YOUR NAME<input name="name" required placeholder="How should we call you?"></label><label>YOUR EMAIL<input name="email" type="email" required placeholder="you@example.com"></label><label>WHATSAPP NUMBER<input name="phone" type="tel" placeholder="Your WhatsApp number"></label><label>WHAT ARE YOU LOOKING FOR?<select name="experience"><option>Beginner surf lesson — $20</option><option>Intermediate surf lesson — $30</option><option>Advanced surf lesson — $60</option><option>Beginner surf tour — $20</option><option>Intermediate surf tour — $30</option><option>Advanced surf tour — $60</option><option>Private surf tour — $80</option><option>Just have a question</option></select></label><label>YOUR MESSAGE<textarea name="message" required placeholder="Preferred date, number of people, experience level..."></textarea></label><button class="pill-button" type="submit" name="booking_submit" value="1">SEND ENQUIRY <b>↗</b></button><p class="form-hint">Your enquiry will be emailed to <?=e(CONTACT_EMAIL)?> once the Gmail App Password is added in config.php.</p></form></section>
<?php require 'includes/footer.php'; ?>
