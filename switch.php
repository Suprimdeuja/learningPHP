<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  method="POST" action="index.php">
    <select name="dropdown" id="dropdown">
        <option value="Sunday">Sunday</option>
        <option value="Monday">Monday</option>
        <option value="tuesday">tuesday</option>
        <option value="wednesday">wednesday</option>
        <option value="Thursday">Thursday</option>
        <option value="Friday">Friday</option>
        <option value="Saturday">Saturday</option>
    </select>
    <input type="submit">
    </form>
    <?php
      $value= $_POST['dropdown'];
      switch($value){
        case "Sunday":
           echo "today i am goona make fried rice";
           break;

        case "Monday":
            echo "i am goonna play soccor";
            break;
        
        case "tuesday":
            echo "i am goonna study";
            break;
        
        case "wednesday":
            echo "i am going to college";
            break;
        
        case "Thursday":
            echo "i am do household work";
            break;
        
        case "Friday":
            echo "got to friday home";
            break;
        
        case "Saturday":
            echo "today is rest day";
            break;
        
      }
    ?>
</body>
</html>


hdjfhksjhfkjshfj

<?php
 echo "git commit"
?>