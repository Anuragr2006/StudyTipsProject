<?php
$message = "";
$error = "";
$tips = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        if (isset($_POST["greet"])) {

            $name = trim($_POST["name"]);

            $url = "http://" . $_SERVER['HTTP_HOST'] .
                   dirname($_SERVER['PHP_SELF']) .
                   "/api/greet.php?name=" . urlencode($name);

            $json = @file_get_contents($url);

            if ($json === false) {
                throw new Exception("API Connection Failed");
            }

            $data = json_decode($json, true);

            if (!$data) {
                throw new Exception("Invalid JSON");
            }

            $message = htmlspecialchars($data["message"]);
        }

        if (isset($_POST["tips"])) {

            $url = "http://" . $_SERVER['HTTP_HOST'] .
                   dirname($_SERVER['PHP_SELF']) .
                   "/api/list.php";

            $json = @file_get_contents($url);

            if ($json === false) {
                throw new Exception("API Connection Failed");
            }

            $tips = json_decode($json, true);

            if (!$tips) {
                throw new Exception("Invalid JSON");
            }
        }

    } catch (Exception $e) {
        $error = "Sorry! Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Study Tips API Project</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- Registered Email: ak9910950@gmail.com -->

<div class="container">

<h1>📚 Study Tips API</h1>

<p class="subtitle">
Learn smarter with PHP APIs.
</p>

<form method="POST">

<input
type="text"
name="name"
placeholder="Enter Your Name">

<br><br>

<button type="submit" name="greet">
Get Greeting
</button>

<button type="submit" name="tips">
Get Study Tips
</button>

</form>

<?php

if($message){
    echo "<p class='success'>$message</p>";
}

if($error){
    echo "<p class='error'>$error</p>";
}

if(!empty($tips)){

echo "<div class='tips'>";

echo "<h2>📖 Study Tips</h2>";

echo "<ul>";

foreach($tips as $tip){

echo "<li>" . htmlspecialchars($tip) . "</li>";

}

echo "</ul>";

echo "</div>";

}

?>

<hr>

<p class="about">

<b>Project Description</b>

<br><br>

This project demonstrates how PHP APIs work.

The <b>greet.php</b> endpoint accepts a name using
<b>$_GET</b> and returns a JSON greeting.

The <b>list.php</b> endpoint returns a list of study tips
in JSON format.

The main page calls the APIs using
<b>file_get_contents()</b>,
reads the JSON using
<b>json_decode()</b>,
and safely displays the output using
<b>htmlspecialchars()</b>.

</p>

</div>

</body>

</html>