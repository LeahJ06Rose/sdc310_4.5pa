<?php
//Connect to MySQL
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Could not connect: " . mysqli_connect_error());
}
//Select the database
$DBName = "sdc310_wk4pa";
if (!mysqli_select_db($conn, $DBName)) {
    die("Could not select database: " . mysqli_error($DBConnect));
}
// Define the table name
$DBTable = "products";
$SQLString = "SHOW TABLES LIKE '$DBTable'";
$QueryResult = mysqli_query($conn, $SQLString);
if (!$QueryResult) {
    die("Unable to check table: " . mysqli_error($conn));
}
if (mysqli_num_rows($QueryResult) > 0) {
    echo "<p>The table $DBTable already exists!</p>";
}
else
{
    //Create the products table
    $SQLString = "CREATE TABLE products
    ( 
    ProductNo INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(50),
    Type VARCHAR(50)
    )";
    $QueryResult = mysqli_query($conn, $SQLString);

    if (!$QueryResult) {
        die("<p>Unable to create table.</p>"
        . "<p>Error Code: " . mysqli_errno($conn) . ": "
        . mysqli_error($conn) . "</p>");
    }
    echo "<p>Successfully created the table $DBTable!</p>";
}

//Close the connection
mysqli_close($conn);
?>