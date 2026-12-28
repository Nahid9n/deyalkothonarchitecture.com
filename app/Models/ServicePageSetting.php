<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePageSetting extends Model
{
    protected $fillable = ['content'];

    protected $casts = ['content' => 'array'];

    public const DEFAULTS = [
        'features_label' => 'Our Features',
        'features_title' => 'Creating Functional, Stylish, & Timeless Spaces',
        'counter_1_number' => '100',
        'counter_1_text' => 'Commercial & Corporate Spaces Designed',
        'counter_2_number' => '120',
        'counter_2_text' => 'Happy Clients Across industries',
        'video_url' => 'https://www.youtube.com/watch?v=Y-x0efG1seA',
        'image' => 'Frontend/images/our-features-image.jpg',
        'feature_1_title' => 'Cutting Edge Technology',
        'feature_1_text' => 'Utilizing the latest software for 3D model, virtual walkthroughs.',
        'feature_1_points' => '3D model for precise planning',
        'feature_2_title' => 'Timely Project Delivery',
        'feature_2_text' => 'Our project management ensures that all timelines are met.',
        'feature_2_points' => 'Premium 3D visuals and mood',
        'footer_list' => 'Modern Architecture
Innovative Solutions
Sustainable Architecture
Commercial Architecture',
        'footer_text' => 'Let\'s make something great work together.',
        'works_label' => 'How It Works',
        'works_title' => 'Transforming Your Ideas Into Stunning Spaces',
        'works_text' => 'From initial consultation to final execution, our structured design process ensures every project is handled with creativity, precision, and attention to detail.',
        'step_1_title' => 'Consultation',
        'step_1_text' => 'We begin by understanding your life style, preferences, & goals.',
        'step_1_points' => 'Capturing Your Unique Vision
Assessing Space',
        'step_2_title' => 'Concept Development',
        'step_2_text' => 'Our team creates mood boards, layout sketches, etc.',
        'step_2_points' => 'Visualizing the Final Space in 3D
Integrating Functionality',
        'step_3_title' => 'Design Execution',
        'step_3_text' => 'From material selection to furniture, lighting, and décor.',
        'step_3_points' => 'Ensuring Functional Excellence
Managing Timelines',
        'step_4_title' => 'Final Reveal',
        'step_4_text' => 'We conduct a final walkthrough to ensure everything meets.',
        'step_4_points' => 'Client Walkthrough & Feedback
Presenting the Space',
    ];

    // Admin e save na kora porjonto design er default lekha dekhabe
    public static function content(): array
    {
        return array_merge(self::DEFAULTS, self::first()?->content ?? []);
    }

    public static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }
}
