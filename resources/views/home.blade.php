@extends('layouts.app')

@section('content')
<header class="section hero-section" id="home">
    @php
        $cvLink = $settings['cv_path'] ?? '';
        if ($cvLink && ! preg_match('/^https?:\/\//', $cvLink)) {
            $cvLink = asset($cvLink);
        }
    @endphp

    <div class="top-nav fixed-top">
        <div class="nav-links">
        <a href="#home" class="nav-link">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#projects" class="nav-link">Projects</a>
        </div>
        <div class="nav-actions">
            <a href="#contact" class="btn btn-outline-secondary button secondary">Let’s Talk</a>
        </div>
    </div>

    <div class="hero-grid">
        <div class="hero-copy">
            <h1 style="margin-top: 0px;">Piyush Kumar - Software Developer</h1>
            <p class="hero-lead">{{ $settings['hero_description'] ?? 'Crafting scalable web applications using Laravel, Python, JavaScript, and polished UI systems.' }}</p>

            <div class="hero-actions">
                @if(!empty($settings['cv_path']))
                    <a href="{{ $cvLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary button">Download Resume</a>
                @endif
                <a href="#projects" class="btn btn-outline-secondary button secondary">See Projects</a>
            </div>

            <div class="hero-badges">
                <span class="badge">Laravel</span>
                <span class="badge">Python</span>
                <span class="badge">Django</span>
                <span class="badge">JavaScript</span>
                <span class="badge">MySQL</span>
            </div>
        </div>

        <aside class="hero-panel">
            <div class="profile-card">
                @php
                    $heroImage = file_exists(public_path('image/IMG-20241102-WA0039.jpg'))
                        ? asset('image/IMG-20241102-WA0039.jpg')
                        : (!empty($settings['hero_image']) ? $settings['hero_image'] : null);
                @endphp
                @if(!empty($heroImage))
                    <div class="profile-image-frame">
                        <img src="{{ $heroImage }}" alt="Piyush Kumar" class="profile-avatar" />
                    </div>
                @endif
                <div class="profile-meta">
                    <strong>Piyush Kumar</strong>
                    <span>{{ $settings['hero_subtitle'] ?? 'Software Engineer' }}</span>
                </div>
                <div class="detail-grid">
                <div class="detail-item">
                    <span>Focus</span>
                    <strong>Web Products</strong>
                </div>
                <div class="detail-item">
                    <span>Tools</span>
                    <strong>Laravel · Python · React</strong>
                </div>
                <div class="detail-item">
                    <span>Contact</span>
                    <strong>6200915704</strong>
                </div>
                <button type="button" id="themeToggle" class="btn btn-primary button">Toggle Theme</button>
            </div>

        </div>
        </aside>
    </div>
</header>

@if(session('success'))
    <div class="message">{{ session('success') }}</div>
@endif

<section id="about" class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">About</span>
            <h2>{{ $settings['about_title'] ?? 'About Me' }}</h2>
        </div>
    </div>
    <div class="surface about-panel">
        <p>{{ $settings['about_text'] ?? 'I specialize in building responsive web systems that are fast, reliable, and built for real business use.' }}</p>
    </div>
</section>

<section id="summary" class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Snapshot</span>
            <h2>Skills & Education</h2>
        </div>
    </div>
    <div class="feature-grid">
        <div class="feature-card">
            <h3>Expertise</h3>
            <p>Laravel, Django, REST APIs, responsive front-ends, database design, and deployment workflows.</p>
        </div>
        <div class="feature-card">
            <h3>Education</h3>
            <p>BCA student at Silver Oak University, Ahmedabad. Focused on software engineering and web application architecture.</p>
        </div>
    </div>
</section>

<section id="projects" class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Projects</span>
            <h2>Featured Work</h2>
        </div>
        <form method="GET" action="{{ route('home') }}" class="search-form">
            <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Search projects..." class="form-control" />
            <button type="submit" class="btn btn-outline-secondary button secondary">Search</button>
        </form>
    </div>

    <div class="project-grid">
        @foreach($projects as $project)
            <article class="project-card">
                <div class="project-card-top">
                    <span class="eyebrow">Project</span>
                    @if($project->link)
                    @endif
                </div>
                <h3>{{ $project->title }}</h3>
                <p>{{ $project->description }}</p>
                @if($project->tags)
                    <div class="project-meta">
                        @foreach($project->tags as $tag)
                            <span class="badge">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</section>

<section id="skills" class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Skills</span>
            <h2>Technical Expertise</h2>
        </div>
    </div>
    <div class="skill-grid">
        @foreach($skills as $skill)
            <div class="skill-card surface">
                <h3>{{ $skill->name }}</h3>
                <p class="section-note">{{ $skill->category ?: 'General' }} · {{ $skill->level ?: 'Experienced' }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="contact" class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Contact</span>
            <h2>Let’s build something together</h2>
        </div>
    </div>
    <div class="surface contact-card">
        <div class="contact-grid">
            <a href="https://www.linkedin.com/in/piyush-kumar-b0a015365?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" class="contact-card-link" target="_blank">LinkedIn</a>
            <a href="https://github.com/piyush-rahi07" class="contact-card-link" target="_blank">GitHub</a>
            <a href="mailto:piyushrahi11@gmail.com" class="contact-card-link">Email</a>
            <a href="tel:6200915704" class="contact-card-link">Phone</a>
            <a href="https://wa.me/916200915704?text=Hello%20Piyush,%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20discuss%20a%20project." 
            class="contact-card-link" 
            target="_blank">
             WhatsApp
            </a>
        </div>
        @if(!empty($settings['cv_path']))
            <div class="contact-action">
                <a href="{{ $cvLink }}" target="_blank" class="btn btn-primary button">Download Resume</a>
            </div>
        @endif
    </div>
</section>

<footer>
    <p>Built with Laravel. Portfolio for Piyush Kumar.</p>
</footer>
@endsection
