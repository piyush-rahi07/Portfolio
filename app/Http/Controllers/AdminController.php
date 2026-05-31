<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    protected function adminPassword(): string
    {
        return env('ADMIN_PASSWORD', 'admin123');
    }

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if ($request->password !== $this->adminPassword()) {
            return back()->withErrors(['password' => 'Password galat hai.']);
        }

        $request->session()->put('admin_logged_in', true);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $settings = Setting::all()->pluck('value', 'key');

        return view('admin.dashboard', [
            'projects' => Project::orderBy('order')->get(),
            'skills' => Skill::orderBy('order')->get(),
            'testimonials' => Testimonial::orderBy('order')->get(),
            'blogPosts' => BlogPost::orderByDesc('published_at')->get(),
            'contactMessages' => ContactMessage::orderByDesc('created_at')->get(),
            'settings' => $settings,
        ]);
    }

    public function save(Request $request)
    {
        $section = $request->input('section');

        if ($section === 'settings') {
            $data = $request->validate([
                'hero_headline' => 'required|string|max:180',
                'hero_subtitle' => 'nullable|string|max:220',
                'hero_description' => 'nullable|string|max:1200',
                'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                'about_title' => 'required|string|max:180',
                'about_text' => 'nullable|string|max:1800',
                'contact_email' => 'required|email|max:180',
                'contact_phone' => 'nullable|string|max:50',
                'contact_intro' => 'nullable|string|max:400',
                'github' => 'nullable|url|max:220',
                'linkedin' => 'nullable|url|max:220',
                'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);

            Setting::updateOrCreate(['key' => 'hero_headline'], ['value' => $data['hero_headline']]);
            Setting::updateOrCreate(['key' => 'hero_subtitle'], ['value' => $data['hero_subtitle']]);
            Setting::updateOrCreate(['key' => 'hero_description'], ['value' => $data['hero_description']]);
            Setting::updateOrCreate(['key' => 'about_title'], ['value' => $data['about_title']]);
            Setting::updateOrCreate(['key' => 'about_text'], ['value' => $data['about_text']]);
            Setting::updateOrCreate(['key' => 'contact_email'], ['value' => $data['contact_email']]);
            Setting::updateOrCreate(['key' => 'contact_phone'], ['value' => $data['contact_phone']]);
            Setting::updateOrCreate(['key' => 'contact_intro'], ['value' => $data['contact_intro']]);
            Setting::updateOrCreate(['key' => 'social_links'], ['value' => [
                'github' => $data['github'],
                'linkedin' => $data['linkedin'],
            ]]);

            // Handle hero/profile image upload
            if ($request->hasFile('hero_image')) {
                $file = $request->file('hero_image');
                $original = preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
                $filename = 'hero_'.time().'_'.$original;
                $dir = public_path('uploads/hero');
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $file->move($dir, $filename);
                $url = url('uploads/hero/'.$filename);

                Setting::updateOrCreate(['key' => 'hero_image'], ['value' => $url]);
            }

            // Handle CV upload
            if ($request->hasFile('cv')) {
                $file = $request->file('cv');
                $original = preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
                $filename = 'cv_'.time().'_'.$original;
                $dir = public_path('uploads/cv');
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $file->move($dir, $filename);
                $relativePath = 'uploads/cv/'.$filename;

                Setting::updateOrCreate(['key' => 'cv_path'], ['value' => $relativePath]);
            }

            return Redirect::back()->with('success', 'Settings updated successfully.');
        }

        if ($section === 'project') {
            $data = $request->validate([
                'id' => 'nullable|integer|exists:projects,id',
                'title' => 'required|string|max:180',
                'description' => 'required|string|max:1200',
                'tags' => 'nullable|string|max:220',
                'link' => 'nullable|url|max:220',
                'image' => 'nullable|url|max:220',
                'order' => 'nullable|integer',
            ]);

            Project::updateOrCreate([
                'id' => $data['id'] ?? null,
            ], [
                'title' => $data['title'],
                'description' => $data['description'],
                'tags' => array_filter(array_map('trim', explode(',', $data['tags'] ?? ''))),
                'link' => $data['link'] ?? '',
                'image' => $data['image'] ?? '',
                'order' => $data['order'] ?? 0,
                'is_featured' => $request->has('is_featured'),
            ]);

            return Redirect::back()->with('success', 'Project saved successfully.');
        }

        if ($section === 'skill') {
            $data = $request->validate([
                'id' => 'nullable|integer|exists:skills,id',
                'name' => 'required|string|max:120',
                'category' => 'nullable|string|max:120',
                'level' => 'nullable|string|max:120',
                'order' => 'nullable|integer',
            ]);

            Skill::updateOrCreate([
                'id' => $data['id'] ?? null,
            ], [
                'name' => $data['name'],
                'category' => $data['category'] ?? '',
                'level' => $data['level'] ?? '',
                'order' => $data['order'] ?? 0,
            ]);

            return Redirect::back()->with('success', 'Skill saved successfully.');
        }

        if ($section === 'testimonial') {
            $data = $request->validate([
                'id' => 'nullable|integer|exists:testimonials,id',
                'name' => 'required|string|max:120',
                'role' => 'required|string|max:120',
                'company' => 'nullable|string|max:120',
                'message' => 'required|string|max:1200',
                'order' => 'nullable|integer',
            ]);

            Testimonial::updateOrCreate([
                'id' => $data['id'] ?? null,
            ], [
                'name' => $data['name'],
                'role' => $data['role'],
                'company' => $data['company'] ?? '',
                'message' => $data['message'],
                'order' => $data['order'] ?? 0,
            ]);

            return Redirect::back()->with('success', 'Testimonial saved successfully.');
        }

        if ($section === 'blog') {
            $data = $request->validate([
                'id' => 'nullable|integer|exists:blog_posts,id',
                'title' => 'required|string|max:180',
                'excerpt' => 'required|string|max:400',
                'content' => 'required|string|max:3000',
                'published_at' => 'nullable|date',
                'order' => 'nullable|integer',
            ]);

            BlogPost::updateOrCreate([
                'id' => $data['id'] ?? null,
            ], [
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) ?: Str::random(8),
                'excerpt' => $data['excerpt'],
                'content' => $data['content'],
                'published_at' => $data['published_at'] ? Carbon::parse($data['published_at']) : null,
                'order' => $data['order'] ?? 0,
            ]);

            return Redirect::back()->with('success', 'Blog post saved successfully.');
        }

        return Redirect::back()->withErrors(['section' => 'Invalid admin section.']);
    }

    public function delete(Request $request)
    {
        $section = $request->input('section');
        $id = $request->input('id');

        if (! $id) {
            return Redirect::back()->withErrors(['id' => 'ID missing for deletion.']);
        }

        match ($section) {
            'project' => Project::destroy($id),
            'skill' => Skill::destroy($id),
            'testimonial' => Testimonial::destroy($id),
            'blog' => BlogPost::destroy($id),
            default => null,
        };

        return Redirect::back()->with('success', ucfirst($section).' deleted successfully.');
    }
}
