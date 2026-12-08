<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
        //Exercise 1
        //Create the following indexed array of product categories and display each value with foreach:

       $categories = ["Laptops", "Phones", "Accessories", "Audio"];
       foreach ($categories as $category) {
        echo $category . "<br>";
       }

        //Exercise 2
        //Create one product as an associative array. Use meaningful keys for the product fields:

       $product = [
    "name" => "Wireless Mouse",
    "price" => "850",
    "stock" => "12"
];
foreach($product as $key => $value){
    echo $key .": ". $value . "<br>";
}
        //Exercise 3
        //Create a catalogue containing at least five products. Each product must be an associative array with the same fields: id, name, 
        //category, price and stock.

        $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"mobile", "category"=>"Accesories", "price"=>15000, "stock"=>19],
    ["id"=>104, "name"=>"otg", "category"=>"Accesories", "price"=>100, "stock"=>8],
    ["id"=>105, "name"=>"earphone", "category"=>"Accesories", "price"=>666, "stock"=>5]

];
foreach($products as $product){
    echo Id:
}



    ?>
</body>
</html>
