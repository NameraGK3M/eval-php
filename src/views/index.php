<?php ob_start() ?>

<h1>Malvenue</h1>

<form method="post">

	<?php if (isset($error['name'])) : ?>
		<p class="style-error"><?= ($error['name']) ?></p>
	<?php endif ?>
	<label for="name">Entrez un nouveau nom complet : </label>
    <input type="text" name="name" id="name" />

	<?php if (isset($error['special'])) : ?>
		<p class="style-error"><?= ($error['special']) ?></p>
	<?php endif ?>
	<label for="special">Entrez la nouvelle spécialité : </label>
	<input type="text" name="special" id="special" />

	<input type="submit" value="Ajouter" />

</form>

<button onclick="window.open('/liste', '_self')">Liste de tout les coachs</button>

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>