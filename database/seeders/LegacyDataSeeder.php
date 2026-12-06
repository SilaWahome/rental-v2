<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LegacyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Locations
        $loc1 = \App\Models\Location::create(['name' => 'Shika Adabu']);
        $loc2 = \App\Models\Location::create(['name' => 'Mtongwe']);
        $loc3 = \App\Models\Location::create(['name' => 'Mvita']);
        $loc4 = \App\Models\Location::create(['name' => 'Nyali']);
        $loc5 = \App\Models\Location::create(['name' => 'Nairobi Cbd']);
        $loc6 = \App\Models\Location::create(['name' => 'Tanga']);

        // 2. Houses
        $house11 = \App\Models\House::updateOrCreate(
            ['house_number' => '11'],
            [
                'location_id' => $loc5->id,
                'type' => 'Oceanfront Villa',
                'rent' => 8500000,
                'status' => 'vacant',
                'image'  => 'houses/luxury_1.png',
                'description' => 'A billion-dollar architectural masterpiece featuring extensive glass walls, an infinity pool reflecting the sky, and sleek parametric design.'
            ]
        );

        $house12 = \App\Models\House::updateOrCreate(
            ['house_number' => '12'],
            [
                'location_id' => $loc5->id,
                'type' => 'Contemporary Mansion',
                'rent' => 12000000,
                'status' => 'occupied',
                'image'  => 'houses/luxury_2.png',
                'description' => 'Ultra-luxurious modern coastal villa, multi-level contemporary architecture with marble accents, panoramic ocean views, and an opulent infinity edge pool.'
            ]
        );

        $house13 = \App\Models\House::updateOrCreate(
            ['house_number' => '13'],
            [
                'location_id' => $loc3->id,
                'type' => 'Billionaire Penthouse',
                'rent' => 15000000,
                'status' => 'vacant',
                'image'  => 'houses/luxury_3.png',
                'description' => 'Breathtaking penthouse overlooking a glowing modern city skyline at night. Double-height ceilings, dark moody aesthetic with gold accents, and marble floors.'
            ]
        );


        // 3. Tenants
        $tenant18 = \App\Models\Tenant::create([
            'house_id' => $house11->id,
            'name' => 'Obed Paul',
            'email' => 'paulnyaxx@gmail.com',
            'id_number' => '32160902',
            'phone' => '+254706748162',
            'password' => bcrypt('password'),
            'date_admitted' => '2023-10-19'
        ]);

        $tenant19 = \App\Models\Tenant::create([
            'house_id' => $house11->id,
            'name' => 'Ann Tenant',
            'email' => 'ann@localhost.com',
            'id_number' => '32160902',
            'phone' => '+254789489393',
            'password' => bcrypt('password'),
            'date_admitted' => '2023-10-19'
        ]);

        $tenant20 = \App\Models\Tenant::create([
            'house_id' => $house12->id,
            'name' => 'Someone Watching',
            'email' => 'someone@localhost.com',
            'id_number' => '12345623',
            'phone' => '+25478934756',
            'password' => bcrypt('password'),
            'date_admitted' => '2023-10-19'
        ]);

        // 4. Invoices
        $inv1 = \App\Models\Invoice::create([
            'tenant_id' => $tenant18->id,
            'month' => 'October',
            'year' => '2023',
            'amount' => 10000,
            'status' => 'paid',
        ]);

        $inv2 = \App\Models\Invoice::create([
            'tenant_id' => $tenant19->id,
            'month' => 'October',
            'year' => '2023',
            'amount' => 10000,
            'status' => 'partial',
        ]);

        $inv3 = \App\Models\Invoice::create([
            'tenant_id' => $tenant20->id,
            'month' => 'October',
            'year' => '2023',
            'amount' => 70000,
            'status' => 'paid',
        ]);

        // 5. Payments
        \App\Models\Payment::create([
            'invoice_id' => $inv1->id,
            'amount' => 7000,
            'payment_method' => 'Mpesa',
            'reference' => 'gh3423h'
        ]);
        \App\Models\Payment::create([
            'invoice_id' => $inv1->id,
            'amount' => 3000, // They originally paid 7k then 7.5k with balance -4.5k. Total 14500. Just adding 3000 to complete 10k for simplicity
            'payment_method' => 'Mpesa',
            'reference' => 'ty28393io'
        ]);
        \App\Models\Payment::create([
            'invoice_id' => $inv2->id,
            'amount' => 3000,
            'payment_method' => 'Mpesa',
            'reference' => 'sdsd434'
        ]);
        \App\Models\Payment::create([
            'invoice_id' => $inv3->id,
            'amount' => 70000,
            'payment_method' => 'Mpesa',
            'reference' => 'er23456'
        ]);

        // 6. Posts
        $post1 = \App\Models\Post::create([
            'title' => 'MENTAL HEALTH IS REAL',
            'slug' => \Illuminate\Support\Str::slug('MENTAL HEALTH IS REAL'),
            'content' => 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.',
            'is_published' => true,
        ]);

        $post2 = \App\Models\Post::create([
            'title' => 'Ushauri Lending a hand',
            'slug' => \Illuminate\Support\Str::slug('Ushauri Lending a hand'),
            'content' => 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu.',
            'is_published' => true,
        ]);

        // 7. Comments
        \App\Models\Comment::create([
            'post_id' => $post1->id,
            'name' => 'Cliff',
            'email' => 'cliff@example.com',
            'comment' => 'I really relate to this',
            'is_approved' => true
        ]);
        \App\Models\Comment::create([
            'post_id' => $post2->id,
            'name' => 'Jaden',
            'email' => 'jaden@example.com',
            'comment' => 'Awesome post guys!!',
            'is_approved' => true
        ]);

        // 8. Contacts
        \App\Models\Contact::create([
            'name' => 'Ethredah',
            'email' => 'ethredah@gmail.com',
            'message' => 'Hello there Ushauri team.'
        ]);
        \App\Models\Contact::create([
            'name' => 'James Mlamba',
            'email' => 'jaymo@gmail.com',
            'message' => 'I am interested in a meeting.'
        ]);

        // 9. Subscribers
        \App\Models\Subscriber::create(['email' => 'ethredah@gmail.com']);
        \App\Models\Subscriber::create(['email' => 'admin@pikash.sales']);
    }
}
