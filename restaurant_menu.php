<?php
// ⭐️ FIX 1: ADD SESSION START ⭐️
// This is necessary for the add_to_cart.php script to work.
session_start(); 

// --- 1. DEFINING THE MENU DATA ---

// This array holds the menu structure for all 10 restaurants.
// The key is the ID used in the URL (e.g., ?id=spicevilla).
$all_menus = [
    'spicevilla' => [
        'name' => 'Spice Villa',
        'image_banner' => 'images/res1.jpeg',
        'top_section_title' => 'Top Sellers',
        'full_section_title' => 'Full Menu',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
           ['id' => 101, 'name' => 'Butter Chicken', 'price' => 220, 'image' => 'butter_chicken.jfif'],
            ['id' => 102, 'name' => 'Paneer Tikka', 'price' => 180, 'image' => 'paneer_tikka.jfif'],
            ['id' => 103, 'name' => 'Chicken Biryani', 'price' => 250, 'image' => 'chicken_biryani.jfif'],
            ['id' => 104, 'name' => 'Masala Dosa', 'price' => 80, 'image' => 'masala_dosa.jfif'],
            ['id' => 105, 'name' => 'Veg Pulao', 'price' => 120, 'image' => 'veg_pulao.jfif'],
            ['id' => 106, 'name' => 'Naan Basket', 'price' => 90, 'image' => 'nan_basket.jfif'],
            ['id' => 107, 'name' => 'Chicken Curry', 'price' => 200, 'image' => 'chicken_curry.jfif'],
        ]
    ],
    'pizzapalace' => [
        'name' => 'Pizza Palace',
        'image_banner' => 'images/res2.avif',
        'top_section_title' => 'Pizza Favorites',
        'full_section_title' => 'Sides & Drinks',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 201, 'name' => 'Margherita Pizza', 'price' => 450, 'image' => 'margherita_pizza.jfif'], 
            ['id' => 202, 'name' => 'Pepperoni Pizza', 'price' => 550, 'image' => 'pepperoni_pizza.jfif'], 
            ['id' => 203, 'name' => 'Garlic Knots', 'price' => 150, 'image' => 'garlic_knots.jfif'], 
            ['id' => 204, 'name' => 'Supreme Veggie', 'price' => 480, 'image' => 'supreme_veggie.jfif'], 
            ['id' => 205, 'name' => 'Coke (L)', 'price' => 80, 'image' => 'coke.jfif'], 
        ]
    ],
    'burgerhub' => [
        'name' => 'Burger Hub',
        'image_banner' => 'images/res3.jpg',
        'top_section_title' => 'Top Burgers',
        'full_section_title' => 'Fries & Combos',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 301, 'name' => 'BBQ Chicken Burger', 'price' => 380, 'image' => 'bbq_chicken_burger.jfif'], 
            ['id' => 302, 'name' => 'Crispy Zinger', 'price' => 350, 'image' => 'crispy-burger.jpeg'], 
            ['id' => 303, 'name' => 'Classic Veggie', 'price' => 290, 'image' => 'classic_veggie.jpg'], 
            ['id' => 304, 'name' => 'Peri Peri Fries', 'price' => 150, 'image' => 'peri_peri_fries.png'], 
        ]
    ],
    'chillcafe' => [
        'name' => 'Chill Café',
        'image_banner' => 'images/res4.jpg',
        'top_section_title' => 'Hot Beverages',
        'full_section_title' => 'Snacks & Desserts',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 401, 'name' => 'Cappuccino', 'price' => 180, 'image' => 'cappuccino.jfif'], 
            ['id' => 402, 'name' => 'Cold Brew Coffee', 'price' => 220, 'image' => 'cold_brew_coffee.jfif'], 
            ['id' => 403, 'name' => 'Chocolate Muffin', 'price' => 150, 'image' => 'chocolate_muffin.jfif'], 
            ['id' => 404, 'name' => 'Veg Sandwich', 'price' => 180, 'image' => 'veg_sandwich.jfif'], 
        ]
    ],
    'royalbiryani' => [
        'name' => 'Royal Biryani',
        'image_banner' => 'images/res5.jpg',
        'top_section_title' => 'Signature Biryanis',
        'full_section_title' => 'Curries & Sides',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 501, 'name' => 'Mutton Biryani', 'price' => 400, 'image' => 'mutton_biryani.jfif'], 
            ['id' => 502, 'name' => 'Chicken Biryani', 'price' => 350, 'image' => 'chicken_biryani.jfif'], 
            ['id' => 503, 'name' => 'Veg Biryani', 'price' => 250, 'image' => 'veg_biryani.jfif'], 
        ]
    ],
    'tandooritreats' => [
        'name' => 'Tandoori Treats',
        'image_banner' => 'images/res6.jpg',
        'top_section_title' => 'Tandoor Specials',
        'full_section_title' => 'Main Course',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 601, 'name' => 'Tandoori Chicken', 'price' => 300, 'image' => 'tandoori_chicken.jfif'], 
            ['id' => 602, 'name' => 'Seekh Kebab', 'price' => 280, 'image' => 'seekh_kebab.jfif'], 
            ['id' => 603, 'name' => 'Daal Makhani', 'price' => 180, 'image' => 'daal_makhani.jfif'], 
        ]
    ],
    'asianbowl' => [
        'name' => 'Asian Bowl',
        'image_banner' => 'images/res7.jpg',
        'top_section_title' => 'Noodle Bowls',
        'full_section_title' => 'Appetizers',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 701, 'name' => 'Veg Hakka Noodles', 'price' => 220, 'image' => 'veg_hakka_noodles.jfif'], 
            ['id' => 702, 'name' => 'Chicken Manchurian', 'price' => 320, 'image' => 'chicken_manchurian.jfif'], 
        ]
    ],
    'sweethouse' => [
        'name' => 'Sweet House',
        'image_banner' => 'images/res8.jpg',
        'top_section_title' => 'Indian Sweets',
        'full_section_title' => 'Cakes & Pastries',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 801, 'name' => 'Gulab Jamun (2pcs)', 'price' => 100, 'image' => 'gulab_jamun.jfif'], 
            ['id' => 802, 'name' => 'Rasgulla (2pcs)', 'price' => 100, 'image' => 'rasgulla.jfif'], 
        ]
    ],
    'seafoodbay' => [
        'name' => 'Seafood Bay',
        'image_banner' => 'images/res9.jpg',
        'top_section_title' => 'Fish Specials',
        'full_section_title' => 'Shellfish',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 901, 'name' => 'Grilled Fish Fillet', 'price' => 650, 'image' => 'grilled_fish_fillet.jfif'], 
            ['id' => 902, 'name' => 'Prawn Curry', 'price' => 750, 'image' => 'prawn_curry.jfif'], 
        ]
    ],
    'healthygreens' => [
        'name' => 'Healthy Greens',
        'image_banner' => 'images/res10.jpg',
        'top_section_title' => 'Salads',
        'full_section_title' => 'Smoothies',
        'menu' => [
            // ⭐️ FIX: Added 'image' key to all items ⭐️
            ['id' => 1001, 'name' => 'Caesar Salad', 'price' => 350, 'image' => 'caesar_salad.jfif'], 
            ['id' => 1002, 'name' => 'Green Smoothie', 'price' => 200, 'image' => 'green_smoothie.jfif'], 
        ]
    ],
];
// --- 2. GETTING THE CURRENT RESTAURANT DATA ---

