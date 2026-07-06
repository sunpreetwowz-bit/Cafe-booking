<?php

/**
 * SITE CONFIG — edit this ONE file to change brand text across the website.
 * Used by Blade views (navbar, footer, contact page).
 */
return [
    'name' => 'Mithi Melody',
    'tagline' => 'Indian Artisan Café',
    'short_story' => 'A homegrown Indian café where specialty coffee, masala chai, and fresh bakes come together. Mithi means sweet — every visit should feel warm, familiar, and memorable.',
    'address' => '12 Bandra West, Mumbai, Maharashtra 400050',
    'phone' => '+91 98765 43210',
    'phone_link' => 'tel:+919876543210',
    'email' => 'hello@mithimelody.com',

    'hours' => [
        ['days' => 'Mon – Fri', 'time' => '8:00 AM – 11:00 PM'],
        ['days' => 'Saturday', 'time' => '8:00 AM – 12:00 AM'],
        ['days' => 'Sunday', 'time' => '8:00 AM – 8:00 PM'],
    ],

    'nav_links' => [
        ['url' => '/', 'label' => 'Home'],
        ['url' => '/about', 'label' => 'About'],
        ['url' => '/menu', 'label' => 'Menu'],
        ['url' => '/reservations', 'label' => 'Reservations'],
        ['url' => '/events', 'label' => 'Events'],
        ['url' => '/gallery', 'label' => 'Gallery'],
        ['url' => '/contact', 'label' => 'Contact'],
    ],
];
