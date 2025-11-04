<?php

// Array with names
$a[] = "Anna";
$a[] = "Brittany";
$a[] = "Cinderella";
$a[] = "Diana";
$a[] = "Fiona";
$a[] = "Hege";
$a[] = "Inga";
$a[] = "Johanna";
$a[] = "Kitty";
$a[] = "Linda";
$a[] = "Nina";
$a[] = "Ophelia";
$a[] = "Petunia";
$a[] = "Amanda";
$a[] = "Raquel";
$a[] = "Cindy";
$a[] = "Doris";
$a[] = "Eve";
$a[] = "Evita";
$a[] = "Sunniva";
$a[] = "Tove";
$a[] = "Unni";
$a[] = "Violet";
$a[] = "Liza";
$a[] = "Elizabeth";
$a[] = "Ellen";
$a[] = "Wenche";
$a[] = "Vicky";

// Get the 'q' parameter from the URL request
$q = $_REQUEST["q"];

$hint = "";

// Lookup all hints from array if $q is not empty
if ($q !== "") {
    // Convert input to lowercase for case-insensitive comparison
    $q = strtolower($q);
    $len = strlen($q);
    foreach ($a as $name) {
        // Check if the input matches the beginning of any name (case-insensitive)
        if (stristr($q, substr($name, 0, $len))) {
            // If hint is empty, set it to the current name
            if ($hint === "") {
                $hint = $name;
            } else {
                // Otherwise, append the name to the hint string
                $hint .= ", $name";
            }
        }
    }
}

// Output "no suggestion" if no hint was found, otherwise output the matched names
echo $hint === "" ? "no suggestion" : $hint;
