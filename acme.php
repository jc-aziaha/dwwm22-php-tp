<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <main>
            <section>
                <h1>
                    Entreprise ACME
                    <br>
                    Formulaire de commande de matériel
                </h1>
            </section>

            <form action="retour.php" method="get">
                <fieldset>
                    <legend>Vos coordonnées</legend>
                    <div>
                        <label for="firstName">Prénom:</label>
                        <input type="text" name="firstName" id="firstName">
                    </div>
                    <div>
                        <label for="lastName">Nom:</label>
                        <input type="text" name="lastName" id="lastName">
                    </div>
                    <div>
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email">
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Voulez-vous recevoir nos publicités?</legend>
                    <div>
                        <input type="radio" name="pub" id="yes" checked value="yes"> <label for="yes">Oui</label>
                    </div>
                    <div>
                        <input type="radio" name="pub" id="no" value="no"> <label for="no">Non</label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Cochez les articles que vous commandez (plusieurs choix possibles)</legend>
                    <div>
                        <input type="checkbox" name="articles[]" id="article-enclume" value="Enclume"> 
                        <label for="article-enclume">Enclume</label>
                    </div>
                    <div>
                        <input type="checkbox" name="articles[]" id="article-patins" value="Patins à roulettes fusées"> 
                        <label for="article-patins">Patins à roulettes fusées</label>
                    </div>
                    <div>
                        <input type="checkbox" name="articles[]" id="article-tremplin" value="Tremplin géant"> 
                        <label for="article-tremplin">Tremplin géant</label>
                    </div>
                    <div>
                        <input type="checkbox" name="articles[]" id="article-rails-de-train" value="Rails de train"> 
                        <label for="article-rails-de-train">Rails de train</label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Offre promotionnelle (Choisissez un cadeau)</legend>
                    <select name="gift">
                        <option value="Coyotte en peluche">Coyotte en peluche</option>
                        <option value="Coyotte en sucre">Coyotte en sucre</option>
                        <option value="Coyotte en plastique">Coyotte en plastique</option>
                    </select>
                </fieldset>

                <fieldset>
                    <legend>Vos commentaires</legend>
                    <textarea name="comment"></textarea>
                </fieldset>

                <div>
                    <input type="submit" value="Envoyer">
                </div>
            </form>
        </main>
    </body>
</html>