<?php
$name = 'Olórin';
$sentence = 'You Shall Not Pass!';
echo "Double quotes:\nAllow me to use special tags and variablies like $name\n";
echo 'Single quotes:\nThey dont allow me to use special tags or variables like $name';
echo "\n=== string functions ===";
echo "\nstrlen: ", strlen($name);
echo "\nstr_word_count: ", str_word_count($sentence);
echo "\nstr_contains: ", str_contains($sentence, 'Shall');
echo "\nstr_contains: ", str_contains($sentence, 'Should');
echo "\nstrpos: ", strpos($sentence, 'Shall');
echo "\nstr_starts_with: ", str_starts_with($sentence, 'You');
echo "\nstr_starts_with: ", str_starts_with($sentence, 'Shall');
echo "\nstr_ends_with: ", str_ends_with($name, 'n');
echo "\nstr_ends_with: ", str_ends_with($name, 'i');
echo "\nstrtoupper: ", strtoupper($sentence);
echo "\nstr_replace: ", str_replace("Pass!", "Dance!", $sentence);
echo "\nstrrev: ", strrev($sentence);
echo "\nexplode: ", print_r(explode(" ", $sentence));
?>