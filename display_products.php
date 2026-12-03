<?php
    require_once('../controller/productinfo_controller.php');
    require_once('../controller/productinfo_controller.php');
    $prod_arr = get_products();
?>
<style>
    table {
        border-spacing: 5px;
    }
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    th, td {
        padding: 15px;
        text-align: center;
    }
    th {
        background-color: lightskyblue;
    }
    tr:nth-child(even) {
        background-color:whitesmoke;
    }
    tr:nth-child(odd) {
        background-color: lightgrey;
    }
</style>

<html>
    <head>
        <title>sdc310 Week 4 PA - Leah Jones</title>
    </head>

    <body>
        <h2>Current Products: </h2>
        <table>
            <tr style="font-size:large;">
                <th>Product #</th>
                <th>Name</th>
                <th>Type</th>
            </tr>
            <?php foreach($prod_arr as $products):;?>
                <tr>
                    <td><?php echo $products["ProductNo"];?></td>
                    <td><?php echo $products["Name"];?></td>
                    <td><?php echo $products["Type"];?></td>
                </tr>
            <?php endforeach;?>
        </table>
    </body>
</html>