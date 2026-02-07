<!DOCTYPE html>
<html>
    <body>







  
       

    <?php
    



       if($_SERVER["REQUEST_METHOD"]=="POST"){
        $firstname=prompt_input($_POST["firstname"]);
        $lastname=prompt_input($_POST["lastname"]);
        $email=prompt_input($_POST["email"]);
        $gender=prompt_input($_POST["gender"]);
        $Comment=prompt_input($_POST["comment"]);

    }else{
         $firstname=$lastname=$email=$gender=$Comment="";
    }

    function prompt_input($info){
        $info=trim($info);
      $info=stripslashes($info);
      
      $info=htmlspecialchars($info);
      return($info);  
    }
    ?>

use Dom\Comment;
  <h2>php form handling & validation</h2>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            firstname:<input type="text" name="name"><br><br>
            lastname:<input type="text" name="name"><br><br>
            email:<input type="text" name="email"><br><br>
            Gender:
            <input type="radio" name="gender" value="female">female
            <input type="radio" name="gender" value="male">Male
            <input type="radio" name="gender" value="others">others<br><br>
            comment:<textarea name="comment" rows="5" cols="50"></textarea><br><br>
            <input type="submit" value="submit">
        </form>

   <?php


   echo $firstname;
   echo "<br>";
    echo $lastname;
    echo "<br>";
    echo $email;
    echo "<br>";
    echo $gender;
    echo "<br>";
    echo $Comment;

    ?>
     



    </body>

    <?php
    
   
    ?>
</html>