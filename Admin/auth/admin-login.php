<?php
// by default, error messages are empty
$call_login=$set_email=$emailErr=$passErr='';
  
 extract($_POST);


if(isset($login))
{
   
   //input fields are Validated with regular expression
  
   $validEmail="/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/";
   
 
//Email Address Validation
if(empty($email)){
  $emailErr="Email is Required"; 
}
else if (!preg_match($validEmail,$email)) {
  $emailErr="Invalid Email Address";
}
else{
  $emailErr=true;
}
    
// password validation 
if(empty($password)){
  $passErr="Password is Required"; 
} 
else{
   $passErr=true;
}

// check all fields are valid or not
if( $emailErr==1 && $passErr==1)
{
 
   //legal input values
   $email=     legal_input($email);
   $password=  legal_input(md5($password));

   //  Sql Query to insert user data into database table
   $db=$con;// database connection  
   $call_login=login($db,$email,$password);

}else{
   $set_email=$email;
}

}

// convert illegal input value to ligal value formate
function legal_input($value) {
  $value = trim($value);
  $value = stripslashes($value);
  $value = htmlspecialchars($value);
  return $value;
}

// function to check valid login data into database table
function login($db,$email,$password){

    // checking valid user
   $check_email="SELECT email FROM admin_profile WHERE email=:email AND status=1";
   $stmt = $db->prepare($check_email);
   $stmt->execute(['email' => $email]);
   $admin = $stmt->fetch();

   if($admin)
   {
     // checking email and password
     $check_user="SELECT email, password FROM admin_profile WHERE email=:email AND password=:password";
     $stmt = $db->prepare($check_user);
     $stmt->execute(['email' => $email, 'password' => $password]);
     $user = $stmt->fetch();

     if($user)
      {
       session_start();
       $_SESSION['email']=$email;
       header("location:../Admin/view/dashboard.php");
      }else
      {
       return "Your Password is wrong";
      }

   }
   else
   {
     return "Your Email is not exist";
   }
}
?>