<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TactiX · FIFA World Cup 2026</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="stadium-overlay"></div>
    <header>
        <a href="index.php" class="logo-link">
            <div class="logo">⚽ TactiX <span>2026</span></div>
        </a>
        <nav>
            <a href="index.php" class="active">Accueil</a>
            <a href="signup.php">Se Connecter</a>
            <a href="ranking.php">Classement</a>
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Devenez le <span class="gold">Maître des Tactiques</span></h1>
            <div class="worldcup-badge">
                <p>Coupe du Monde 2026</p>
            </div>
            <div class="countdown">
                <span id="days">00</span>j <span id="hours">00</span>h <span id="minutes">00</span>m <span id="seconds">00</span>s
            </div>
            <div class="hero-video-box">
                <video autoplay loop playsinline controls muted>
                <source src="../assets/worldcup.mp4" type="video/mp4">
            </video>
            </div>
        <a href="signup.php" class="btn btn-gold btn-glow">Commencer l'aventure ⚡</a>
        </div>
        </section>
        <section class="features">
            <div class="card">
                <div class="card-icon">📊</div>
                <h3>11 + 7</h3>
                <p>Composez votre onze titulaire et 7 remplaçants</p>
            </div>
            <div class="card">
                <div class="card-icon">🧠</div>
                <h3>IA Tactique</h3>
                <p>Analyse de synergie et suggestions en temps réel</p>
            </div>
            <div class="card">
                <div class="card-icon">⚡</div>
                <h3>Matchmaking</h3>
                <p>Simulations dynamiques et classement mondial</p>
            </div>
        </section>
    </main>
    <footer>
        <p>© TactiX 2026 — Tous droits réservés. <br> FIFA World Cup™ 2026 Fan Experience</p>
    </footer>

    <script>
        // Compte à rebours simple jusqu'au 1er juin 2026 (exemple)
        const target = new Date("June 1, 2026 00:00:00").getTime();
        function updateCountdown() {
            const now = new Date().getTime();
            const diff = target - now;
            if (diff < 0) {
                document.querySelector(".countdown").innerHTML = "C'est parti !";
                return;
            }
            const days = Math.floor(diff / (1000*60*60*24));
            const hours = Math.floor((diff % (86400000)) / 3600000);
            const mins = Math.floor((diff % 3600000) / 60000);
            const secs = Math.floor((diff % 60000) / 1000);
            document.getElementById("days").innerText = days;
            document.getElementById("hours").innerText = hours;
            document.getElementById("minutes").innerText = mins;
            document.getElementById("seconds").innerText = secs;
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
</body>
</html>