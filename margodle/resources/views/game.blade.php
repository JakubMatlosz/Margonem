<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Margodle Futuristic</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #0a0a0f;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin: 0;
            overflow-x: hidden;
        }

        h1 {
            font-size: 3rem;
            color: #a64ca6;
            text-shadow: 0 0 15px #a64ca6;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        /* --- PANEL ZWYCIĘSTWA (Bez ramki w środku, duży obrazek) --- */
        .status-container {
            min-height: 350px; /* Zwiększone, by pomieścić większy obraz */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .victory-card {
            background: rgba(20, 20, 35, 0.8);
            border: 2px solid #a64ca6;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 0 50px rgba(166, 76, 166, 0.5);
            animation: powerOn 0.6s cubic-bezier(0.17, 0.67, 0.83, 0.67);
            max-width: 500px;
        }

        /* Usunięty kwadrat, tylko czysty obrazek */
        .boss-display-large {
            margin: 20px auto;
            display: block;
        }

        .boss-display-large img {
            width: 300px; /* Zwiększony rozmiar */
            height: auto;
            max-height: 350px;
            object-fit: contain;
            image-rendering: pixelated; /* Ostry styl Margonem */
            filter: drop-shadow(0 0 15px rgba(166, 76, 166, 0.8)); /* Poświata wokół samej postaci */
        }

        /* Formularz */
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            position: relative;
        }

        input[type=text] {
            padding: 15px;
            font-size: 1rem;
            border-radius: 10px;
            border: 1px solid #333;
            background: #1c1c2a;
            color: #fff;
            outline: none;
            width: 300px;
        }

        button {
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            background: #a64ca6;
            color: #fff;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover { background: #c460c4; }

        .restart-btn {
            background: #222;
            color: #a64ca6;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 30px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #333;
        }

        /* Siatka gry */
        .grid {
            display: grid;
            grid-template-columns: repeat(6, 140px);
            gap: 12px;
            justify-content: center;
        }

        .cell {
            width: 140px;
            height: 100px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 0.85rem;
            text-align: center;
            color: #fff;
            padding: 10px;
            box-sizing: border-box;
            opacity: 0;
            position: relative;
            background: #1c1c2a;
        }

        .cell i { font-size: 1.5rem; margin-bottom: 8px; }

        /* Kolory kafelków */
        .green { background: #2e7d32; box-shadow: 0 0 15px rgba(46, 125, 50, 0.6); }
        .yellow { background: #fbc02d; color: #000; box-shadow: 0 0 15px rgba(251, 192, 45, 0.6); }
        .red { background: #c62828; box-shadow: 0 0 15px rgba(198, 40, 40, 0.6); }

        .level-hint { font-size: 1.2rem; margin-top: 2px; }
        .up { animation: bounceUp 1s infinite; }
        .down { animation: bounceDown 1s infinite; }

        #suggestions {
            position: absolute; top: 55px; left: 0; background: #1c1c2a;
            border: 1px solid #444; border-radius: 8px; width: 100%;
            max-height: 200px; overflow-y: auto; display: none; z-index: 100;
        }
        #suggestions div { padding: 12px; cursor: pointer; border-bottom: 1px solid #2a2a3a; }
        #suggestions div:hover { background: #a64ca6; }

        @keyframes revealTile { to { opacity: 1; transform: translateY(0); } }
        @keyframes powerOn { from { opacity: 0; transform: scale(0.8); } to { opacity: 1; transform: scale(1); } }
        @keyframes bounceUp { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        @keyframes bounceDown { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(5px); } }
    </style>
</head>
<body>

    <h1>⚡ MARGODLE ⚡</h1>

    <div class="status-container">
        @if(isset($won) && $won)
            <div class="victory-card">
                <div style="color:#4caf50; font-size: 1.8rem; font-weight: bold; letter-spacing: 2px;">CEL ZIDENTYFIKOWANY</div>
                <div style="color:#fff; font-size: 1.4rem; margin: 10px 0;">{{ session('target_boss')->name }}</div>

                <div class="boss-display-large">
                    @if(session('target_boss')->image_url)
                        <img src="{{ session('target_boss')->image_url }}" alt="Boss">
                    @else
                        <i class="fas fa-ghost fa-6x" style="color: #333;"></i>
                    @endif
                </div>

                <div style="color: #a64ca6; font-size: 1rem; font-weight: bold; border-top: 1px solid #333; padding-top: 10px; display: inline-block;">STATUS: POKONANY</div>
            </div>
        @elseif(isset($lost) && $lost)
            <div class="victory-card" style="border-color: #f44336; box-shadow: 0 0 50px rgba(244, 67, 54, 0.4);">
                <div style="color:#f44336; font-size: 1.5rem; font-weight: bold;">MISJA PRZERWANA</div>
                <div style="color:#bbb; margin: 5px 0 15px 0;">To był: {{ session('target_boss')->name }}</div>

                <div class="boss-display-large" style="opacity: 0.5; filter: grayscale(1);">
                    @if(session('target_boss')->image_url)
                        <img src="{{ session('target_boss')->image_url }}" alt="Boss">
                    @endif
                </div>
            </div>
        @endif
    </div>

    @if(!isset($won) || !$won)
    <form method="POST" action="/game">
        @csrf
        <input type="text" id="boss-input" name="name" placeholder="Analizuj dane bossa..." autocomplete="off" required>
        <button type="submit">SKANUJ</button>
        <div id="suggestions"></div>
    </form>
    @endif

    <a href="/game/restart" class="restart-btn"><i class="fas fa-sync-alt"></i> RESETUJ SYSTEM</a>

    <div class="grid">
        @foreach($attempts as $attempt)
            @php
                $props = [
                    'name' => 'fa-ghost',
                    'rank' => 'fa-crown',
                    'level' => 'fa-arrow-up-right-dots',
                    'region' => 'fa-map-location-dot',
                    'profession' => 'fa-user-gear',
                    'element' => 'fa-bolt'
                ];
            @endphp

            @foreach($props as $prop => $iconClass)
                @php
                    $color = $attempt['result'][$prop] ?? 'gray';
                    $value = $attempt['guess']->$prop;

                    if($prop == 'profession') {
                        $valLower = mb_strtolower($value);
                        if(str_contains($valLower, 'wojownik')) $iconClass = 'fa-fist-raised';
                        elseif(str_contains($valLower, 'mag')) $iconClass = 'fa-wand-sparkles';
                        elseif(str_contains($valLower, 'łowca')) $iconClass = 'fa-crosshairs';
                        elseif(str_contains($valLower, 'tropiciel')) $iconClass = 'fa-location-crosshairs';
                        elseif(str_contains($valLower, 'tancerz ostrzy')) $iconClass = 'fa-khanda';
                        elseif(str_contains($valLower, 'paladyn')) $iconClass = 'fa-shield-halved';
                    }
                @endphp

                <div class="cell {{ $color }}" style="transform: translateY(20px);">
                    <i class="fas {{ $iconClass }}"></i>
                    <span>{{ $value }}</span>

                    @if($prop == 'level' && isset($attempt['level_hint']))
                        <div class="level-hint {{ $attempt['level_hint'] }}">
                            <i class="fas fa-angles-{{ $attempt['level_hint'] }}"></i>
                        </div>
                    @endif
                </div>
            @endforeach
        @endforeach
    </div>

    <script>
        const input = document.getElementById('boss-input');
        const suggestions = document.getElementById('suggestions');

        if(input) {
            input.addEventListener('input', function() {
                const query = this.value.trim();
                if(!query) { suggestions.style.display='none'; return; }
                fetch(`/game/search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        suggestions.innerHTML = '';
                        if(data.length > 0){
                            data.forEach(boss => {
                                const div = document.createElement('div');
                                div.textContent = boss.name;
                                div.onclick = () => { input.value = boss.name; suggestions.style.display='none'; };
                                suggestions.appendChild(div);
                            });
                            suggestions.style.display='block';
                        }
                    });
            });
        }

        window.addEventListener('load', () => {
            document.querySelectorAll('.cell').forEach((cell, index) => {
                setTimeout(() => { cell.style.animation = 'revealTile 0.4s forwards'; }, index * 60);
            });
        });
    </script>
</body>
</html>
