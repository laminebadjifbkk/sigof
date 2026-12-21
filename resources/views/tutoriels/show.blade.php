<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('assets/img/favicon-32x32.png') }}" rel="icon">
    <title>{{ 'ONFP | Tutoriel : ' . ($tutoriel->titre ?? 'Tutoriels vidéo') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Source+Sans+3:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --forest: #0f3d2e;
            --forest-2: #17503d;
            --leaf: #1f7a57;
            --sun: #f0b323;
            --paper: #eef2ee;
            --card: #ffffff;
            --ink: #16241e;
            --muted: #5d6f66;
            --line: #d9e1db;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Source Sans 3', system-ui, sans-serif;
            color: var(--ink);
            background: var(--paper);
            display: flex;
            min-height: 100vh;
        }

        h1,
        h2 {
            font-family: 'Bricolage Grotesque', 'Source Sans 3', sans-serif;
            margin: 0;
        }

        :focus-visible {
            outline: 3px solid var(--sun);
            outline-offset: 2px;
        }

        /* ---------- Liste des tutoriels (sidebar) ---------- */
        .sidebar {
            width: 340px;
            flex-shrink: 0;
            background: var(--forest);
            color: #e6f0ea;
            padding: 28px 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--sun);
            color: var(--forest);
            display: grid;
            place-items: center;
            font-size: 1.2rem;
        }

        .brand h2 {
            font-size: 1.35rem;
            color: #fff;
            line-height: 1.1;
        }

        .brand small {
            color: #a9c4b8;
            font-size: .85rem;
        }

        .side-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .side-links a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 600;
            color: #dcebe3;
            text-decoration: none;
            background: rgba(255, 255, 255, .08);
            transition: background .2s;
        }

        .side-links a:hover {
            background: rgba(255, 255, 255, .16);
        }

        .search {
            position: relative;
        }

        .search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8fb1a2;
        }

        .search input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1px solid rgba(255, 255, 255, .15);
            background: rgba(255, 255, 255, .08);
            color: #fff;
            border-radius: 10px;
            font: inherit;
        }

        .search input::placeholder {
            color: #93b3a5;
        }

        .cat-label {
            margin: 0 0 6px 4px;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--sun);
        }

        .cat-group+.cat-group {
            margin-top: 16px;
        }

        .book-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 4px;
        }

        .book-item a {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 10px 12px;
            color: #dcebe3;
            text-decoration: none;
            border-radius: 10px;
            border-left: 4px solid transparent;
            line-height: 1.3;
            transition: background .2s;
        }

        .book-item a i {
            margin-top: 3px;
            color: #8fb1a2;
        }

        .book-item a:hover {
            background: rgba(255, 255, 255, .08);
        }

        .book-item.active a {
            background: rgba(255, 255, 255, .12);
            border-left-color: var(--sun);
            color: #fff;
            font-weight: 600;
        }

        .book-item.active a i {
            color: var(--sun);
        }

        .no-result {
            display: none;
            color: #a9c4b8;
            padding: 8px 12px;
        }

        /* ---------- Contenu ---------- */
        .content {
            flex: 1;
            min-width: 0;
            padding: 32px clamp(16px, 4vw, 56px) 56px;
        }

        .topbar {
            display: none;
        }

        .head {
            max-width: 980px;
            margin: 0 auto 24px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--forest);
            background: rgba(240, 179, 35, .28);
        }

        .head h1 {
            font-size: clamp(1.8rem, 3.6vw, 2.9rem);
            font-weight: 800;
            line-height: 1.05;
            color: var(--forest);
            letter-spacing: -.02em;
        }

        .desc {
            margin-top: 14px;
            max-width: 68ch;
            color: #33453d;
            line-height: 1.6;
            font-size: 1.05rem;
        }

        .reader {
            max-width: 980px;
            margin: 0 auto;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 12px 30px -18px rgba(15, 61, 46, .35);
        }

        .progress {
            height: 4px;
            background: var(--line);
        }

        .progress span {
            display: block;
            height: 100%;
            background: var(--sun);
        }

        .stage {
            background: #0b1511;
        }

        .player {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
        }

        .player iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        #controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px 18px;
            padding: 16px;
            border-top: 1px solid var(--line);
        }

        .pager {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        #pageNum {
            min-width: 150px;
            text-align: center;
            font-weight: 600;
            color: var(--forest);
        }

        .btn {
            border: 0;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 10px;
            background: var(--forest);
            color: #fff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .2s;
        }

        .btn:hover:not([aria-disabled="true"]) {
            background: var(--leaf);
        }

        .btn[aria-disabled="true"] {
            opacity: .4;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ---------- État vide ---------- */
        .empty {
            max-width: 980px;
            margin: 40px auto;
            text-align: center;
            padding: 70px 20px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            color: var(--muted);
        }

        .empty i {
            font-size: 2.6rem;
            color: var(--leaf);
            margin-bottom: 14px;
        }

        .empty h2 {
            color: var(--forest);
            margin-bottom: 6px;
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 900px) {
            body {
                display: block;
            }

            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: var(--forest);
                color: #fff;
                padding: 12px 16px;
                position: sticky;
                top: 0;
                z-index: 20;
            }

            .topbar strong {
                font-family: 'Bricolage Grotesque', sans-serif;
            }

            .topbar button {
                background: rgba(255, 255, 255, .12);
                color: #fff;
                border: 0;
                padding: 8px 12px;
                border-radius: 8px;
                font: inherit;
                cursor: pointer;
            }

            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 30;
                width: min(340px, 88vw);
                height: 100%;
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.open {
                transform: none;
            }

            .overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .45);
                z-index: 25;
                display: none;
            }

            .overlay.show {
                display: block;
            }

            .content {
                padding-top: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    @php
        // Liste à plat (ordre d'affichage) pour calculer précédent / suivant
        $tous = $tutoriels->values();
        $position = isset($tutoriel) ? $tous->search(fn($t) => $t->id === $tutoriel->id) : false;
        $precedent = $position !== false && $position > 0 ? $tous[$position - 1] : null;
        $suivant = $position !== false && $position < $tous->count() - 1 ? $tous[$position + 1] : null;
        $groupes = $tous->groupBy(fn($t) => $t->categorie ?: 'Général');
    @endphp

    <!-- Barre mobile -->
    <div class="topbar">
        <strong>ONFP Sénégal</strong>
        <button id="openMenu" aria-label="Ouvrir la liste des tutoriels"><i class="fas fa-bars"></i>
            Tutoriels</button>
    </div>
    <div class="overlay" id="overlay"></div>

    <!-- Liste des tutoriels -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark"><i class="fas fa-play"></i></div>
            <div>
                <h2>Tutoriels vidéo</h2>
                <small>Apprendre à utiliser SIGOF</small>
            </div>
        </div>

        <div class="side-links">
            <a href="{{ url('/') }}"><i class="fas fa-home"></i> Accueil</a>
            <a href="{{ route('manuels.showDefault') }}"><i class="fas fa-book"></i> Nos manuels</a>
        </div>

        <label class="search">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Rechercher un tutoriel" aria-label="Rechercher un tutoriel">
        </label>

        <div>
            @foreach ($groupes as $categorie => $liste)
                <div class="cat-group">
                    <h3 class="cat-label">{{ $categorie }}</h3>
                    <ul class="book-list">
                        @foreach ($liste as $t)
                            <li class="book-item {{ isset($tutoriel) && $t->id === $tutoriel->id ? 'active' : '' }}">
                                <a href="{{ route('tutoriel.view', $t) }}">
                                    <i class="fas fa-play-circle"></i> <span>{{ $t->titre }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <p class="no-result" id="noResult">Aucun tutoriel ne correspond à votre recherche.</p>
    </aside>

    <!-- Lecteur -->
    <main class="content">
        @if (isset($tutoriel))
            <header class="head">
                @if ($tutoriel->categorie)
                    <span class="tag"><i class="fas fa-folder-open"></i> {{ $tutoriel->categorie }}</span>
                @endif
                <h1>{{ $tutoriel->titre }}</h1>
                @if ($tutoriel->description)
                    <p class="desc">
                        {!! implode('', array_map(fn($line) => nl2br(e($line)), explode("\n", ucfirst($tutoriel->description)))) !!}
                    </p>
                @endif
            </header>

            <section class="reader" aria-label="Lecteur du tutoriel">
                <div class="progress">
                    <span style="width: {{ $tous->count() ? (($position + 1) / $tous->count()) * 100 : 0 }}%"></span>
                </div>

                <div class="stage">
                    <div class="player">
                        <iframe
                            src="https://www.youtube-nocookie.com/embed/{{ $tutoriel->youtube_id }}?rel=0&modestbranding=1"
                            title="{{ $tutoriel->titre }}"
                            allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                            allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>

                <div id="controls">
                    <div class="pager">
                        <a class="btn" id="prevVideo"
                            @if ($precedent) href="{{ route('tutoriel.view', $precedent) }}" @else aria-disabled="true" @endif>
                            <i class="fas fa-chevron-left"></i> Précédent
                        </a>
                        <span id="pageNum">Tutoriel {{ $position + 1 }} sur {{ $tous->count() }}</span>
                        <a class="btn" id="nextVideo"
                            @if ($suivant) href="{{ route('tutoriel.view', $suivant) }}" @else aria-disabled="true" @endif>
                            Suivant <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </section>
        @else
            <div class="empty">
                <i class="fas fa-video"></i>
                <h2>Aucun tutoriel pour le moment</h2>
                <p>Les vidéos seront bientôt disponibles. Revenez nous voir !</p>
            </div>
        @endif
    </main>

    <script>
        // Recherche dans la liste
        document.getElementById('searchInput').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            let visible = 0;
            document.querySelectorAll('.cat-group').forEach(group => {
                let inGroup = 0;
                group.querySelectorAll('.book-item').forEach(item => {
                    const match = item.textContent.toLowerCase().includes(filter);
                    item.style.display = match ? '' : 'none';
                    if (match) inGroup++;
                });
                group.style.display = inGroup ? '' : 'none';
                visible += inGroup;
            });
            document.getElementById('noResult').style.display = visible ? 'none' : 'block';
        });

        // Flèches du clavier : tutoriel précédent / suivant
        document.addEventListener('keydown', e => {
            if (e.target.tagName === 'INPUT') return;
            const prev = document.getElementById('prevVideo');
            const next = document.getElementById('nextVideo');
            if (e.key === 'ArrowLeft' && prev && prev.href) window.location = prev.href;
            if (e.key === 'ArrowRight' && next && next.href) window.location = next.href;
        });

        // Menu mobile
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const toggleMenu = open => {
            sidebar.classList.toggle('open', open);
            overlay.classList.toggle('show', open);
        };
        document.getElementById('openMenu').addEventListener('click', () => toggleMenu(true));
        overlay.addEventListener('click', () => toggleMenu(false));
    </script>

</body>

</html>
