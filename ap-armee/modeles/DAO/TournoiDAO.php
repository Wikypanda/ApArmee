<?php
require_once __DIR__ . '/TournioDAO.php';

/**
 * Alias pour corriger la faute de nommage historique (TournioDAO).
 */
class TournoiDAO extends TournioDAO
{
	public static function getTournoiById($id)
	{
		return parent::getTournioById($id);
	}

	public static function createTournoi($nom, $nomJeu, $nbreInscription, $statuts = 'Créé', $userId = null, $idGagnant = null)
	{
		return parent::createTournio($nom, $nomJeu, $nbreInscription, $statuts, $userId, $idGagnant);
	}

	public static function updateTournoi($id, $nom = null, $nomJeu = null, $statuts = null, $idGagnant = null)
	{
		return parent::updateTournio($id, $nom, $nomJeu, $statuts, $idGagnant);
	}

	public static function deleteTournoi($id)
	{
		return parent::deleteTournio($id);
	}
}
?>
