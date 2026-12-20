@php
    // แก้ข้อมูลโปรไฟล์ตรงนี้ที่เดียว
    $name = 'phonlakritkaewwong';
    $tagline = 'Learning to build for the web.';
    $about = 'นิสิตในค่าย Software Development Training Camp (88823764) กำลังเรียน HTML, PHP และ Laravel';
    $github = 'https://github.com/phonlakritkaewwong';
    $skills = ['HTML', 'PHP', 'Laravel', 'Git', 'VS Code'];
    $projects = [
        ['CAMP-68160100', 'โปรเจกต์ Laravel ของค่าย', 'https://github.com/phonlakritkaewwong/CAMP-68160100'],
    ];
@endphp
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $name }} · Profile</title>
    <style>
        :root { --bg:#08090a; --panel:#111314; --line:#23272a; --text:#e8eaea; --dim:#8b9296; --acc:#c6ff3d; }
        * { box-sizing: border-box; margin: 0; }
        body {
            min-height: 100vh; background: var(--bg); color: var(--text);
            font-family: "Segoe UI", "Noto Sans Thai", system-ui, sans-serif;
            background-image:
                linear-gradient(var(--line) 1px, transparent 1px),
                linear-gradient(90deg, var(--line) 1px, transparent 1px);
            background-size: 48px 48px; background-position: -1px -1px;
        }
        main { max-width: 880px; margin: 0 auto; padding: 12vh 24px 80px; }
        .mono { font-family: ui-monospace, "Cascadia Code", Consolas, monospace; }
        .prompt { color: var(--acc); font-size: .95rem; margin-bottom: 20px; }
        h1 { font-size: clamp(2.2rem, 7vw, 4.5rem); line-height: 1.05; letter-spacing: -.03em; word-break: break-all; }
        h1 .caret { display: inline-block; width: .5ch; height: .9em; background: var(--acc);
                    vertical-align: -.1em; margin-left: .1em; animation: blink 1s steps(1) infinite; }
        @keyframes blink { 50% { opacity: 0; } }
        .tag { margin-top: 18px; font-size: 1.25rem; color: var(--dim); }
        .about { margin-top: 28px; max-width: 56ch; line-height: 1.7; }
        h2 { margin: 56px 0 16px; font-size: .85rem; font-weight: 500; letter-spacing: .12em;
             text-transform: uppercase; color: var(--dim); }
        h2::before { content: "// "; color: var(--acc); }
        .skills { display: flex; flex-wrap: wrap; gap: 10px; list-style: none; padding: 0; }
        .skills li { padding: 8px 14px; border: 1px solid var(--line); background: var(--panel);
                     border-radius: 4px; transition: border-color .15s, color .15s; }
        .skills li:hover { border-color: var(--acc); color: var(--acc); }
        .card { display: block; padding: 20px 22px; border: 1px solid var(--line); background: var(--panel);
                border-radius: 6px; color: inherit; text-decoration: none; transition: border-color .15s, transform .15s; }
        .card:hover, .card:focus-visible { border-color: var(--acc); transform: translateY(-2px); outline: none; }
        .card b { display: block; font-size: 1.1rem; margin-bottom: 4px; }
        .card span { color: var(--dim); }
        .cta { display: inline-block; margin-top: 36px; padding: 12px 22px; background: var(--acc); color: #0a0c00;
               font-weight: 600; border-radius: 4px; text-decoration: none; }
        .cta:hover, .cta:focus-visible { filter: brightness(1.1); outline: 2px solid var(--text); outline-offset: 3px; }
        @media (prefers-reduced-motion: reduce) { h1 .caret { animation: none; } .card { transition: none; } }
    </style>
</head>
<body>
<main>
    <p class="prompt mono">~/camp $ whoami</p>
    <h1>{{ $name }}<span class="caret" aria-hidden="true"></span></h1>
    <p class="tag mono">{{ $tagline }}</p>
    <p class="about">{{ $about }}</p>

    <h2 class="mono">Skills</h2>
    <ul class="skills mono">
        @foreach ($skills as $skill)
            <li>{{ $skill }}</li>
        @endforeach
    </ul>

    <h2 class="mono">Projects</h2>
    @foreach ($projects as [$title, $desc, $url])
        <a class="card" href="{{ $url }}" target="_blank" rel="noopener">
            <b class="mono">{{ $title }}</b>
            <span>{{ $desc }}</span>
        </a>
    @endforeach

    <a class="cta mono" href="{{ $github }}" target="_blank" rel="noopener">GitHub →</a>
</main>
</body>
</html>
