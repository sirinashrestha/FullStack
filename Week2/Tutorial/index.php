<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <?php
    require_once "function.php";
    ?>

    <h1>Week 2 - Advanced PHP</h1>

    <p>Full Stack Web Development - Week 2 Tutorial</p>
     <h2>Exercise 1</h2>
    <?php
        // Your remaining PHP code will go here.
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    foreach ($categories as $i) {
    	echo $i ."<br>";
    }
    ?>
    <br>

    <h2>Exercise 2</h2>
    <?php
    $product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
	];
	foreach ($product as $key => $value) {
		echo "$key : $value ". "<br>";	
	}
    ?>
    <br>

    <h3>Exercise 3 </h3>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>32],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>18]
	];

    foreach ($products as $product) {
    	echo "<br>" ."id:" . $product["id"] . "<br>";
    	echo "name:" . $product["name"] . "<br>";
    	echo "category:" . $product["category"] . "<br>";
    	echo "price:" . $product["price"] . "<br>";
    	echo "stock:" . $product["stock"] . "<br>";
    }
    ?>
    <br>

    <h3>Exercise 4</h3>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>32],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>18]
	];
	$i = array_filter($products, 
		fn($product) => $product["price"]>500);
	foreach ($i as $product) {
		echo $product["name"] . " - " . $product["price"] . "<br>";
		// code...
	}
    ?>
    <br>

    <h3>Exercise 5</h3>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>8],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>7]
	];
	$names = array_map(
        fn($product) => $product["name"],
        $products
    );

    foreach ($names as $name) {
        echo $name . "<br>";
    }
    ?>
    <br>

    <h3>Exercise 6</h3>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>8],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>7]
    ];
    $total = array_reduce(
        $products,
        fn($accumulator, $product) =>
            $accumulator + ($product["price"] * $product["stock"]),
        0
    );
    echo "Total value of stock: Rs. " . $total;
    ?>
    <br>

    <h3>Exercise 7</h3>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>8],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>7]
    ];
      $reversedProducts = array_reverse($products);

    echo "<h3>Reversed Product Catalogue</h3>";

    foreach ($reversedProducts as $product) {
        echo "ID: " . $product["id"] . "<br>";
        echo "Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br><br>";
    }
    ?>
    <br>

    <h2>Function</h2>
    <h3>Exercise 8</h3>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>8],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>7]
    ];

    foreach ($products as $product) {
        echo $product["name"] . " : ";
        echo formatPrice($product["price"]) . "<br>";
    }
    ?>
    <br>

    <h3>Exercise 9</h3>

    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id" =>103, "name"=>"Moniter", "category"=> "Accessories", "price"=> 450, "stock"=>8],
    ["id" =>104, "name"=>"Speaker", "category"=> "Accessories", "price"=> 950, "stock"=>10],
    ["id" =>105, "name"=>"Keyboard", "category"=> "Accessories", "price"=> 555, "stock"=>7]
    ];

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $product) {
        echo $product["name"] . " - ";
        echo formatPrice($product["price"]) . "<br>";
    }
    ?>

</body>
</html>

