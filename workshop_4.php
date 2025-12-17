<?php

?>


<!DOCTYPE html>

<form action="backend.php" method="POST"> <!--action tells the form where to send the data when the user clicks Submit..method decides how the data is sent. POST sends data in the request body, hidden from the URL. GET sends data in the URL: -->
    
    <input name="email" placeholder="Username or Email"></br></br> <!-- Name creates a variable and stores the data of the input field in it and sends that variable to the backend -->
    <input name="password" placeholder="Password" type="password"></br></br>
    <input name="confirmPassword" placeholder="Confirm Password" type="password"></br></br>
    <button type="submit">Submit</button>
</form>



</html>