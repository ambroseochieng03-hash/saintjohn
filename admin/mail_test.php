<?php
include '../includes/mail.php';

if(sendMail('ambroseochieng03@gmail.com', 'Test Email', 'Mailer is working!')) {
    echo "Mail sent successfully!";
} else {
    echo "Mail sending failed!";
}