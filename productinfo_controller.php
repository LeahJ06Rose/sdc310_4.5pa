<?php
require_once('../model/productinfo_db.php');

function get_products()
{
    $product_rows = get_all_products();
    $products = array();

    if($product_rows) {
        $index = 0;
        //if query was successful, fill the users array
        while($row = mysqli_fetch_array($product_rows)) {
            $products[$index]["ProductNo"] = $row["ProductNo"];

            $products[$index]["Products"] = $row["ProductNo"];
            $products[$index]["Name"] = $row["Name"];
            $products[$index]["Type"]= $row["Type"];
            $index++;
        }
    }

    return $products;
}

?>