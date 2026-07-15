<!DOCTYPE html>
<html>
<head>
    <title>Download File using PHP</title>
</head>
<body>

    <h2>Download File From Here:</h2>
    <a href="download1.php?file=Invoice.pdf">Click Here</a>

    </body>
    </html>

    <?php
    if (!empty($_GET['file']))
     {
        $filename = basename($_GET['file']);
        $filepath = 'images/' . $filename; 
        if (!empty($filename) && file_exists($filepath)) {

            //Define Headers
            header("Cache-Control: public");
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=" . $filename);
            header("Content-Type: application/zip");
            header("Content-Transfer-Encoding: binary");

            readfile($filepath);
            exit;

        }
         else {
            echo "This File does not exist.";
        }
    }

    ?>

