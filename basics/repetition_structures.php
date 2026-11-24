<?php

$movies = ["Titanic", "Avatar", "The Lord Of The Rings"];

echo "\nForeach method:\n";
// For each iterates referecing a variable as the current element
foreach ($movies as $movie) {
  echo "Movie: $movie\n";
}

echo "\nFor method:\n";

for ($index = 0; $index < count($movies); $index++) {
  echo "Movie $index: $movies[$index]\n";
}

$index = 0;
echo "\nWhile method:\n";

while ($index < count($movies)) {
  echo "Movie $index: $movies[$index]\n";
  $index++;
}

$index = 0;
echo "\nDo while method:\n";

do {
  echo "Movie $index: $movies[$index]\n";
  $index++;
} while ($index < count($movies));
