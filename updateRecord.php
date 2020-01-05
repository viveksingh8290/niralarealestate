<?php
include('dbconfig.php');

require("PHPMailer/src/PHPMailer.php");
require("PHPMailer/src/SMTP.php");
require("PHPMailer/src/Exception.php");

		$mail = new PHPMailer\PHPMailer\PHPMailer(true);
	    $mail->isSMTP();
	    $mail->Host       = 'cs-mum-28.webhostbox.net';   
	    $mail->SMTPAuth   = true;
	    $mail->Username   = 'info@niralarealestate.com';             
	    $mail->Password   = 'nothingisfree@1211';
	    $mail->Port       = 465;                            


if(isset($_POST['banner_form']))
{
	$name = $_POST['name'];
	$email = $_POST['email'];
	$phone = $_POST['phone'];
	$interest = $_POST['interest'];

	$sql = "INSERT INTO request_enq (name, email, phone, interest, updated_at) VALUES ('$name', '$email', '$phone', '$interest', CURRENT_TIMESTAMP())";
	if ($conn->query($sql) === TRUE) {
		$_SESSION['success_msg']="Your request has submitted successfully, we will contact you shortly";
	} else {
		$_SESSION['error_msg'] = "Sorry, we got some problem, Please try again.";
	}

	if($email){
		try {
		    $mail->setFrom('info@niralarealestate.com', 'Nirala Real Estate');
		    $mail->addAddress('viveksingh8290@gmail.com', 'Nirala Real Estate');
		    $mail->addReplyTo('info@niralarealestate.com', 'Nirala Real Estate');

		    $mail->isHTML(true);
		    $mail->Subject = 'Enquiry From Nirala Real Estate';
		    $mail->Body    = 'Hi Admin, you have received a new enquiry .... <br>Name = '.$name.'<br> Email = '.$email.'<br> Phone = '.$phone.'<br> Interest = '.$interest;

		    $mail->send();
		} catch (Exception $e) {
		}
	}
	$conn->close();
	header('location: home');
}

//----------------    contact us form submit    ----------------//


if(isset($_POST['contactEnquiry']))
{
$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_enquiry (name, email, subject, message, updated_at) VALUES ('$name', '$email', '$subject', '$message', CURRENT_TIMESTAMP())";
if ($conn->query($sql) === TRUE) {
	$_SESSION['success_msg']="Your enquiry has submitted successfully, we will contact you shortly";
    header('location: index.php?catg=contact');
} else {
	$_SESSION['error_msg']="Sorry, we got some problem, Please try again.";
   header('location: index.php?catg=contact');
}

$conn->close();

}




?>