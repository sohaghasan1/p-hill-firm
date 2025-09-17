<?php 
    if(isset($_POST['submit'])){
     $name          = $_POST['name'];
     $address       = $_POST['address'];
     $phone         = $_POST['phone'];
     $email         = $_POST['email'];
     $horse_name    = $_POST['horse_name'];
     $coggins       = $_POST['coggins'];
     $board         = $_POST['board'];
     $bread         = $_POST['bread'];
     $age           = $_POST['age'];
     $sex           = $_POST['sex'];
     $message       = $_POST['message'];
     
    //  to mail
     $mait_to = "sohaghasan1112@gmail.com";

    //  subjec
    $subject = "A new message from"." ".  $name;

    $content = "<h2>Email Request Received.</h2>
    <p>Full Name:.' '. $name</p>
    <p>Address:.' '. $address</p>
    <p>Phone:.' '. $phone</p>
    <p>Email Address:.' '. $email</p>
    <p>Horse Name:.' '. $horse_name</p>
    <p>Coggins:.' '. $coggins</p>
    <p>Board:.' '. $board</p>
    <p>Bread:.' '. $bread</p>
    <p>Age:.' '. $age</p>
    <p>Sex:.' '. $sex</p>
    <p>Message:.' '. $message</p>
    
    ";

    // headers
    $headers = "FROM: ". $name . "<" . $email . ">";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // send mail

    $result =  mail($mait_to, $subject, $content, $headers);

    if($result){
        $success = "Message sent successfully";
    }else{
        $fail =  "Message sent fail..";
    }

}
?>