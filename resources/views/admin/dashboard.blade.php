@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('eyebrow', now()->format('l, d F Y'))
@section('heading', 'Welcome, ' . explode(' ', auth()->user()->name)[0])
@section('subheading', 'Manage your website pages, projects, communities, and content.')

@section('actions')
    <a href="{{ route('admin.content.index') }}" class="adm-btn adm-btn-primary" id="dashEditContentBtn">
        @include('admin.partials.icon', ['name' => 'edit']) Edit Website
    </a>
@endsection

@section('content')
    @php
        $cmsCounts = [
            'pages'       => \App\Models\Page::count(),
            'projects'    => \App\Models\Project::count(),
            'communities' => \App\Models\Community::count(),
            'cities'      => \App\Models\City::count(),
            'developers'  => \App\Models\Developer::count(),
            'amenities'   => \App\Models\Amenity::count(),
            'blogs'       => \App\Models\Blog::count(),
        ];
    @endphp

    <div class="adm-grid adm-grid-stats">
        <a href="{{ route('admin.pages.index') }}" class="adm-card adm-stat" style="text-decoration:none; color:inherit;">
            <div class="adm-stat-icon">@include('admin.partials.icon', ['name' => 'grid'])</div>
            <div class="adm-stat-label">Total Pages</div>
            <div class="adm-stat-value">{{ number_format($cmsCounts['pages']) }}</div>
        </a>
        <a href="{{ route('admin.projects.index') }}" class="adm-card adm-stat" style="text-decoration:none; color:inherit;">
            <div class="adm-stat-icon">@include('admin.partials.icon', ['name' => 'spark'])</div>
            <div class="adm-stat-label">Projects</div>
            <div class="adm-stat-value">{{ number_format($cmsCounts['projects']) }}</div>
        </a>
        <a href="{{ route('admin.communities.index') }}" class="adm-card adm-stat" style="text-decoration:none; color:inherit;">
            <div class="adm-stat-icon">@include('admin.partials.icon', ['name' => 'globe'])</div>
            <div class="adm-stat-label">Communities</div>
            <div class="adm-stat-value">{{ number_format($cmsCounts['communities']) }}</div>
        </a>
        <a href="{{ route('admin.blogs.index') }}" class="adm-card adm-stat" style="text-decoration:none; color:inherit;">
            <div class="adm-stat-icon">@include('admin.partials.icon', ['name' => 'book'])</div>
            <div class="adm-stat-label">Blog Articles</div>
            <div class="adm-stat-value">{{ number_format($cmsCounts['blogs']) }}</div>
        </a>
    </div>

    <div class="adm-grid adm-grid-2" style="margin-bottom:22px">
        <div class="adm-card" style="animation-delay:.15s">
            <div class="adm-card-head">
                <div>
                    <h2>CMS Inventory</h2>
                    <p>Overview of published entities &amp; content blocks</p>
                </div>
            </div>
            <div class="adm-card-body">
                <div class="adm-breakdown">
                    <a class="adm-breakdown-row" href="{{ route('admin.cities.index') }}" style="color:inherit">
                        <div class="adm-breakdown-top">
                            <span>Cities</span>
                            <strong>{{ number_format($cmsCounts['cities']) }}</strong>
                        </div>
                    </a>
                    <a class="adm-breakdown-row" href="{{ route('admin.developers.index') }}" style="color:inherit">
                        <div class="adm-breakdown-top">
                            <span>Developers</span>
                            <strong>{{ number_format($cmsCounts['developers']) }}</strong>
                        </div>
                    </a>
                    <a class="adm-breakdown-row" href="{{ route('admin.amenities.index') }}" style="color:inherit">
                        <div class="adm-breakdown-top">
                            <span>Amenities</span>
                            <strong>{{ number_format($cmsCounts['amenities']) }}</strong>
                        </div>
                    </a>
                </div>
                <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap">
                    <span class="adm-badge adm-badge-muted">{{ $stats['cms'] ?? 0 }} content blocks</span>
                    <span class="adm-badge adm-badge-muted">{{ $stats['toc'] ?? 0 }} TOC items live</span>
                </div>
            </div>
        </div>

        <div class="adm-card" style="animation-delay:.2s">
            <div class="adm-card-head">
                <div>
                    <h2>Quick Access</h2>
                    <p>Jump directly to key CMS modules</p>
                </div>
            </div>
            <div class="adm-card-body">
                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap:12px;">
                    <a href="{{ route('admin.pages.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'grid']) Pages
                    </a>
                    <a href="{{ route('admin.projects.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'spark']) Projects
                    </a>
                    <a href="{{ route('admin.cities.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'globe']) Cities
                    </a>
                    <a href="{{ route('admin.communities.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'globe']) Communities
                    </a>
                    <a href="{{ route('admin.developers.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'grid']) Developers
                    </a>
                    <a href="{{ route('admin.blogs.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'book']) Blog
                    </a>
                    <a href="{{ route('admin.seo.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'search']) Global SEO
                    </a>
                    <a href="{{ route('admin.footer.index') }}" class="adm-btn adm-btn-ghost" style="justify-content:flex-start;">
                        @include('admin.partials.icon', ['name' => 'list']) Footer
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
