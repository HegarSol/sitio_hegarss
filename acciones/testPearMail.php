<?php
include('Mail.php');

$recipients = 'ggarza@hegarss.com';

$headers['From']    = 'assee@essas.com';
$headers['To']      = 'ggarza@hegarss.com';
$headers['Subject'] = 'Mensaje de prueba desde PEAR';

$body = 'Este es un mensaje de prueba ';

$params['sendmail_path'] = '/usr/lib/sendmail';

// Create the mail object using the Mail::factory method
$mail_object = Mail::factory('sendmail', $params);

$mail_object->send($recipients, $headers, $body);
?>
