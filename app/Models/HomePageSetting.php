<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSetting extends Model
{
    protected $fillable = ['content'];

    protected $casts = ['content' => 'array'];

    // Section => [key => design default]. Admin form-o ei list theke toiri hoy.
    public const GROUPS = [
        'About Us' => [
            'about_label' => 'About Us',
            'about_title' => 'Designing Spaces That Feel Like LUXURY Home',
            'about_text' => 'We create elegant, high end interiors that reflect comfort, sophistication, and timeless beauty turning everyday living into a luxurious experience.',
            'about_points' => "We ensuring every project reflects both beauty.\nWe create spaces that are stylish, and efficient.",
            'about_brand' => 'DeyalKothon',
            'about_image_1' => 'Frontend/images/about-us-image-1.jpg',
            'about_image_2' => 'Frontend/images/about-us-image-2.jpg',
        ],
        'Services Section' => [
            'services_label' => 'Our Services',
            'services_title' => 'Expert Design Service That Shape Beautiful Spaces',
            'services_text' => 'We provide end-to-end architectural and interior design solutions focused on enhancing aesthetics, improving functionality, and bringing your ideas to life.',
        ],
        'Why Choose Us' => [
            'why_label' => 'Why Choose Us',
            'why_title' => 'Your Trusted Partner From Start to Finish',
            'why_text' => 'We guide you through the design journey with transparency, professionalism, and personalized service, ensuring a smooth, enjoyable, and stress-free process.',
            'why_item_title' => 'Expertise You Can Trust',
            'why_item_text' => 'With years of experience and a team of skilled professionals, we deliver innovative, functional, and beautifully crafted spaces that exceed expectations.',
            'skill_1_title' => 'Residential Design',
            'skill_1_percent' => '85',
            'skill_2_title' => 'Space Planning & Layout',
            'skill_2_percent' => '95',
            'why_counter' => '5000',
            'why_counter_text' => 'Hours of Design Work',
            'why_image_1' => 'Frontend/images/why-choose-image-1.jpg',
            'why_image_2' => 'Frontend/images/why-choose-image-2.jpg',
        ],
        'Intro Video' => [
            'video_url' => 'https://www.youtube.com/watch?v=Y-x0efG1seA',
            'video_image' => 'Frontend/images/intro-video-image.jpg',
        ],
        'Projects & Companies' => [
            'projects_label' => 'Our Projects',
            'projects_title' => 'Expert Design Service That Shape Beautiful Spaces',
            'projects_text' => 'We provide end-to-end architectural and interior design solutions focused on enhancing aesthetics, improving functionality, and bringing your ideas to life.',
            'company_count' => '100',
            'company_logo_1' => 'Frontend/images/company-slider-logo-1.svg',
            'company_logo_2' => 'Frontend/images/company-slider-logo-2.svg',
            'company_logo_3' => 'Frontend/images/company-slider-logo-3.svg',
            'company_logo_4' => 'Frontend/images/company-slider-logo-4.svg',
            'company_logo_5' => 'Frontend/images/company-slider-logo-5.svg',
        ],
        'Awards' => [
            'awards_label' => 'Our Awards & Certifications',
            'awards_title' => 'Industry Recognition That Speaks for Our Work',
            'awards_text' => 'Explore tailored packages that give you the freedom to choose what works best for your home, lifestyle, and investment without compromising on quality.',
            'awards_cta' => 'Connect With Our Experts to Bring Your Dream Space to Life',
            'awards_image' => 'Frontend/images/our-awards-image.jpg',
            'award_1_year' => '2003',
            'award_1_title' => 'Award for Creative and Functional Interior Solutions',
            'award_1_image' => 'Frontend/images/our-award-item-image-1.png',
            'award_2_year' => '2010',
            'award_2_title' => 'Honour for Pioneering Sustainable and Eco-Friendly Design',
            'award_2_image' => 'Frontend/images/our-award-item-image-2.png',
            'award_3_year' => '2012',
            'award_3_title' => 'Award for Excellence in Innovative Residential Interior Design',
            'award_3_image' => 'Frontend/images/our-award-item-image-3.png',
            'award_4_year' => '2015',
            'award_4_title' => 'Honour for Innovative Approaches to Architecture Design',
            'award_4_image' => 'Frontend/images/our-award-item-image-4.png',
        ],
        'Pricing' => [
            'pricing_label' => 'Our Pricing Plans',
            'pricing_title' => 'Simple & Transparent Pricing',
            'pricing_text' => 'We believe in honest pricing with no hidden costs. Our clear packages are designed to offer complete transparency and value at every stage of your project.',
            'plan_1_name' => 'Basic Package',
            'plan_1_price' => '$1999.00',
            'plan_1_text' => 'This package provides foundational design support to elevate your space effortlessly.',
            'plan_1_points' => "Premium 3D visuals & moodboards\nMaterial sourcing & vendor manages",
            'plan_2_name' => 'Standard Package',
            'plan_2_price' => '$2999.00',
            'plan_2_text' => 'This package provides foundational design support to elevate your space effortlessly.',
            'plan_2_points' => "Premium 3D visuals & moodboards\nMaterial sourcing & vendor manages",
            'plan_3_name' => 'Premium Package',
            'plan_3_price' => '$10999.00',
            'plan_3_text' => 'This package provides foundational design support to elevate your space effortlessly.',
            'plan_3_points' => "Premium 3D visuals & moodboards\nMaterial sourcing & vendor manages",
            'pricing_benefits' => "Get 30 day free trial\nNo any hidden fee pay\nYou can cancel anytime",
        ],
        'Blog Section' => [
            'blog_label' => 'Latest Blogs',
            'blog_title' => 'Explore the Latest Trends and Expert Insights',
            'blog_text' => 'Dive into curated articles and guides that help you understand design possibilities and make informed choices for your spaces.',
        ],
    ];

    public static function defaults(): array
    {
        return array_merge(...array_values(self::GROUPS));
    }

    public static function content(): array
    {
        return array_merge(self::defaults(), self::first()?->content ?? []);
    }

    public static function isImage(string $key): bool
    {
        return str_contains($key, '_image') || str_starts_with($key, 'company_logo_');
    }
}
