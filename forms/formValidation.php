<?php
$nameErr = $emailErr = $genderErr = $websiteErr = "";
$name = $email = $gender = $comment = $website = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST["name"])) {
    $nameErr = "name is required";
  } else {
    $name = test_input($_POST["name"]);
    if (!preg_match("/^[a-zA-Z' ]*$/", $name)) {
      $name = "";
      $nameErr = "Only letters and white space allowed";
    }
  }
  
  if (empty($_POST["email"])) {
    $emailErr = "email is required";
  } else {
    $email = test_input($_POST["email"]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $email = "";
      $emailErr = "Invalid email format";
    }
  }

  if (empty($_POST["website"])) {
    $websiteErr = "website is required";
  } else {
    $website = test_input($_POST["website"]);
    if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$website)) {
      $website = "";
      $websiteErr = "Invalid URL";
    }
  }

  if (empty($_POST["comment"])) {
    $comment = "";
  } else {
    $comment = test_input($_POST["comment"]);
  }

  if (empty($_POST["gender"])) {
    $genderErr = "gender is required";
  } else {
    $gender = test_input($_POST["gender"]);
  }
}

function test_input($data) {
  $data = trim($data); // removes side spaces
  $data = stripslashes($data); // removes slashes
  $data = htmlspecialchars($data); // sanitizes the data
  return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Validation</title>
  <style>
    .error {color: #FF0000;}
  </style>
</head>
<body> <!-- the htmlspecialchars converts special characters and avoid XSS attacks -->
  <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Name: <input 
      type="text" 
      name="name" 
      id="name" 
      value="<?php echo $name ?>" 
    />
    <span class="error"><?php if ($nameErr) echo "* " . $nameErr; ?></span><br><br>

    E-mail: <input 
      type="text" 
      name="email" 
      id="email"
      value="<?php echo $email ?>" 
    />
    <span class="error"><?php if ($emailErr) echo "* " . $emailErr; ?></span><br><br>

    Website: <input 
      type="text" 
      name="website" 
      id="website"
      value="<?php echo $website ?>"
    />
    <span class="error"><?php if ($websiteErr) echo "* " . $websiteErr; ?></span><br><br>

    Comment: <textarea 
      name="comment" 
      rows="5" 
      cols="40"
    ><?php echo $comment ?></textarea><br><br>

    Gender: 
      <input 
        <?php if (isset($gender) && $gender == 'female') echo "checked"; ?>
        type="radio" 
        name="gender" 
        value="female"
      >Female</input>
      <input 
        <?php if (isset($gender) && $gender == 'male') echo "checked"; ?>
        type="radio" 
        name="gender" 
        value="male"
      >Male</input><br>
    <span class="error"><?php if ($genderErr) echo "* " . $genderErr; ?></span><br><br>
    
    <input type="submit" name="submit" value="Submit"/>
  </form>

  <?php
    echo "<h2>Your Input:</h2>";
    echo $name;
    echo "<br>";
    echo $email;
    echo "<br>";
    echo $website;
    echo "<br>";
    echo $comment;
    echo "<br>";
    echo $gender;
  ?>
</body>
</html>