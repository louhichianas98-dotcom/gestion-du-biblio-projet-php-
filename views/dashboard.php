<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* dashboard */
.dashboard {
    text-align: center;
    color: white;
    padding: 80px 20px;
}

.dashboard h1 {
    font-size: 45px;
    margin-bottom: 10px;
}

.subtitle {
    opacity: 0.8;
    margin-bottom: 40px;
}

/* container */
.menu-container {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

/* cards */
.menu-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding: 30px;
    width: 230px;
    border-radius: 15px;
    text-decoration: none;
    color: white;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    display: block;
}

.menu-card h3 {
    margin: 10px 0;
}

.menu-card p {
    font-size: 14px;
    opacity: 0.8;
}

/* hover */
.menu-card:hover {
    transform: translateY(-5px) scale(1.05);
}

/* logout */
.logout {
    background: rgba(255, 0, 0, 0.2);
}
</style>


<div class="dashboard">

    <h1>🏠 Accueil</h1>
    <p class="subtitle">Bienvenue dans votre application</p>

    <div class="menu-container">

        <a href="index.php?action=books" class="menu-card">
            📚
            <h3>Livres</h3>
            <p>Gérer tous les livres</p>
        </a>

        <a href="index.php?action=logout" class="menu-card logout">
            🚪
            <h3>Déconnexion</h3>
            <p>Quitter l'application</p>
        </a>
        <a href="index.php?action=client" class="menu-card client">
    👤
          <h3>Espace Client</h3>
           <p>Accéder au catalogue</p>
        </a>

    </div>

</div>