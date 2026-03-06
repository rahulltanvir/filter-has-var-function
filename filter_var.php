<?php

// if($_SERVER["REQUEST_METHOD"] == "POST"){

//     $email = $_POST['email'];

//     $email = filter_var($email, FILTER_SANITIZE_EMAIL);

//     if(filter_var($email, FILTER_VALIDATE_EMAIL)){
//         echo "Valid Email: ".$email;
//     }else{
//         echo "Invalid Email";
//     }

// }

If($_SERVER["REQUEST_METHOD"]=="POST"){
    $email=$_POST['email'];
    $email=filter_var($email,FILTER_SANITIZE_EMAIL);
    if(filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo "Valid Email : ".$email;
    }else{
        echo "Invalid Email";
    }
}

?>


<form method="post">
    <input type="text" name="email">
    <button type="submit">Submit</button>
</form>

