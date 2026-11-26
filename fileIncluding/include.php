<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>File Including</title>
</head>
<body>
  <!-- The difference between include and require lies in the fact
    that require exits the program with an error 
    when something goes wrong.
    Include just throws a warning when something goes wrong.
  -->
  <div class="menu">
    <?php include 'nav-menu.php'; ?>
  </div>
  <h1>Welcome to my home page!</h1>
  <?php include 'variables.php';
  echo "I have a $color $car.";
  ?>
  <p>Some more text.</p>
  <?php include 'footer.php'; ?>
</body>
</html>