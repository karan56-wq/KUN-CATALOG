<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "catalog";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM products WHERE name LIKE '%$search%' OR category LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM products";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>KUN Catalog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>🚀 KUN Catalog</h1>

<form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<div class="catalog">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        // Hardcoded product links
        if ($row['name'] == "Nike Air Max") {
            $img = "<img src='1st.png' alt='Nike Air Max'>";
            $link = "https://www.nike.com/in/t/air-max";
        } elseif ($row['name'] == "Adidas Ultraboost") {
            $img = "<img src='adidas.jpg' alt='Adidas Ultraboost'>";
            $link = "https://www.adidas.co.in/ultraboost";
        } elseif ($row['name'] == "Casio Watch") {
            $img = "<img src='cas.png' alt='Casio Watch'>";
            $link = "https://www.casio.com/";
        } elseif ($row['name'] == "Chanel Perfume") {
            $img = "<img src='chnel.png' alt='Chanel Perfume'>";
            $link = "https://www.chanel.com/";
        } elseif ($row['name'] == "Levi’s Jeans") {
            $img = "<img src='levis.png' alt='Levi’s Jeans'>";
            $link = "https://www.levi.in/";
        } elseif ($row['name'] == "Adidas Superstar") {
            $img = "<img src='adidas.jpg' alt='Adidas Superstar'>";
            $link = "https://www.adidas.co.in/superstar";
        } 
         elseif ($row['name'] == "Rolex Submariner") {
            $img = "<img src='4k.jpg' alt='Rolex'>";
            $link = "https://www.rolex.com/en-us";
        }

         elseif ($row['name'] == "Levi's Jeans") {
            $img = "<img src='levis.png' alt='Jeans'>";
            $link = "https://levi.in/collections/sale?msclkid=f172fe74bfbf19d0739796d4380166bf&utm_source=bing&utm_medium=cpc&utm_campaign=MCS_IN_EC_Steal_Deals_25H2_Q3-Q4_EX_BR_SEA_ROAS_en_Prospecting_Conversion_Sales_Bottom_Funnel_10_June_2025_CAM-9134_JUL_Tar-9&utm_term=levis&utm_content=LEV_ALL_Core_Exact_Broad";
        }

         elseif ($row['name'] == "Chanel No. 5") {
            $img = "<img src='new.jpeg' alt='Adidas Superstar'>";
            $link = "https://www.chanel.com/in/";
        }
        else {
            $img = "<img src='images/default.jpg' alt='Default Image'>";
            $link = "#";
        }

        // Clickable product card
        echo "<a href='$link' target='_blank' class='product-card'>";
        echo $img;
        echo "<div class='product-name'>" . htmlspecialchars($row['name']) . "</div>";
        echo "<div class='product-price'>$" . number_format($row['price'], 2) . "</div>";
        echo "</a>";
    }
} else {
    echo "<p>No products found.</p>";
}
$conn->close();
?>
</div>

</body>
</html>
