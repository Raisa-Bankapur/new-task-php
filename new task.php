<?php

// --------------------
// 1. Multidimensional Indexed Array
// --------------------
$details = array(
    array("john", "delhi", 22, "male"),
    array("sara", "mumbai", 21, "female")
);

// Add new array
$details[] = array("ash", "tokyo", 20, "male");

// Delete first array item (0th index)
unset($details[0]);

echo "<h3>All Cities:</h3>";
// Display only cities (index 1)
foreach ($details as $person) {
    echo $person[1] . "<br>";
}

// Display last array
echo "<h3>Last Record:</h3>";
print_r(end($details));


// --------------------
// 2. Multidimensional Associative Array
// --------------------
$product_details = array(
    array(
        "product_name" => "mobile",
        "price" => 10000,
        "date" => "05-01-2024",
        "address" => "bangalore"
    ),
    array(
        "product_name" => "laptop",
        "price" => 50000,
        "date" => "04-01-2024",
        "address" => "mysore"
    )
);

// Add new product
$product_details[] = array(
    "product_name" => "tv",
    "price" => 2000,
    "date" => "06-01-2024",
    "address" => "hubli"
);

// Delete first item
unset($product_details[0]);

// Display product name for date = 06-01-2024
echo "<h3>Product on 06-01-2024:</h3>";
foreach ($product_details as $product) {
    if ($product["date"] == "06-01-2024") {
        echo $product["product_name"];
    }
}

// Display last array
echo "<h3>Last Product:</h3>";
print_r(end($product_details));

?>