<?php
include 'reg.php';
?>
<?php
   if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $num = $_POST['num'];

    if(!empty($name) && !empty($email) && !empty($num)) {
        $sql = "INSERT INTO member (name, email,phoneNumber) VALUES ('$name' , '$email','$num')";
        if($conn -> query(query: $sql) === TRUE) {
            echo "<p style='color:green;'>New record created succesfully</p>";
        }
        else{
            echo"<p style='color:red;'>Error:".$conn -> error. "</p>";
        }
    }
    else{
        echo "<p style='color:red;'> Please fill the fields </p>";
    }
   }

   $result = $conn -> query(query:"SELECT * FROM member" ); // tablename that u created

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memeber registrartion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> <div class="container">
        <h1>library member registration</h1>
        <h2>member registrarion</h2>
        <form action="index.php" id="myForm" method="POST">
            <div class="one">
                <label for="name">name</label>
                <input type="text" placeholder="john Doe" name="name" id="name" required>
            </div>
            <div class="one">
                <label for="email">email</label>
                <input type="email" placeholder="joh@gmail.com" name="email" id="email" required>
            </div>
            <div class="one">
                <label for="num">phone number</label>
                <input type="number" placeholder="622222222" name="num" id="num" required>
            </div>
            <div class="btn">
                <button type="submit">Register</button>
                <button type="reset">Reset</button>
            </div>
    </form>
    </div>
   
    <script src="script1.js"></script>
    
</body>
</html>