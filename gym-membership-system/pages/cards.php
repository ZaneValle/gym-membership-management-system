<?php
require '../config/database.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Cards</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <div class="container cards-page">
        <div class="main-content">
            <header class="cards-header">
                <div>
                    <h5>MEMBERSHIP</h5>
                    <h1>Membership Cards</h1>
                    <p>Create and manage membership plans.</p>
                </div>
                <a class="card-back-button" href="../index.php">Back to Dashboard</a>
            </header>

            <section class="box2 cards-section" aria-labelledby="cards-heading">
                <div class="cards-section-heading">
                    <div>
                        <h5>AVAILABLE PLANS</h5>
                        <h2 id="cards-heading">Membership options</h2>
                    </div>
                    <button class="card-create-button" type="button" onclick="window.location.href='create_card.php'">+ Create New Card</button>
                </div>

                <div class="card-content">
                    <article class="card-box bronze-card" id="bronze">
                        <span class="card-plan">Bronze</span>
                        <h2>P50.00</h2>
                        <p>Weekly access</p>
                        <button type="button" onclick="window.location.href='create_card.php'">Edit plan</button>
                    </article>

                    <article class="card-box silver-card" id="silver">
                        <span class="card-plan">Silver</span>
                        <h2>P150.00</h2>
                        <p>Monthly access</p>
                        <button type="button" onclick="window.location.href='create_card.php'">Edit plan</button>
                    </article>

                    <article class="card-box gold-card" id="gold">
                        <span class="card-plan">Gold</span>
                        <h2>P500.00</h2>
                        <p>Yearly access</p>
                        <button type="button" onclick="window.location.href='create_card.php'">Edit plan</button>
                    </article>
                </div>
            </section>
        </div>
    </div>
</body>
</html>