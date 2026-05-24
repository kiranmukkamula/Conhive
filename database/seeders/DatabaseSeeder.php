<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\Event;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // 1. Seed Core Users
        $coreUsers = [
            User::create([
                'name' => 'Kiran Mukkamula',
                'email' => 'kiran@gmail.com',
                'password' => 'password',
                'role' => 'admin',
                'profile_picture' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Kiran',
                'bio' => 'Software Engineer and community builder.',
                'interests' => 'Technology, Reading, Coffee',
            ]),
            User::create([
                'name' => 'Charan Kumar',
                'email' => 'charan@gmail.com',
                'password' => 'password',
                'role' => 'member',
                'profile_picture' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Charan',
                'bio' => 'Passionate about sports and gaming.',
                'interests' => 'Football, eSports, Travel',
            ]),
            User::create([
                'name' => 'Krishna Murthy',
                'email' => 'krishna@gmail.com',
                'password' => 'password',
                'role' => 'member',
                'profile_picture' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Krishna',
                'bio' => 'Art lover and weekend hiker.',
                'interests' => 'Painting, Hiking, Photography',
            ])
        ];

        // 2. Seed 20 Random Users
        $randomUsers = [];
        for ($i = 0; $i < 20; $i++) {
            $name = $faker->name;
            $bios = [
                'Just a casual member exploring new hobbies.',
                'Excited to connect with like-minded people.',
                'Looking forward to learning and sharing.',
                'Always up for a good conversation and new experiences.',
                'Passionate learner and community contributor.'
            ];
            $randomUsers[] = User::create([
                'name' => $name,
                'email' => $faker->unique()->safeEmail,
                'password' => 'password',
                'role' => 'member',
                'profile_picture' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($name),
                'bio' => $bios[array_rand($bios)],
                'interests' => implode(', ', $faker->words(3)),
            ]);
        }

        $allUsers = array_merge($coreUsers, $randomUsers);

        // 3. Seed Categories
        $categories = [
            Category::create(['name' => 'Technology', 'slug' => 'technology']),
            Category::create(['name' => 'Arts & Crafts', 'slug' => 'arts-crafts']),
            Category::create(['name' => 'Outdoors', 'slug' => 'outdoors']),
            Category::create(['name' => 'Gaming', 'slug' => 'gaming']),
            Category::create(['name' => 'Music', 'slug' => 'music']),
            Category::create(['name' => 'Food & Drink', 'slug' => 'food-drink']),
        ];

        // 4. Seed Clubs with Beautiful Images
        $clubData = [
            [
                'name' => 'Watercolor Wonders',
                'description' => 'A serene place to share your watercolor paintings, tips, and techniques.',
                'category_id' => $categories[1]->id,
                'banner' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=800&q=80',
                'tags' => ['Art', 'Painting', 'Watercolor'],
            ],
            [
                'name' => 'Mountain Biking Enthusiasts',
                'description' => 'For those who love the adrenaline rush of downhill and trail riding.',
                'category_id' => $categories[2]->id,
                'banner' => 'https://images.unsplash.com/photo-1544198365-f5d60b6d8190?w=800&q=80',
                'tags' => ['Sports', 'Biking', 'Outdoors'],
            ],
            [
                'name' => 'Retro Gamers Hub',
                'description' => 'Discussions, speedruns, and appreciation for classic 8-bit and 16-bit games.',
                'category_id' => $categories[3]->id,
                'banner' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=800&q=80',
                'tags' => ['Gaming', 'Retro', 'Console'],
            ],
            [
                'name' => 'Code Builders',
                'description' => 'A tech community focusing on web development, Laravel, and AI.',
                'category_id' => $categories[0]->id,
                'banner' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&q=80',
                'tags' => ['Coding', 'Tech', 'Web'],
            ],
            [
                'name' => 'Vinyl Collectors',
                'description' => 'Show off your rare vinyl finds, setups, and discuss classic albums.',
                'category_id' => $categories[4]->id,
                'banner' => 'https://images.unsplash.com/photo-1603048297172-c92544798d5e?w=800&q=80',
                'tags' => ['Music', 'Vinyl', 'Audio'],
            ],
            [
                'name' => 'Baking Studio',
                'description' => 'Share recipes, sourdough starters, and beautiful pastry photos.',
                'category_id' => $categories[5]->id,
                'banner' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&q=80',
                'tags' => ['Food', 'Baking', 'Recipes'],
            ],
        ];

        $clubs = [];
        foreach ($clubData as $index => $data) {
            // Assign creator (cycle through core users)
            $creator = $coreUsers[$index % count($coreUsers)];
            
            $club = Club::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'category_id' => $data['category_id'],
                'user_id' => $creator->id,
                'banner_image' => $data['banner'],
                'tags' => json_encode($data['tags']),
            ]);

            $clubs[] = $club;

            // Make creator an owner
            ClubMember::create([
                'club_id' => $club->id,
                'user_id' => $creator->id,
                'role' => 'owner',
            ]);

            // Add 5-6 random members
            $shuffledUsers = $randomUsers;
            shuffle($shuffledUsers);
            $memberCount = rand(5, 6);
            
            for ($j = 0; $j < $memberCount; $j++) {
                ClubMember::create([
                    'club_id' => $club->id,
                    'user_id' => $shuffledUsers[$j]->id,
                    'role' => 'member',
                ]);
            }

            // Seed 1 Event per club
            Event::create([
                'title' => $faker->catchPhrase . ' Meetup',
                'description' => $faker->paragraph,
                'event_date' => now()->addDays(rand(2, 30))->format('Y-m-d H:i:s'),
                'location' => $faker->city . ' Community Center',
                'club_id' => $club->id,
                'user_id' => $creator->id,
            ]);
        }

        // 5. Seed Posts with Images
        $postImages = [
            'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=800&q=80', // Art supplies
            'https://images.unsplash.com/photo-1473081556163-2a17de81fc97?w=800&q=80', // Trail
            'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=800&q=80', // Setup
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&q=80', // Code
            'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&q=80', // Music/Concert
            'https://images.unsplash.com/photo-1509365465994-3e280bb3b715?w=800&q=80', // Cake
        ];

        foreach ($clubs as $index => $club) {
            $members = $club->members()->with('user')->get();
            
            // Generate 3 posts per club
            for ($k = 0; $k < 3; $k++) {
                $author = $members->random()->user;
                
                // 1 in 3 posts gets a beautiful image related to the club
                $hasImage = ($k === 0); 

                $postTexts = [
                    'Had an amazing time at the last meetup! Looking forward to the next one.',
                    'Check out this new project I have been working on. Any feedback is welcome.',
                    'Does anyone have recommendations for beginners looking to get started here?',
                    'Just wanted to share some thoughts on our recent discussions. Very insightful!',
                    'The community here is so welcoming. Glad to be a part of this club.',
                    'Found a great resource today that I think everyone here will find useful.',
                ];
                $post = Post::create([
                    'content' => $postTexts[array_rand($postTexts)],
                    'user_id' => $author->id,
                    'club_id' => $club->id,
                    'image' => $hasImage ? $postImages[$index % count($postImages)] : null,
                    'created_at' => now()->subDays(rand(1, 10))->subHours(rand(1, 20)),
                ]);

                // Add 1-2 comments
                $commenters = $members->random(rand(1, 2));
                $commentTexts = [
                    'I completely agree with you!',
                    'This looks really interesting, thanks for sharing.',
                    'Awesome post! Keep it up.',
                    'Wow, that is amazing.',
                    'I would love to learn more about this.',
                ];
                foreach ($commenters as $commenter) {
                    Comment::create([
                        'post_id' => $post->id,
                        'user_id' => $commenter->user_id,
                        'content' => $commentTexts[array_rand($commentTexts)],
                    ]);
                }

                // Add 2-5 likes per post
                $likers = $members->random(rand(2, 5));
                foreach ($likers as $liker) {
                    Like::create([
                        'post_id' => $post->id,
                        'user_id' => $liker->user_id,
                    ]);
                }
            }
        }
    }
}
