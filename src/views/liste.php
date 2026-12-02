<?php ob_start()?>

<h2>La liste :</h2>

<?php foreach ($name as $full_name) { ?>
	<p><?php $coach->getFull_name() ?></p>
	<p><?php $coach->getSpeciality() ?></p>
<?php } ?>

<!-- je voulais faire un foreach pour chaque nom et spécialité de chaque coach mais marche pas, je pense j'ai tout mélanger mais mon cerveau va boom donc bon ;-; -->

<button>Update</button>

<button>Supprimer</button> <br>

<button onclick="window.open('/index', '_self')">Retour</button>

<?php
renderTemplate('default', [
	'title' => 'Liste',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>