<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $profile->full_name }} - Resume</title>
    <style>
        @page {
            margin: 0;
            size: A4;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            color: #1a1a1a;
            line-height: 1.6;
            font-size: 11px;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 25mm 20mm;
            margin: 0 auto;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        .header {
            border-bottom: 3px solid #f97316;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 26px;
            color: #1a1a1a;
            margin-bottom: 3px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header .profession {
            font-size: 14px;
            color: #f97316;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .header .contact {
            font-size: 10px;
            color: #666;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header .contact span::before {
            content: "•";
            margin-right: 5px;
            color: #f97316;
        }

        .header .contact span:first-child::before {
            content: "";
            margin-right: 0;
        }

        .bio {
            font-size: 11px;
            color: #444;
            line-height: 1.7;
            margin-bottom: 18px;
            padding: 10px 12px;
            background: #fafafa;
            border-left: 3px solid #f97316;
            border-radius: 0 4px 4px 0;
        }

        .section {
            margin-bottom: 18px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #f97316;
            border-bottom: 1px solid #e5e5e5;
            padding-bottom: 5px;
            margin-bottom: 12px;
        }

        .entry {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #eee;
        }

        .entry:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .entry-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 3px;
        }

        .entry-title {
            font-size: 12px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .entry-period {
            font-size: 10px;
            color: #888;
            white-space: nowrap;
            background: #f5f5f5;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .entry-org {
            font-size: 11px;
            color: #f97316;
            font-weight: 500;
        }

        .entry-desc {
            font-size: 10px;
            color: #555;
            margin-top: 4px;
            line-height: 1.6;
        }

        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .skill {
            background: #fef3f0;
            color: #ea580c;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: 500;
            border: 1px solid #fed7aa;
        }

        .skill .level {
            color: #999;
            font-weight: 400;
            font-size: 9px;
        }

        .project {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #eee;
        }

        .project:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }

        .project-title {
            font-size: 12px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .project-tech {
            font-size: 9px;
            color: #888;
            background: #f5f5f5;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .project-desc {
            font-size: 10px;
            color: #555;
            margin-top: 3px;
            line-height: 1.5;
        }

        .social-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .social-item {
            font-size: 10px;
            color: #444;
            padding: 4px 8px;
            background: #fafafa;
            border-radius: 4px;
        }

        .social-item strong {
            color: #1a1a1a;
            font-weight: 600;
        }

        .footer {
            position: fixed;
            bottom: 15mm;
            left: 20mm;
            right: 20mm;
            padding-top: 8px;
            border-top: 1px solid #e5e5e5;
            text-align: center;
            font-size: 8px;
            color: #bbb;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="page">
        {{-- Header --}}
        <div class="header">
            <h1>{{ $profile->full_name }}</h1>
            @if($profile->profession)
            <div class="profession">{{ $profile->profession }}</div>
            @endif
            <div class="contact">
                @if($profile->location)
                <span>{{ $profile->location }}</span>
                @endif
                @if($profile->phone)
                <span>{{ $profile->phone }}</span>
                @endif
                @if($profile->user?->email)
                <span>{{ $profile->user->email }}</span>
                @endif
            </div>
        </div>

        {{-- Bio --}}
        @if($profile->bio)
        <div class="bio">{{ $profile->bio }}</div>
        @endif

        {{-- Experience & Education --}}
        @foreach($sections as $section)
            @if(in_array($section->section_type, ['experience', 'education']))
                @php $content = $section->content; @endphp
                <div class="section">
                    <div class="section-title">{{ str_replace('_', ' ', $section->section_type) }}</div>
                    @foreach($content as $item)
                    <div class="entry">
                        <div class="entry-header">
                            <div>
                                <div class="entry-title">{{ $item['title'] ?? '' }}</div>
                                <div class="entry-org">{{ $item['organization'] ?? '' }}</div>
                            </div>
                            @if(isset($item['period']))
                            <div class="entry-period">{{ $item['period'] }}</div>
                            @endif
                        </div>
                        @if(isset($item['description']))
                        <div class="entry-desc">{{ $item['description'] }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        @endforeach

        {{-- Skills --}}
        @foreach($sections as $section)
            @if($section->section_type === 'skills')
                @php $content = $section->content; @endphp
                <div class="section">
                    <div class="section-title">{{ str_replace('_', ' ', $section->section_type) }}</div>
                    <div class="skills">
                        @foreach($content as $skill)
                        <span class="skill">
                            {{ is_array($skill) ? ($skill['name'] ?? '') : $skill }}
                            @if(is_array($skill) && !empty($skill['level']))
                            <span class="level">· {{ $skill['level'] }}</span>
                            @endif
                        </span>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Projects --}}
        @foreach($sections as $section)
            @if($section->section_type === 'projects')
                @php $content = $section->content; @endphp
                <div class="section">
                    <div class="section-title">{{ str_replace('_', ' ', $section->section_type) }}</div>
                    @foreach($content as $project)
                    <div class="project">
                        <div class="project-header">
                            <div class="project-title">{{ $project['title'] ?? '' }}</div>
                            @if(isset($project['technologies']))
                            <div class="project-tech">{{ $project['technologies'] }}</div>
                            @endif
                        </div>
                        @if(isset($project['description']))
                        <div class="project-desc">{{ $project['description'] }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        @endforeach

        {{-- Social Links --}}
        @foreach($sections as $section)
            @if($section->section_type === 'social_links')
                @php $content = $section->content; @endphp
                <div class="section">
                    <div class="section-title">{{ str_replace('_', ' ', $section->section_type) }}</div>
                    <div class="social-grid">
                        @foreach($content as $link)
                        <div class="social-item">
                            <strong>{{ $link['platform'] ?? '' }}</strong><br>
                            {{ $link['url'] ?? '' }}
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        <div class="footer">
            Generated from NasHub Portfolio &middot; {{ date('d M Y') }}
        </div>
    </div>
</body>
</html>