// Get the restaurant ID from the URL (e.g., 'spicevilla' from ?id=spicevilla)
$restaurant_id = $_GET['id'] ?? 'spicevilla'; 

// Check if the ID is valid, otherwise set a default
if (!isset($all_menus[$restaurant_id])) {
    $restaurant_id = 'spicevilla'; 
}

$current_restaurant = $all_menus[$restaurant_id];
$menu_items = $current_restaurant['menu'];

// Split menu for the two sections (Top Sellers / Full Menu)
$top_sellers = array_slice($menu_items, 0, 3); // First 3 items
$full_menu = array_slice($menu_items, 3);      // Remaining items

// Get the restaurant name for the title and H1 tag
$restaurant_name = $current_restaurant['name'];
$banner_image = $current_restaurant['image_banner'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $restaurant_name; ?> - Menu</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* CSS is loaded here, using PHP for dynamic background image */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }

        .header-banner {
            /* Dynamic Background Image using PHP */
            background-image: url('<?php echo $banner_image; ?>'); 
            background-size: cover;
            background-position: center;
            height: 300px;
            position: relative;
        }
        
        /* --- ALL OTHER CSS STYLES (UNCHANGED) --- */
        .header-overlay {
            background: rgba(0, 0, 0, 0.5);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-overlay h1 {
            color: white;
            font-size: 48px;
            font-weight: 600;
        }

        .section-title {
            font-size: 32px;
            margin-top: 30px;
            text-align: center;
            font-weight: 600;
            color: #d35400;
        }

        .menu-container {
            width: 80%;
            margin: auto;
            margin-top: 20px;
        }

        .menu-box {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-left: 6px solid #d35400;
        }

        .menu-box h3 {
            margin: 0;
            font-size: 22px;
            color: #e67e22;
        }
        
        .item-info {
            display: flex; 
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .price {
            font-weight: 600;
            color: #d35400; 
            font-size: 20px;
        }

        .add-to-cart-btn {
            display: block; 
            width: 100%;
            padding: 10px;
            background-color: #f54e42; 
            color: white;
            border: none;
            border-radius: 4px;
            text-align: center;
            cursor: pointer;
            font-size: 16px;
            font-weight: 400;
            transition: background-color 0.3s;
        }

        .add-to-cart-btn:hover {
            background-color: #d33c30;
        }

        .back-btn {
            display: inline-block;
            margin: 20px auto;
            padding: 12px 25px;
            background-color: #e67e22;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 18px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background-color: #d35400;
        }
    </style>
</head>

<body>

    <div class="header-banner">
        <div class="header-overlay">
            <h1><?php echo $restaurant_name; ?></h1>
        </div>
    </div>

    <h2 class="section-title"><?php echo $current_restaurant['top_section_title']; ?></h2>

    <div class="menu-container">

        <?php foreach ($top_sellers as $item): ?>
        <div class="menu-box">
            <div class="item-info">
                <h3><?php echo $item['name']; ?></h3>
                <p class="price">₹<?php echo $item['price']; ?></p>
            </div>
            <button 
                class="add-to-cart-btn" 
                data-item-id="<?php echo $item['id']; ?>"           
                data-item-name="<?php echo htmlspecialchars($item['name']); ?>" 
                data-item-price="<?php echo $item['price']; ?>"
                data-item-code="<?php echo $restaurant_id; ?>"
                data-item-image="<?= htmlspecialchars($item['image'] ?? 'default_dish.jpg') ?>"> 
                Add to Cart
            </button>
        </div>
        <?php endforeach; ?>

    </div>
    <h2 class="section-title"><?php echo $current_restaurant['full_section_title']; ?></h2>

<div class="menu-container"> 

    <?php foreach ($full_menu as $item): ?>
    <div class="menu-box menu-item-card"> 
        <div class="menu-item-image">
            <img src="images/dishes/<?= htmlspecialchars($item['image'] ?? 'default_dish.jpg') ?>" 
                        alt="<?= htmlspecialchars($item['name']) ?>">
        </div>

        <div class="item-info">
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <p class="price">₹<?= htmlspecialchars($item['price']) ?></p>
        </div>
        
        <button class="add-to-cart-btn" 
            data-item-id="<?= htmlspecialchars($item['id']) ?>"
            data-item-name="<?= htmlspecialchars($item['name']) ?>"
            data-item-price="<?= htmlspecialchars($item['price']) ?>"
            data-item-image="<?= htmlspecialchars($item['image'] ?? 'default_dish.jpg') ?>" 
            data-item-code="<?= htmlspecialchars($restaurant_id) ?>" 
            type="button">
            Add to Cart
        </button>

    </div>
    <?php endforeach; ?>

</div>
    
    <center>
        <a href="restaurants.php" class="back-btn">← Back to Restaurants</a>
    </center>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
    const cartButtons = document.querySelectorAll('.add-to-cart-btn');

    cartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.getAttribute('data-item-id');
            const itemName = this.getAttribute('data-item-name');
            const itemPrice = this.getAttribute('data-item-price');
            const itemCode = this.getAttribute('data-item-code');
            
            // ⭐️ This is correctly reading the image attribute ⭐️
            const itemImage = this.getAttribute('data-item-image'); 
            
            // 2. Send the data to the server using the Fetch API (AJAX)
            fetch('add_to_cart.php', { 
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    pid: itemId,
                    pname: itemName,
                    pprice: parseFloat(itemPrice), 
                    pcode: itemCode,
                    // ⭐️ Using the retrieved image variable ⭐️
                    pimage: itemImage })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' || data.status === 'info') {
                        alert(data.message);
                        // Optional: Reload the cart item count display here
                    } else {
                        alert(`Error adding to cart: ${data.message}`);
                    }
                })
                .catch(error => {
                    console.error('Network or communication error:', error);
                    alert('Could not connect to the server to add item.');
                });
            });
        });
    });
</script>

</body>
</html>