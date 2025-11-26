<?php

namespace Database\Seeders;

use App\Actions\OptimizeImageAction;
use http\Client\Curl\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PuppySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $puppies = [
            ['name' => 'Bella', 'trait' => 'Always happy', 'image_url' => '10.jpg'],
            ['name' => 'Rex', 'trait' => 'Fetches everything', 'image_url' => '9.jpg'],
            ['name' => 'Luna', 'trait' => 'Howls at the moon', 'image_url' => '8.jpg'],
            ['name' => 'Yoko', 'trait' => 'Ready for anything', 'image_url' => '6.jpg'],
            ['name' => 'Russ', 'trait' => 'Ready to save the world', 'image_url' => '5.jpg'],
            ['name' => 'Pupi', 'trait' => 'Loves cheese', 'image_url' => '4.jpg'],
            ['name' => 'Leia', 'trait' => 'Enjoys naps', 'image_url' => '3.jpg'],
            ['name' => 'Chase', 'trait' => 'Very good boi', 'image_url' => '2.jpg'],
            ['name' => 'Frisket', 'trait' => 'Mother of all pups', 'image_url' => '1.jpg'],
            ['name' => 'Max', 'trait' => 'Loves to play fetch', 'image_url' => '1.jpg'],
            ['name' => 'Charlie', 'trait' => 'Always wagging tail', 'image_url' => '2.jpg'],
            ['name' => 'Cooper', 'trait' => 'Expert treat catcher', 'image_url' => '3.jpg'],
            ['name' => 'Buddy', 'trait' => 'Loyal companion', 'image_url' => '4.jpg'],
            ['name' => 'Rocky', 'trait' => 'Fearless explorer', 'image_url' => '5.jpg'],
            ['name' => 'Duke', 'trait' => 'Dignified and proud', 'image_url' => '6.jpg'],
            ['name' => 'Bear', 'trait' => 'Big and cuddly', 'image_url' => '7.jpg'],
            ['name' => 'Tucker', 'trait' => 'Always hungry', 'image_url' => '8.jpg'],
            ['name' => 'Jack', 'trait' => 'Quick and agile', 'image_url' => '9.jpg'],
            ['name' => 'Oliver', 'trait' => 'Gentle soul', 'image_url' => '10.jpg'],
            ['name' => 'Toby', 'trait' => 'Loves belly rubs', 'image_url' => '11.jpg'],
            ['name' => 'Zeus', 'trait' => 'Strong and mighty', 'image_url' => '12.jpg'],
            ['name' => 'Bentley', 'trait' => 'Sophisticated pup', 'image_url' => '13.jpg'],
            ['name' => 'Milo', 'trait' => 'Curious about everything', 'image_url' => '14.jpg'],
            ['name' => 'Jasper', 'trait' => 'Nature lover', 'image_url' => '15.jpg'],
            ['name' => 'Oscar', 'trait' => 'Playful entertainer', 'image_url' => '16.jpg'],
            ['name' => 'Leo', 'trait' => 'Brave and bold', 'image_url' => '17.jpg'],
            ['name' => 'Finn', 'trait' => 'Water enthusiast', 'image_url' => '18.jpg'],
            ['name' => 'Gus', 'trait' => 'Old soul', 'image_url' => '19.jpg'],
            ['name' => 'Harley', 'trait' => 'Free spirit', 'image_url' => '20.jpg'],
            ['name' => 'Baxter', 'trait' => 'Gentle giant', 'image_url' => '21.jpg'],
            ['name' => 'Apollo', 'trait' => 'Athletic champion', 'image_url' => '22.jpg'],
            ['name' => 'Louie', 'trait' => 'Charming personality', 'image_url' => '1.jpg'],
            ['name' => 'Murphy', 'trait' => 'Loves car rides', 'image_url' => '2.jpg'],
            ['name' => 'Dexter', 'trait' => 'Smart problem solver', 'image_url' => '3.jpg'],
            ['name' => 'Riley', 'trait' => 'Energetic bundle of joy', 'image_url' => '4.jpg'],
            ['name' => 'Zoe', 'trait' => 'Sweet and caring', 'image_url' => '5.jpg'],
            ['name' => 'Coco', 'trait' => 'Fashionista pup', 'image_url' => '6.jpg'],
            ['name' => 'Sadie', 'trait' => 'Protective friend', 'image_url' => '7.jpg'],
            ['name' => 'Daisy', 'trait' => 'Flower garden guardian', 'image_url' => '8.jpg'],
            ['name' => 'Maggie', 'trait' => 'Comfort provider', 'image_url' => '9.jpg'],
            ['name' => 'Bailey', 'trait' => 'Happy-go-lucky', 'image_url' => '10.jpg'],
            ['name' => 'Sophie', 'trait' => 'Elegant lady', 'image_url' => '11.jpg'],
            ['name' => 'Molly', 'trait' => 'Loves everyone', 'image_url' => '12.jpg'],
            ['name' => 'Penny', 'trait' => 'Penny saver', 'image_url' => '13.jpg'],
            ['name' => 'Ruby', 'trait' => 'Precious gem', 'image_url' => '14.jpg'],
            ['name' => 'Rosie', 'trait' => 'Optimistic spirit', 'image_url' => '15.jpg'],
            ['name' => 'Stella', 'trait' => 'Shining star', 'image_url' => '16.jpg'],
            ['name' => 'Gracie', 'trait' => 'Graceful dancer', 'image_url' => '17.jpg'],
            ['name' => 'Willow', 'trait' => 'Peaceful presence', 'image_url' => '18.jpg'],
            ['name' => 'Chloe', 'trait' => 'Social butterfly', 'image_url' => '19.jpg'],
            ['name' => 'Pepper', 'trait' => 'Spicy personality', 'image_url' => '20.jpg'],
            ['name' => 'Nala', 'trait' => 'Queen of the house', 'image_url' => '21.jpg'],
            ['name' => 'Athena', 'trait' => 'Wise protector', 'image_url' => '22.jpg'],
            ['name' => 'Ginger', 'trait' => 'Fiery spirit', 'image_url' => '1.jpg'],
            ['name' => 'Scout', 'trait' => 'Adventure seeker', 'image_url' => '2.jpg'],
            ['name' => 'Piper', 'trait' => 'Musical soul', 'image_url' => '3.jpg'],
            ['name' => 'Ellie', 'trait' => 'Sweetest smile', 'image_url' => '4.jpg'],
            ['name' => 'Maya', 'trait' => 'Mystical aura', 'image_url' => '5.jpg'],
            ['name' => 'Lily', 'trait' => 'Pure heart', 'image_url' => '6.jpg'],
            ['name' => 'Hazel', 'trait' => 'Beautiful eyes', 'image_url' => '7.jpg'],
            ['name' => 'Olive', 'trait' => 'Peaceful nature', 'image_url' => '8.jpg'],
            ['name' => 'Winnie', 'trait' => 'Winner at life', 'image_url' => '9.jpg'],
            ['name' => 'Roxy', 'trait' => 'Rock star attitude', 'image_url' => '10.jpg'],
            ['name' => 'Marley', 'trait' => 'Reggae rhythm', 'image_url' => '11.jpg'],
            ['name' => 'Maverick', 'trait' => 'Independent thinker', 'image_url' => '12.jpg'],
            ['name' => 'Ranger', 'trait' => 'Trail blazer', 'image_url' => '13.jpg'],
            ['name' => 'Hunter', 'trait' => 'Keen senses', 'image_url' => '14.jpg'],
            ['name' => 'Atlas', 'trait' => 'Carries the world', 'image_url' => '15.jpg'],
            ['name' => 'Thor', 'trait' => 'Thunder lover', 'image_url' => '16.jpg'],
            ['name' => 'Odin', 'trait' => 'All-knowing', 'image_url' => '17.jpg'],
            ['name' => 'Loki', 'trait' => 'Mischief maker', 'image_url' => '18.jpg'],
            ['name' => 'Ace', 'trait' => 'Top of the pack', 'image_url' => '19.jpg'],
            ['name' => 'King', 'trait' => 'Royal demeanor', 'image_url' => '20.jpg'],
            ['name' => 'Prince', 'trait' => 'Charming prince', 'image_url' => '21.jpg'],
            ['name' => 'Shadow', 'trait' => 'Follows everywhere', 'image_url' => '22.jpg'],
            ['name' => 'Lucky', 'trait' => 'Brings good fortune', 'image_url' => '1.jpg'],
            ['name' => 'Bandit', 'trait' => 'Steals hearts', 'image_url' => '2.jpg'],
            ['name' => 'Rusty', 'trait' => 'Classic charm', 'image_url' => '3.jpg'],
            ['name' => 'Blue', 'trait' => 'Cool and calm', 'image_url' => '4.jpg'],
            ['name' => 'Cash', 'trait' => 'Country legend', 'image_url' => '5.jpg'],
            ['name' => 'Diesel', 'trait' => 'Powerful energy', 'image_url' => '6.jpg'],
            ['name' => 'Gunner', 'trait' => 'Ready for action', 'image_url' => '7.jpg'],
            ['name' => 'Jax', 'trait' => 'Trendy and cool', 'image_url' => '8.jpg'],
            ['name' => 'Koda', 'trait' => 'Friend to all', 'image_url' => '9.jpg'],
            ['name' => 'Moose', 'trait' => 'Big personality', 'image_url' => '10.jpg'],
            ['name' => 'Oreo', 'trait' => 'Sweet cookie', 'image_url' => '11.jpg'],
            ['name' => 'Peanut', 'trait' => 'Small but mighty', 'image_url' => '12.jpg'],
            ['name' => 'Biscuit', 'trait' => 'Buttery smooth', 'image_url' => '13.jpg'],
            ['name' => 'Waffles', 'trait' => 'Breakfast champion', 'image_url' => '14.jpg'],
            ['name' => 'Muffin', 'trait' => 'Soft and sweet', 'image_url' => '15.jpg'],
            ['name' => 'Pancake', 'trait' => 'Flat out adorable', 'image_url' => '16.jpg'],
            ['name' => 'Nacho', 'trait' => 'Cheesy grin', 'image_url' => '17.jpg'],
            ['name' => 'Taco', 'trait' => 'Spicy personality', 'image_url' => '18.jpg'],
            ['name' => 'Pickles', 'trait' => 'Sour then sweet', 'image_url' => '19.jpg'],
            ['name' => 'Churro', 'trait' => 'Sugar coated', 'image_url' => '20.jpg'],
            ['name' => 'Noodle', 'trait' => 'Long and wiggly', 'image_url' => '21.jpg'],
            ['name' => 'Dumpling', 'trait' => 'Perfectly wrapped', 'image_url' => '22.jpg'],
            ['name' => 'Cookie', 'trait' => 'Sweet treat', 'image_url' => '1.jpg'],
            ['name' => 'Brownie', 'trait' => 'Rich and sweet', 'image_url' => '2.jpg'],
            ['name' => 'Cupcake', 'trait' => 'Frosted perfection', 'image_url' => '3.jpg'],
            ['name' => 'Snickers', 'trait' => 'Full of nuts', 'image_url' => '4.jpg'],
            ['name' => 'Skittles', 'trait' => 'Rainbow personality', 'image_url' => '5.jpg'],
            ['name' => 'Butterscotch', 'trait' => 'Golden heart', 'image_url' => '6.jpg'],
            ['name' => 'Mocha', 'trait' => 'Coffee lover', 'image_url' => '7.jpg'],
            ['name' => 'Espresso', 'trait' => 'High energy', 'image_url' => '8.jpg'],
        ];

        $user = \App\Models\User::query()->first();

        $optimizer = new OptimizeImageAction();

        foreach ($puppies as $puppy) {
            $input = storage_path('app/public/puppies/' . $puppy['image_url']);
            $optimized = $optimizer->handle($input);
            $path = '/puppies/' . $optimized['file_name'];
            Storage::disk('public')->put($path, $optimized['encoded']);


            $puppy['image_url'] = Storage::url($path);
            $user->puppies()->create($puppy);
        }
    }
}
