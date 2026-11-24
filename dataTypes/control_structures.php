<?php
$movieName = "Titanic"; // string
$featuringYear = 1998; // integer
$rentPrice = 2.99; // float
$aleradySeen = true; // boolean

if ($rentPrice > 15) {
  echo "The rent is too expensive!";
} elseif ($rentPrice > 5) {
  echo "The rent price is reasonable.";
} else {
  echo "This rent is pratically free, shut up your mouth and TAKE IT!!!";
}