<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle='Contact | Structura';
$success=false;$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!valid_csrf()){$error='Your session expired. Please refresh and try again.';}
 elseif(!empty($_POST['website'] ?? '')){$error='Unable to process your request.';}
 else{
  $last=(int)($_SESSION['last_contact']??0);
  if(time()-$last<30){$error='Please wait a moment before sending another message.';}
  else{
   $name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$phone=trim((string)($_POST['phone']??''));$subject=trim((string)($_POST['subject']??''));$message=trim((string)($_POST['message']??''));
   if($name===''||strlen($name)>120||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190||$message===''||strlen($message)>5000){$error='Please complete the required fields with valid information.';}
   else{try{$stmt=db()->prepare('INSERT INTO inquiries (name,email,phone,subject,message,ip_hash,created_at) VALUES (:n,:e,:p,:s,:m,:ip,NOW())');$stmt->execute([':n'=>$name,':e'=>$email,':p'=>$phone,':s'=>$subject,':m'=>$message,':ip'=>hash('sha256',($_SERVER['REMOTE_ADDR']??'').APP_SECRET)]);$_SESSION['last_contact']=time();$success=true;}catch(Throwable $ex){error_log($ex->getMessage());$error='We could not send your message right now. Please try again later.';}}
  }
 }
}
require __DIR__.'/includes/header.php';
?>
<main><section class="page-hero"><div class="container"><p class="eyebrow">LET'S START A CONVERSATION</p><h1>Tell us what<br><em>you're building.</em></h1><p>Share a little about your project. Our team will get back to you.</p></div></section>
<section class="content-section"><div class="container contact-grid"><div><p class="eyebrow">CONTACT STRUCTURA</p><h2>Good projects<br>start with a conversation.</h2><p>Tell us about your plans, timeline and requirements. We'll review your enquiry and respond using the contact details you provide.</p><p><strong>Email</strong><br>hello@example.com</p><p><strong>Office</strong><br>Your company address, Sri Lanka</p></div>
<div class="form-card"><?php if($success):?><div class="notice">Thank you. Your enquiry has been received.</div><?php elseif($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<form method="post" data-loading><?=csrf_field()?><div class="field" style="position:absolute;left:-9999px" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<div class="form-row"><div class="field"><label for="name">YOUR NAME *</label><input id="name" name="name" maxlength="120" required autocomplete="name"></div><div class="field"><label for="email">EMAIL ADDRESS *</label><input id="email" name="email" type="email" maxlength="190" required autocomplete="email"></div></div>
<div class="form-row"><div class="field"><label for="phone">PHONE</label><input id="phone" name="phone" maxlength="40" autocomplete="tel"></div><div class="field"><label for="subject">PROJECT TYPE</label><select id="subject" name="subject"><option value="">Select one</option><option>Residential construction</option><option>Commercial construction</option><option>Civil engineering</option><option>Renovation / fit-out</option><option>Other</option></select></div></div>
<div class="field"><label for="message">TELL US ABOUT YOUR PROJECT *</label><textarea id="message" name="message" maxlength="5000" required></textarea></div><p class="fine-print">By submitting this form, you agree that we may use your details to respond to your enquiry. See our <a href="privacy.php">Privacy Policy</a>.</p><button class="button button-dark" type="submit">Send enquiry <span>↗</span></button></form></div></div></section></main>
<?php require __DIR__.'/includes/footer.php';?>
