<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer-master/src/Exception.php';
require 'PHPMailer/PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer/PHPMailer-master/src/SMTP.php';

function sendMail($email,$subject,$message){

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'fggnxx@gmail.com';
$mail->Password = 'cqtr onda umkh ejzn';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('fggnxx@gmail.com','Owasi');
$mail->addAddress($email);

$mail->isHTML(true);
$mail->Subject = $subject;
$mail->Body = $message;

$mail->send();

}