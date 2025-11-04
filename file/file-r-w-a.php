<!DOCTYPE html>
<html>

<body>



    <?php
    // $myfile = fopen("note.txt", "r") or die("Unable to open file!");
    // // echo fread($myfile, filesize("note.txt"));
    // // fclose($myfile);

    // echo fgets($myfile);
    // fclose($myfile);
    ?>

    <?php
    $myfile = fopen("note.txt", "a") or die("Unable to open file!");
    $txt = "A\n\n\n\n";
    fwrite($myfile, $txt);
    $txt = "B\n";
    fwrite($myfile, $txt);
    $txt = "C\n";
    fwrite($myfile, $txt);
    $txt = "D\n";
    fwrite($myfile, $txt);
    fclose($myfile);
    ?>

    <?php
    $myfile = fopen("note.txt", "r") or die("Unable to open file!");
    // Output one line until end-of-file
    while (!feof($myfile)) {
        echo fgets($myfile) . "<br>";
    }
    ?>

</body>

</html>