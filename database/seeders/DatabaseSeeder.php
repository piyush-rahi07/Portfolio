<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Setting::updateOrCreate(['key' => 'hero_headline'], ['value' => 'Piyush Kumar - Software Developer']);
        Setting::updateOrCreate(['key' => 'hero_subtitle'], ['value' => 'Python, PHP, Laravel, Django and modern web solutions.']);
        Setting::updateOrCreate(['key' => 'hero_description'], ['value' => 'I build modern web applications using Python, PHP, Laravel and Django. My portfolio highlights responsive design, admin panel functionality, and seamless contact integration.']);
        Setting::updateOrCreate(['key' => 'about_title'], ['value' => 'About Me']);
        Setting::updateOrCreate(['key' => 'about_text'], ['value' => 'I am Piyush Kumar, a passionate developer with experience in Python, PHP, Laravel, Django, HTML, CSS and MySQL. I focus on clean code, responsive interfaces, and production-ready applications.']);
        Setting::updateOrCreate(['key' => 'contact_email'], ['value' => 'piyushrahi999@gmail.com']);
        Setting::updateOrCreate(['key' => 'contact_phone'], ['value' => '6200915704']);
        Setting::updateOrCreate(['key' => 'contact_intro'], ['value' => 'Aap mujhse portfolio project, freelancing ya full-time development k liye baat kar sakte hain. Bas niche form bhar kar bhej dein.' ]);
        Setting::updateOrCreate(['key' => 'social_links'], ['value' => [
            'github' => 'https://github.com/piyush-rahi07',
            'linkedin' => 'https://www.linkedin.com/in/piyush-kumar-b0a015365?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app',
        ]]);

        Project::updateOrCreate(['title' => 'Jarvis AI Assistant'], [
            'description' => 'A smart Python-based assistant that handles automation tasks, voice commands, and custom workflows.',
            'tags' => ['python', 'automation', 'ai'],
            'link' => 'https://github.com/piyushkumar/jarvis-ai',
            'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
            'order' => 1,
            'is_featured' => true,
        ]);

        Project::updateOrCreate(['title' => 'Employee Management System'], [
            'description' => 'A complete employee management dashboard built with Laravel and MySQL, including staff profiles, attendance, and performance tracking.',
            'tags' => ['php', 'laravel', 'mysql'],
            'link' => 'https://github.com/piyushkumar/employee-management',
            'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
            'order' => 2,
            'is_featured' => true,
        ]);

        Project::updateOrCreate(['title' => 'Modern Laravel Portfolio'], [
            'description' => 'A responsive portfolio website with dark mode, contact section, filtering, admin panel, and live project showcases.',
            'tags' => ['laravel', 'portfolio', 'web'],
            'link' => 'https://github.com/piyushkumar/portfolio',
            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80',
            'order' => 3,
            'is_featured' => true,
        ]);

        Project::updateOrCreate(['title' => 'Django Web App'], [
            'description' => 'A scalable Python-Django web application with an admin dashboard and REST API support.',
            'tags' => ['django', 'python', 'web'],
            'link' => 'https://github.com/piyushkumar/django-webapp',
            'image' => 'https://images.unsplash.com/photo-1521747116042-5a810fda9664?auto=format&fit=crop&w=1200&q=80',
            'order' => 4,
            'is_featured' => false,
        ]);

        Skill::updateOrCreate(['name' => 'Python'], ['category' => 'Backend', 'level' => 'Advanced', 'order' => 1]);
        Skill::updateOrCreate(['name' => 'PHP'], ['category' => 'Backend', 'level' => 'Advanced', 'order' => 2]);
        Skill::updateOrCreate(['name' => 'Laravel'], ['category' => 'Framework', 'level' => 'Advanced', 'order' => 3]);
        Skill::updateOrCreate(['name' => 'Django'], ['category' => 'Framework', 'level' => 'Advanced', 'order' => 4]);
        Skill::updateOrCreate(['name' => 'HTML'], ['category' => 'Frontend', 'level' => 'Advanced', 'order' => 5]);
        Skill::updateOrCreate(['name' => 'CSS'], ['category' => 'Frontend', 'level' => 'Advanced', 'order' => 6]);
        Skill::updateOrCreate(['name' => 'MySQL'], ['category' => 'Database', 'level' => 'Advanced', 'order' => 7]);

        Testimonial::updateOrCreate(['name' => 'Client Example'], [
            'role' => 'Product Manager',
            'company' => 'Example Co.',
            'message' => 'Piyush ne jaldi aur clean code ke saath hamare project ko complete kiya. Uski development quality aur communication bohot achi hai.',
            'order' => 1,
        ]);

        BlogPost::updateOrCreate(['title' => 'Laravel Portfolio Best Practices'], [
            'slug' => 'laravel-portfolio-best-practices',
            'excerpt' => 'Portfolio banate waqt Laravel, responsive design, aur admin panel integration dhyan mein rakhne ki best practices.',
            'content' => 'Is blog mein hum discuss karenge ki kaise ek clean Laravel portfolio banaya jaaye, kaunse tools use karein aur mobile-friendly design kaise create karein.',
            'published_at' => now(),
            'order' => 1,
        ]);
    }
}
