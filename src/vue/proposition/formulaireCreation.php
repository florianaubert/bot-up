<form method="get" action="controleurFrontal.php">
    <fieldset>
        <legend>Mon formulaire :</legend>
        <p class="InputAddOn">
            <input type='hidden' name ='controleur' value="proposition">
            <input type='hidden' name='action' value='creerDepuisFormulaire'>
            <!--<label class="InputAddOn-item" for="depart_id">Depart</label>-->
            <!--<input class="InputAddOn-field" type="text" placeholder="Montpellier" name="depart" id="depart_id" required/>-->
        </p>
        <p class="InputAddOn">
            <input type="submit" value="Envoyer" />
        </p>
    </fieldset>
</form>