<?php
$total = 0;
?>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

.container {
    width: 70%;
    margin: 50px auto;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(20px);}
    to {opacity:1;}
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

.success {
    text-align:center;
    color:#00b894;
    font-weight:bold;
    margin-bottom:20px;
}

.book {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f2f2f2;
    padding:15px;
    border-radius:10px;
    margin:10px 0;
}

.book img {
    width:60px;
    border-radius:8px;
}

.total {
    margin-top:20px;
    text-align:right;
    font-size:20px;
    font-weight:bold;
}

.btns {
    margin-top:30px;
    display:flex;
    justify-content:space-between;
}

.btn {
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-weight:bold;
}

.home {
    background:#0984e3;
}

.borrow {
    background:#6c5ce7;
}
</style>

<div class="container">
    <div class="card">

        <h1>🧾 Facture</h1>
        <div class="success">✅ Paiement effectué avec succès</div>

        <?php foreach ($books as $b): 
            $total += $b['price'];
        ?>
            <div class="book">
                <div>
                    <strong><?= $b['title'] ?></strong><br>
                    <?= $b['author'] ?>
                </div>

                <img src="uploads/<?= $b['image'] ?>">

                <div style="color:green; font-weight:bold;">
                    <?= $b['price'] ?> DT
                </div>
            </div>
        <?php endforeach; ?>

        <div class="total">
            💰 Total: <?= $total ?> DT
        </div>

        <div class="btns">
            <a href="index.php?action=client" class="btn home">
                🏠 Retour catalogue
            </a>

            <a href="index.php?action=mes_emprunts" class="btn borrow">
                📚 Voir mes emprunts
            </a>
        </div>

    </div>
</div>