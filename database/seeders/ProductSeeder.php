<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['Book', 'Five People You Meet in Heaven', 'Eddie is an 83 year old maintenance worker at a seaside amusement park who believes his life amounted to very little. When he dies, he wakes up in the afterlife and discovers that heaven is not a place of clouds but a place where five people explain how his life touched theirs.', 210000, 25, 'products/book_The five people you meet in heaven.jpg'],
            ['Book', 'The Alchemist', 'Santiago, a young Andalusian shepherd, has a recurring dream of treasure hidden near the Egyptian pyramids. He sells his flock and sets out on a journey across the desert and finally meet an alchemist who teaches him to listen to his heart and read the signs along the way.', 258000, 30, 'products/book_The alchemist.jpg'],
            ['Book', 'The Poppy War', 'Rin is an orphaned peasant girl who aces the empire\'s brutal national exam and earns a place at an elite military academy. But, she is looked down because of her poverty and dark skin. When a foreign invasion looms, she discovers an ancient, terrifying power tied to shamanism and the gods.', 252000, 20, 'products/book_The poppy war.jpg'],
            ['Book', 'A Little Prince', 'A pilot crashes in the Sahara Desert and meets a mysterious boy who has travelled from a tiny asteroid. As the prince recounts his journey, the story gently reveals what adults tend to forget about love, friendship, responsibility, and what truly matters.', 40000, 35, 'products/book_A little prince.jpg'],
            ['Book', 'Orang-orang Proyek', 'Orang-Orang Proyek is a sharp, humane novel about idealism colliding with corruption in rural Indonesia. Kabul is put in charge of building a bridge for a poor village. He soon discovers that the project is riddled with budget skimming and quiet compromises that put the quality of the bridge, and the people who depend on it, at risk.', 60000, 30, 'products/book_Orang-orang proyek.jpg'],
            ['Electronic', 'M331 SILENT PLUS Logitech', 'The Logitech M331 Silent Plus is a wireless mouse made for quiet, comfortable everyday use. Its SilentTouch technology cuts more than 90% of the click noise.', 379000, 40, 'products/electronik_Mouse wireless Logi.jpg'],
            ['Electronic', 'Xiaomi Smart Band 11 Active 1.47', 'The Xiaomi Smart Band 11 Active is a compact, budget friendly fitness band for daily activity and health tracking. It has a 1.47-inch screen. It offers all day health monitoring, more than 50 sport modes, and 5 ATM water resistance.', 399000, 25, 'products/elektronik_xiaomi smart band 11.jpg'],
            ['Electronic', 'Goojodoq GFS015 Ultra High Speed', 'The Goojodoq GFS015 Ultra High Speed is a multifunctional 5 in 1 portable fan designed to provide powerful airflow and practical features for everyday use.', 462000, 20, 'products/elektronik_Goojodoq GFS015 Ultra High Speed.jpeg'],
            ['Electronic', 'Xiaomi TV S Mini LED 65 2025', 'The Xiaomi TV S Mini LED 65 2025 is a premium 65 inch 4K QD-Mini LED smart television designed to deliver stunning visuals and an immersive entertainment experience. It features 392 local dimming zones and a peak brightness of up to 1200 nits.', 14499000, 5, 'products/elektronik_Xiaomi TV S Mini LED 65 2025.jpeg'],
            ['Electronic', 'OPPO Reno 14F 5G', 'The OPPO Reno14 F 5G is a stylish and feature packed smartphone designed to deliver a smooth mobile experience for photography, entertainment, and everyday multitasking. It features a 6.57 inch AMOLED display with FHD+ resolution and a 120Hz refresh rate.', 6345000, 15, 'products/elektronik_oppo reno 14f 5g.jpg'],
            ['Food', 'SilverQueen', 'SilverQueen Cashew is a classic milk chocolate bar that combines smooth, creamy chocolate with crunchy cashew nuts for a delicious and satisfying treat. Made with rich milk chocolate and carefully selected cashews, it offers a balanced combination of sweetness and nutty flavor in every bite.', 20000, 100, 'products/food_silverqueen.jpg'],
            ['Food', 'Casheli Crispy Fruit', 'Casheli Crispy Fruit is a delicious freeze dried fruit snack made from real fruits, offering a naturally sweet flavor and a light, crispy texture. Available in refreshing flavors such as pure strawberry and sweet melon, it preserves the fruit\'s distinctive taste.', 154000, 40, 'products/food_crispy fruit casheli.jpg'],
            ['Food', 'Mie Sedaap', 'Mie Sedaap is a flavorful instant noodle product that offers a delicious and satisfying meal in a quick and convenient way. It features perfectly textured noodles combined with a special blend of seasonings that create a rich, savory taste in every serving.', 3500, 200, 'products/food_mie sedaap.jpg'],
            ['Food', 'Samyang Buldak Carbonara', 'Samyang Buldak Carbonara is a popular Korean instant noodle known for its unique combination of intense spicy chicken flavor and creamy carbonara sauce. It features chewy, thick noodles coated in a rich and savory sauce, blending the heat of Buldak\'s signature spicy seasoning with a smooth, creamy, and cheesy taste.', 15000, 60, 'products/food_samyang buldak carbonara.jpg'],
            ['Food', 'Kusuka Potato Chips Balado', 'Kusuka Balado is a popular Indonesian cassava chip snack known for its crispy texture and bold, spicy flavor. Made from carefully selected cassava, these chips are thinly sliced and fried to achieve a satisfying crunch in every bite.', 17000, 80, 'products/food_kusuka balado.jpg'],
            ['Clothing', 'Men\'s Flannel Checkered Long Sleeve Shirt', 'The Men\'s Flannel Checkered Long Sleeve Shirt is a stylish and versatile wardrobe essential designed to provide comfort and a timeless casual look. Made from soft and comfortable flannel fabric, it offers a cozy feel while providing warmth for everyday wear.', 234000, 30, 'products/pakaian_kemeja kottak-kotak.jpg'],
            ['Clothing', 'Black Slim Fit Chino Pants Men', 'Black Slim Fit Chino Pants for Men are designed to combine modern style, comfort, and versatility for everyday wear. Made from soft and durable fabric, these trousers provide a comfortable fit while maintaining a neat and polished appearance.', 199000, 35, 'products/pakaian_Black slim fit chino pants men.jpg'],
            ['Clothing', 'Plain Grey Fleece Hoodie Pullover', 'The Plain Grey Fleece Hoodie Pullover is a comfortable and versatile casual wear essential designed for everyday use. Made from soft fleece fabric, it provides a warm and cozy feel, making it suitable for cooler weather and relaxed activities.', 97000, 45, 'products/pakaian_Plain Grey Fleece Hoodie Pullover.jpg'],
            ['Clothing', 'Plain White Combed Cotton T-Shirt', 'The Plain White Combed Cotton T-Shirt is a classic wardrobe essential designed to provide everyday comfort and effortless style. Made from soft and breathable combed cotton fabric, it offers a smooth texture and comfortable feel against the skin.', 70000, 60, 'products/pakaian_Plain White Combed Cotton T-Shirt.jpg'],
            ['Clothing', 'Polo Sport Shirt', 'The Polo Sport Shirt is a versatile and timeless casual wear essential that combines a sporty appearance with a neat and comfortable design. Made from soft and breathable fabric, it provides a comfortable fit for everyday activities.', 159000, 40, 'products/pakaian_polo sport.jpg'],
        ];
        
        foreach ($products as [$cat, $name, $desc, $price, $stock, $image]){
            Product::create([
                'category_id' => Category::where('name', $cat)->first()->id,
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'stock' => $stock,
                'image' => $image
            ]);
        }
    }
}
