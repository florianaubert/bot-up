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
            <label class="InputAddOn-item"for="titre_id">Titre</label> :
            <input class="InputAddOn-field" type="text" placeholder="énoncé de la question" name="titre" id="titre_id" required/>
            <label class="InputAddOn-item" for="plan">Plan</label> :
            <input class="InputAddOn-field" type="text" placeholder="plan attendu" name="plan" id="plan_id" required/>
        </p>
        <p>
            <input type="submit" value="Envoyer" />
        </p>
    </fieldset>
</form>
</body>
</html>