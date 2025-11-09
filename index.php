<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exploring WordPress Customization</title>
</head>
<body>

    <h1>Exploring WordPress Customization</h1>
    <p>Joshua Bailey</p>
    <p><?php echo date("F j, Y"); ?></p>

    <?php
        // PHP variables
        $siteName = "My Absolutley Incredible WP Site";  // string
        $pageCount = 1;                                  // integer
        $isCachingEnabled = true;                        // boolean

        // User-defined function
        function describeSite($name, $count) {
            return "The site '$name' currently has $count pages.";
        }

        // Output result in an H2
        echo "<h2>" . describeSite($siteName, $pageCount) . "</h2>";

        // Echo comparing JavaScript and PHP
        echo "<p>JavaScript runs mainly in the browser and updates content without refreshing the page, while PHP runs on the server and generates the page before it's sent to the browser.</p>";
    ?>

</body>
</html>
