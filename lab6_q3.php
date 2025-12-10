<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q3</title>
</head>
<body>
    <?php
        // Define the function
        function calculateArea($width, $height) {
            return $width * $height;
        }

        // Call the function with values (e.g., 4 and 2)
        $width = 4;
        $height = 2;
        $area = calculateArea($width, $height);

        // Display the output as requested in the lab manual
        echo "The area of a rectangle with a width of $width and $height is $area";
    ?>
</body>
</html>