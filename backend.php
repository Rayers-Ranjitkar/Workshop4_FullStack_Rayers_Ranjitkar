<?php
$email = $_POST["email"]; /* It is a super-global array. A superglobal array is a built-in PHP variable that is automatically created and accessible everywhere in your code. $_POST stores key → value pairs, like a dictionary. $POST = array("username" => "Alice",  "email" => "alice@example.com") , the thing we have created name=" " in the form, ho tei variable name chahi key bhayera bascha and input field ko value chahi value bhayera bascha in this array like this and just by using the keyname we can access it */
$password = $_POST["password"]; 
$confirmPassword = $_POST["confirmPassword"]; 

echo"User Login Data:<br><br>";
echo("Email: $email <br>" ); //PHP allows us to put variables directly inside double-quoted strings:
echo("Password: $password <br>" );


//Form Validation...............................................................................
//Check if input fields are empty
if (empty($email)) {
    die ("<script>alert('Email cannot be empty!');</script>"); //die as i want the program to not execute anymore
} elseif (empty($password)) {
    die ("<script>alert('Password cannot be empty!');</script>");
} elseif (empty($confirmPassword)) {
    die ("<script>alert('Confirm Password cannot be empty!');</script>");
}

//Validating the email
 $isValidEmail = false;
 $isValidPassword = false;
 $isValidConfirmPassword = false; 

if(filter_var($email,FILTER_VALIDATE_EMAIL) ){ //what runs first so first filter_var() runs and returns true or false. //FILTER_VALIDATE_EMAIL handles most standard email formats and is the easiest way. filter_var() is a built-in PHP function that filters a variable according to a specified filter. Its basic syntax is: filter_var($variable, $filter);.....................$filter → the type of validation or filter you want to apply (e.g., FILTER_VALIDATE_EMAIL)
    $isValidEmail = true;
}else{
    echo "<script>alert('Invalid email address! exact one (@ and .) is required. ');</script>";
}

//Validating password
if(strlen($password) < 8){
    echo "<script>alert('Passwords length should be atleast 8 characters.');</script>";
}else if(!preg_match('@[A-Z]@', $password)){  /* preg_match(pattern, string) is a PHP function that: Looks at the string you give it. Checks if any part of the string matches the regex pattern. Match character that is A-Z. returns true if there is atleast 1 match*/
    echo "<script>alert('Password should have atleast one upperCase letter.');</script>";
}else if(!preg_match('@[^\w]@',$password)){ /* [^\w]  literally means:  Match any single character that is NOT a letter, number, or underscore,.........^ inside the brackets → negates the character class, meaning “match anything not in this class.”....... \w → a shorthand in regex that matches letters (a–z, A–Z), numbers (0–9), and underscore (_) only. This includes: ! @ # $ % ^ & * ( ) - + = { } [ ] | ; : , . ? / ~ and more.  */
    echo "<script>alert('Password should have atleast one special character.');</script>";
}else{
    $isValidPassword=true;
}

if($password != $confirmPassword){
    echo "<script>alert('Password and confirm password should match.');</script>";
}else{
    $isValidConfirmPassword = true;
}

if($isValidEmail && $isValidPassword && $isValidConfirmPassword){ //wrong data was being stored too so added this at last-> if every input field is valid then only read and send data to the backend + atlast display the message
    //Last Task: Error handling for file exists or is writeable....................................................
    try {
        if (!file_exists("users.json")) {
            throw new Exception("users.json does not exist");
        }

        if (!is_readable("users.json")) {
            throw new Exception("users.json is not readable");
        }

        if (!is_writable("users.json")) {
            throw new Exception("users.json is not writable");
        }

    } catch (Exception $e) {
        //die("<script>alert('".$e->getMessage()."');</script>"); //if exists then only do the below tasks. oh so double quotes inside single quotes as single quotes stops the interpolation completly but we need interpolation as $e is an object and it won't auto-think it as a $variable even when used $ inside " " 
        $errMsg = $e->getMessage(); // (->) is like dot operator, but for php objects to access elements and methods
        die("<script>alert('$errMsg');</script>");
    }


    //Creating Users.json to store the ID and Password..............................................................
    $userData = [
        "email" => $email,
        "password" => $password
    ]; //Creating  array to store data and to send it to users.json

    $jsonConvertedUserData = json_encode($userData,JSON_PRETTY_PRINT); //array or object data lai json string ma lagedincha (as we need to store in a file)
    file_put_contents('users.json', $jsonConvertedUserData); //This checks if the file is readable and writeable or not


    //Reading the file contents and converting it into a php array...................................................
    $storedFileContents = file_get_contents("users.json");
    $userDataArr = json_decode($storedFileContents,true); //Without true, it decodes json into php object and not array //Json dai lai decodes and php array ma lagedincha only if true is passed, else it converts it to php object
    //print_r($userDataArr) ; 


    //Hashing the password and updating the users.json ..............................................................
    $hashedPassword = password_hash($userDataArr["password"],PASSWORD_DEFAULT); //PASSWORD_DEFAULT → uses the best available hashing algorithm
    //echo $hashedPassword;
    //Adding to the existing array obtained from users.json
    $userDataArr["hashedPassword"] = $hashedPassword;
    print_r($userDataArr) ;//printing the updated array
    //updating users.json with the updated array 
    $jsonConvertedUserData = json_encode($userDataArr,JSON_PRETTY_PRINT); 
    file_put_contents('users.json', $jsonConvertedUserData); 


    //Displaying the success message................................................................................
    echo"<div style='color: green; '>Registration Successful! Welcome $email</div>";
}
?>



