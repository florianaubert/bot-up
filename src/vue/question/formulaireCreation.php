<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>formulaire</title>
</head>
<body>
<form method="get" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="question">
    <input type='hidden' name='action' value='creerDepuisFormulaire'>
    <fieldset>
        <legend>Mon formulaire :</legend>
        <p class="InputAddOn">
            <label class="InputAddOn-item" for="id_id">Login</label> :
            <input class="InputAddOn-field" type="text" placeholder="numero" name="id" id="id_id" required/>
            <label class="InputAddOn-item"for="titre_id">Nom</label> :
            <input class="InputAddOn-field" type="text" placeholder="énoncé de la question" name="titre" id="titre_id" required/>
            <label class="InputAddOn-item" for="plan">Prenom</label> :
            <input class="InputAddOn-field" type="text" placeholder="plan attendu" name="plan" id="plan_id" required/>
        </p>
        <p>
            <input type="submit" value="Envoyer" />
        </p>
    </fieldset>
</form>
</body>
</html>