<?php

$error = [];

if (!empty($_POST)) {
	$coach = new Models\Coach();

	try {
		$coach->setFull_name($_POST['name']);
	} catch (\Exception $e) {
		$error['name'] = $e->getMessage();
	}
	try {
		$coach->setSpeciality($_POST['special']);
	} catch (\Exception $e) {
		$error['special'] = $e->getMessage();
	}

	if (empty($error)) {
		try {
			$coach->addCoach();
		} catch (\Exception $e) {
			$error['global'] = "Echec d'ajout";
		}
	}
}

renderView('index', [
	'error' => $error,
]);
