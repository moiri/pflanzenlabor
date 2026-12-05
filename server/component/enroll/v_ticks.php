<div class="form-check">
    <input class="form-check-input" type="checkbox" value="" name="agb" required>
    <label class="form-check-label mt-1 ml-2" for="contactSelf">
    Ich habe die
        <?php $this->print_external_link(
            "AGB",
            $this->router->generate('agb')
        ); ?>
    gelesen und bin einverstanden
    </label>
</div>
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" value="" name="newsletter">
    <label class="form-check-label mt-1 ml-2" for="contactSelf">
    Ich m&ouml;chte den Newsletter abonnieren
    </label>
</div>
