<?php

function listMovies($movies) {
  foreach($movies as $movie) {
    echo "Movie: $movie\n";
  }
}

$movies = ["Titanic", "Avatar", "The Lord Of The Rings"];
listMovies($movies);