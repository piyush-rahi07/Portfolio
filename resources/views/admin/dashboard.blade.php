@extends('layouts.app')

@section('content')
<div class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Admin Dashboard</span>
            <h2>Manage Portfolio Content</h2>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="button secondary">Logout</button>
        </form>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <div class="surface" style="padding: 30px; margin-bottom: 40px;">
        <h3>Site Settings</h3>
        <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 20px;" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section" value="settings" />
            <input type="text" name="hero_headline" value="{{ $settings['hero_headline'] ?? 'Piyush Kumar — Software Developer' }}" placeholder="Hero headline" class="form-control" required />
            <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" placeholder="Hero subtitle" class="form-control" />
            <textarea name="hero_description" rows="4" class="form-control" placeholder="Hero description">{{ $settings['hero_description'] ?? '' }}</textarea>
            <label style="margin-top:8px">Hero / Profile Image (PNG, JPG, WEBP)</label>
            <input type="file" name="hero_image" accept="image/png,image/jpeg,image/webp" class="form-control" />
            @if(!empty($settings['hero_image']))
                <p class="section-note" style="margin-top:8px;">Current image:</p>
                <img src="{{ $settings['hero_image'] }}" alt="Hero image" style="max-width:160px; border-radius:8px; display:block; margin-top:8px;" />
            @endif
            <input type="text" name="about_title" value="{{ $settings['about_title'] ?? '' }}" placeholder="About section title" class="form-control" required />
            <textarea name="about_text" rows="4" class="form-control" placeholder="About section text">{{ $settings['about_text'] ?? '' }}</textarea>
            <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" placeholder="Contact email" class="form-control" required />
            <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" placeholder="Contact phone" class="form-control" />
            <textarea name="contact_intro" rows="3" class="form-control" placeholder="Contact intro">{{ $settings['contact_intro'] ?? '' }}</textarea>
            <input type="url" name="github" value="{{ $settings['social_links']['github'] ?? '' }}" placeholder="GitHub URL" class="form-control" />
            <input type="url" name="linkedin" value="{{ $settings['social_links']['linkedin'] ?? '' }}" placeholder="LinkedIn URL" class="form-control" />
            <label style="margin-top:8px">Upload CV (PDF/DOCX)</label>
            <input type="file" name="cv" accept=".pdf,.doc,.docx" class="form-control" />
            @php
                $cvLink = $settings['cv_path'] ?? '';
                if ($cvLink && !preg_match('/^https?:\/\//', $cvLink)) {
                    $cvLink = rtrim(request()->getSchemeAndHttpHost().request()->getBasePath(), '/').'/'.ltrim($cvLink, '/');
                }
            @endphp
                @if(!empty($cvLink))
                    <p class="section-note" style="margin-top:8px;">Current CV: <a href="{{ $cvLink }}" target="_blank">Open</a></p>
                @endif
            <button type="submit" class="button">Save Settings</button>
        </form>
    </div>

    <div class="grid-2-responsive">
        <div class="surface" style="padding: 30px;">
            <h3>Projects</h3>
            <p class="section-note">Add or update portfolio work items.</p>
            @foreach($projects as $project)
                <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 24px;">
                    @csrf
                    <input type="hidden" name="section" value="project" />
                    <input type="hidden" name="id" value="{{ $project->id }}" />
                    <input type="text" name="title" value="{{ $project->title }}" class="form-control" required />
                    <textarea name="description" rows="3" class="form-control" required>{{ $project->description }}</textarea>
                    <input type="text" name="tags" value="{{ implode(', ', $project->tags ?? []) }}" class="form-control" placeholder="Tags, comma separated" />
                    <input type="url" name="link" value="{{ $project->link }}" class="form-control" placeholder="Project URL" />
                    <input type="url" name="image" value="{{ $project->image }}" class="form-control" placeholder="Image URL" />
                    <input type="number" name="order" value="{{ $project->order }}" class="form-control" placeholder="Sort order" />
                    <label style="display: flex; gap: 12px; align-items: center;">
                        <input type="checkbox" name="is_featured" {{ $project->is_featured ? 'checked' : '' }} /> Feature this project
                    </label>
                    <button type="submit" class="button">Update Project</button>
                </form>
                <form method="POST" action="{{ route('admin.delete') }}" style="margin-top: 12px; display: inline-block;">
                    @csrf
                    <input type="hidden" name="section" value="project" />
                    <input type="hidden" name="id" value="{{ $project->id }}" />
                    <button type="submit" class="button secondary">Delete</button>
                </form>
            @endforeach
            <div style="margin-top: 28px;">
                <h4>Add new project</h4>
                <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 16px;">
                    @csrf
                    <input type="hidden" name="section" value="project" />
                    <input type="text" name="title" class="form-control" placeholder="Title" required />
                    <textarea name="description" rows="3" class="form-control" placeholder="Description" required></textarea>
                    <input type="text" name="tags" class="form-control" placeholder="Tags, comma separated" />
                    <input type="url" name="link" class="form-control" placeholder="Project URL" />
                    <input type="url" name="image" class="form-control" placeholder="Image URL" />
                    <input type="number" name="order" value="0" class="form-control" placeholder="Sort order" />
                    <label style="display: flex; gap: 12px; align-items: center;">
                        <input type="checkbox" name="is_featured" /> Feature this project
                    </label>
                    <button type="submit" class="button">Create Project</button>
                </form>
            </div>
        </div>

        <div class="surface" style="padding: 30px;">
            <h3>Skills</h3>
            <p class="section-note">Manage skill tags shown on the site.</p>
            @foreach($skills as $skill)
                <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 24px;">
                    @csrf
                    <input type="hidden" name="section" value="skill" />
                    <input type="hidden" name="id" value="{{ $skill->id }}" />
                    <input type="text" name="name" value="{{ $skill->name }}" class="form-control" required />
                    <input type="text" name="category" value="{{ $skill->category }}" class="form-control" placeholder="Category" />
                    <input type="text" name="level" value="{{ $skill->level }}" class="form-control" placeholder="Level" />
                    <input type="number" name="order" value="{{ $skill->order }}" class="form-control" placeholder="Sort order" />
                    <button type="submit" class="button">Update Skill</button>
                </form>
                <form method="POST" action="{{ route('admin.delete') }}" style="margin-top: 12px; display: inline-block;">
                    @csrf
                    <input type="hidden" name="section" value="skill" />
                    <input type="hidden" name="id" value="{{ $skill->id }}" />
                    <button type="submit" class="button secondary">Delete</button>
                </form>
            @endforeach
            <div style="margin-top: 28px;">
                <h4>Add new skill</h4>
                <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 16px;">
                    @csrf
                    <input type="hidden" name="section" value="skill" />
                    <input type="text" name="name" class="form-control" placeholder="Skill name" required />
                    <input type="text" name="category" class="form-control" placeholder="Category" />
                    <input type="text" name="level" class="form-control" placeholder="Level" />
                    <input type="number" name="order" value="0" class="form-control" placeholder="Sort order" />
                    <button type="submit" class="button">Create Skill</button>
                </form>
            </div>
        </div>
    </div>

    <div class="section" style="margin-top: 40px;">
        <div class="grid-2-responsive">
            <div class="surface" style="padding: 30px;">
                <h3>Testimonials</h3>
                @foreach($testimonials as $testimonial)
                    <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 24px;">
                        @csrf
                        <input type="hidden" name="section" value="testimonial" />
                        <input type="hidden" name="id" value="{{ $testimonial->id }}" />
                        <input type="text" name="name" value="{{ $testimonial->name }}" class="form-control" required />
                        <input type="text" name="role" value="{{ $testimonial->role }}" class="form-control" required />
                        <input type="text" name="company" value="{{ $testimonial->company }}" class="form-control" placeholder="Company" />
                        <textarea name="message" rows="3" class="form-control" required>{{ $testimonial->message }}</textarea>
                        <input type="number" name="order" value="{{ $testimonial->order }}" class="form-control" placeholder="Sort order" />
                        <button type="submit" class="button">Update Testimonial</button>
                    </form>
                    <form method="POST" action="{{ route('admin.delete') }}" style="margin-top: 12px; display: inline-block;">
                        @csrf
                        <input type="hidden" name="section" value="testimonial" />
                        <input type="hidden" name="id" value="{{ $testimonial->id }}" />
                        <button type="submit" class="button secondary">Delete</button>
                    </form>
                @endforeach
                <div style="margin-top: 28px;">
                    <h4>Add testimonial</h4>
                    <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 16px;">
                        @csrf
                        <input type="hidden" name="section" value="testimonial" />
                        <input type="text" name="name" class="form-control" placeholder="Name" required />
                        <input type="text" name="role" class="form-control" placeholder="Role" required />
                        <input type="text" name="company" class="form-control" placeholder="Company" />
                        <textarea name="message" rows="3" class="form-control" placeholder="Message" required></textarea>
                        <input type="number" name="order" value="0" class="form-control" placeholder="Sort order" />
                        <button type="submit" class="button">Create Testimonial</button>
                    </form>
                </div>
            </div>

            <div class="surface" style="padding: 30px;">
                <h3>Blog Posts</h3>
                @foreach($blogPosts as $blog)
                    <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 24px;">
                        @csrf
                        <input type="hidden" name="section" value="blog" />
                        <input type="hidden" name="id" value="{{ $blog->id }}" />
                        <input type="text" name="title" value="{{ $blog->title }}" class="form-control" required />
                        <textarea name="excerpt" rows="2" class="form-control" required>{{ $blog->excerpt }}</textarea>
                        <textarea name="content" rows="4" class="form-control" required>{{ $blog->content }}</textarea>
                        <input type="datetime-local" name="published_at" value="{{ optional($blog->published_at)->format('Y-m-d\TH:i') }}" class="form-control" />
                        <input type="number" name="order" value="{{ $blog->order }}" class="form-control" placeholder="Sort order" />
                        <button type="submit" class="button">Update Blog</button>
                    </form>
                    <form method="POST" action="{{ route('admin.delete') }}" style="margin-top: 12px; display: inline-block;">
                        @csrf
                        <input type="hidden" name="section" value="blog" />
                        <input type="hidden" name="id" value="{{ $blog->id }}" />
                        <button type="submit" class="button secondary">Delete</button>
                    </form>
                @endforeach
                <div style="margin-top: 28px;">
                    <h4>Add blog post</h4>
                    <form method="POST" action="{{ route('admin.save') }}" class="input-group" style="margin-top: 16px;">
                        @csrf
                        <input type="hidden" name="section" value="blog" />
                        <input type="text" name="title" class="form-control" placeholder="Title" required />
                        <textarea name="excerpt" rows="2" class="form-control" placeholder="Excerpt" required></textarea>
                        <textarea name="content" rows="4" class="form-control" placeholder="Content" required></textarea>
                        <input type="datetime-local" name="published_at" class="form-control" />
                        <input type="number" name="order" value="0" class="form-control" placeholder="Sort order" />
                        <button type="submit" class="button">Create Blog Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="section" style="margin-top: 40px;">
        <div class="surface" style="padding: 30px;">
            <h3>Contact Requests</h3>
            @foreach($contactMessages as $message)
                <div class="surface" style="padding: 18px; margin-top: 18px; border-radius: 22px; border-color: rgba(255,255,255,0.08);">
                    <div style="display: flex; justify-content: space-between; gap: 16px; align-items: center;">
                        <div>
                            <strong>{{ $message->name }}</strong> • {{ $message->email }}
                        </div>
                        <span class="badge">{{ $message->created_at->format('d M Y') }}</span>
                    </div>
                    <p class="section-note" style="margin-top: 10px;">{{ $message->subject }}</p>
                    <p style="margin-top: 10px; color: var(--text-muted);">{{ $message->message }}</p>
                </div>
            @endforeach
            @if($contactMessages->isEmpty())
                <p class="section-note" style="margin-top: 18px;">Koi contact message abhi tak nahi aaya.</p>
            @endif
        </div>
    </div>
</div>
@endsection
