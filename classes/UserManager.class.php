<?php
class UserManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDB($db);
	}

	public function add(User $user, bool $emailPromo = false)
	{
		$q = $this->_db->prepare('INSERT INTO users(nom,prenom,type,mail,mdp,emailPromo) VALUES(:nom, :prenom, :type, :mail, :mdp, :emailPromo)');
		$q->bindValue(':nom', $user->getNom());
		$q->bindValue(':prenom', $user->getPrenom());
		$q->bindValue(':type', $user->getType());
		$q->bindValue(':mail', $user->getMail());
		$q->bindValue(':mdp', password_hash($user->getMdp(), PASSWORD_DEFAULT));
		$q->bindValue(':emailPromo', $emailPromo, PDO::PARAM_BOOL);

		$q->execute();

		$user->hydrate([
			'Id' => $this->_db->lastInsertId(),
			'Credit' => 0]);
	}

	public function getUser($sonMail)
	{
		$q = $this->_db->prepare(
			'SELECT id_user AS Id, Nom, Prenom, Mail, Mdp, Type, Credit, Abonnement, DateDebutAbonnement, EssaiUtilise, Photo, AdresseFacturation, Societe, NomPublic, Biographie, SiteWebPhotographe FROM users WHERE Mail = :mail'
		);
		$q->execute([':mail' => $sonMail]);
		$userInfo = $q->fetch(PDO::FETCH_ASSOC);
		if ($userInfo)
		{
			return new User($userInfo);
		}	
		else
		{
			return $userInfo;
		}
	}

	/**
	 * Retourne un utilisateur à partir de son identifiant.
	 *
	 * @param int $idUtilisateur Identifiant de l'utilisateur recherché.
	 * @return User|false Utilisateur trouvé ou false si absent.
	 */
	public function getUtilisateurParId($idUtilisateur)
	{
		$requete = $this->_db->prepare(
			'SELECT id_user AS Id, Nom, Prenom, Mail, Mdp, Type, Credit, Abonnement, DateDebutAbonnement, EssaiUtilise, Photo, AdresseFacturation, Societe, NomPublic, Biographie, SiteWebPhotographe FROM users WHERE id_user = :idUtilisateur'
		);
		$requete->execute([':idUtilisateur' => $idUtilisateur]);
		$userInfo = $requete->fetch(PDO::FETCH_ASSOC);

		return $userInfo === false ? false : new User($userInfo);
	}

	/**
	 * Enregistre les informations de profil propres à un utilisateur.
	 *
	 * Les champs sans rapport avec le type de compte sont enregistrés à NULL.
	 *
	 * @param User $user Utilisateur dont le profil est à mettre à jour.
	 * @return void
	 */
	public function mettreAJourProfil(User $user)
	{
		$requete = $this->_db->prepare(
			'UPDATE users
			 SET Nom = :nom,
				 Prenom = :prenom,
				 Photo = :photo,
				 AdresseFacturation = :adresseFacturation,
				 Societe = :societe,
				 NomPublic = :nomPublic,
				 Biographie = :biographie,
				 SiteWebPhotographe = :siteWebPhotographe
			 WHERE id_user = :idUtilisateur'
		);
		$requete->execute([
			':nom' => $user->getNom(),
			':prenom' => $user->getPrenom(),
			':photo' => $user->getPhoto(),
			':adresseFacturation' => $user->getAdresseFacturation(),
			':societe' => $user->getSociete(),
			':nomPublic' => $user->getNomPublic(),
			':biographie' => $user->getBiographie(),
			':siteWebPhotographe' => $user->getSiteWebPhotographe(),
			':idUtilisateur' => $user->getId()
		]);
	}

	/**
	 * Modifie le mot de passe d'un utilisateur.
	 *
	 * @param int $idUtilisateur Identifiant de l'utilisateur.
	 * @param string $motDePasse Nouveau mot de passe en clair.
	 * @return void
	 */
	public function modifierMotDePasse($idUtilisateur, $motDePasse)
	{
		$requete = $this->_db->prepare('UPDATE users SET Mdp = :motDePasse WHERE id_user = :idUtilisateur');
		$requete->execute([
			':motDePasse' => password_hash($motDePasse, PASSWORD_DEFAULT),
			':idUtilisateur' => $idUtilisateur
		]);
	}

	/**
	 * Ajoute des crédits au solde d'un client.
	 *
	 * L'incrément est effectué directement en base afin d'éviter de perdre un
	 * achat si deux demandes arrivent en même temps.
	 *
	 * @param int $idUtilisateur Identifiant du client.
	 * @param int $nombreCredits Nombre de crédits à ajouter.
	 * @return void
	 */
	public function ajouterCredits($idUtilisateur, $nombreCredits)
	{
		$idUtilisateur = (int) $idUtilisateur;
		$nombreCredits = (int) $nombreCredits;

		if ($idUtilisateur < 1 || $nombreCredits < 1)
		{
			throw new InvalidArgumentException('Les crédits et l’identifiant utilisateur doivent être positifs.');
		}

		$requete = $this->_db->prepare(
			'UPDATE users SET Credit = Credit + :nombreCredits WHERE id_user = :idUtilisateur'
		);
		$requete->execute([
			':nombreCredits' => $nombreCredits,
			':idUtilisateur' => $idUtilisateur
		]);
	}

	/**
	 * Active un abonnement et crédite le compte associé.
	 *
	 * @param int $idUtilisateur Identifiant du client.
	 * @param string $abonnement Code de l'offre choisie.
	 * @param int $nombreCredits Crédits attribués par l'offre.
	 * @param bool $estEssai Indique si l'offre active l'essai unique.
	 * @return bool True si l'activation a réussi, false si l'essai avait déjà été utilisé.
	 */
	public function activerAbonnement($idUtilisateur, $abonnement, $nombreCredits, $estEssai)
	{
		$idUtilisateur = (int) $idUtilisateur;
		$nombreCredits = (int) $nombreCredits;

		if ($idUtilisateur < 1 || $nombreCredits < 1)
		{
			throw new InvalidArgumentException('Les informations de l’abonnement sont invalides.');
		}

		$requete = $this->_db->prepare(
			'UPDATE users
			 SET Credit = Credit + :nombreCredits,
				 Abonnement = :abonnement,
				 DateDebutAbonnement = CURDATE(),
				 EssaiUtilise = CASE WHEN :estEssai = 1 THEN 1 ELSE EssaiUtilise END
				 WHERE id_user = :idUtilisateur
				   AND (:estEssaiCondition = 0 OR EssaiUtilise = 0)'
		);
		$requete->execute([
			':nombreCredits' => $nombreCredits,
			':abonnement' => $abonnement,
			':estEssai' => $estEssai ? 1 : 0,
			':estEssaiCondition' => $estEssai ? 1 : 0,
			':idUtilisateur' => $idUtilisateur
		]);

		return $requete->rowCount() === 1;
	}

	public function count()
	{
		return $this->_db->query("SELECT COUNT(*) FROM users")->fetchColumn();
	}

	public function exists($mailUser, $mdpUser)
	{
		$user = $this->getUser($mailUser);

		return $user !== false && password_verify($mdpUser, $user->getMdp());
	}

	/**
	 * Indique si une adresse e-mail est déjà utilisée.
	 *
	 * @param string $mail Adresse e-mail recherchée.
	 * @return bool True si un compte utilise déjà cette adresse.
	 */
	public function emailExiste($mail)
	{
		$requete = $this->_db->prepare('SELECT COUNT(*) FROM users WHERE Mail = :mail');
		$requete->execute([':mail' => $mail]);

		return (bool) $requete->fetchColumn();
	}

	/**
	 * Crée un jeton à usage unique pour réinitialiser un mot de passe.
	 *
	 * @param string $mail Adresse e-mail du compte.
	 * @return array|null Selector et token, ou null si le compte n'existe pas.
	 */
	public function creerJetonReinitialisation($mail)
	{
		$requete = $this->_db->prepare('SELECT id_user FROM users WHERE Mail = :mail');
		$requete->execute([':mail' => $mail]);
		$idUtilisateur = $requete->fetchColumn();

		if ($idUtilisateur === false)
		{
			return null;
		}

		$selector = bin2hex(random_bytes(8));
		$token = bin2hex(random_bytes(32));
		$dateExpiration = (new DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s');

		$requete = $this->_db->prepare('DELETE FROM password_reset_tokens WHERE id_user = :idUtilisateur');
		$requete->execute([':idUtilisateur' => $idUtilisateur]);

		$requete = $this->_db->prepare(
			'INSERT INTO password_reset_tokens(id_user, selector, token_hash, expires_at) VALUES(:idUtilisateur, :selector, :tokenHash, :dateExpiration)'
		);
		$requete->execute([
			':idUtilisateur' => $idUtilisateur,
			':selector' => $selector,
			':tokenHash' => hash('sha256', $token),
			':dateExpiration' => $dateExpiration
		]);

		return ['selector' => $selector, 'token' => $token];
	}

	/**
	 * Retourne l'identifiant du compte associé à un jeton valide.
	 *
	 * @param string $selector Identifiant public du jeton.
	 * @param string $token Secret reçu dans l'e-mail.
	 * @return int|false Identifiant du compte ou false si le jeton est invalide.
	 */
	public function getUtilisateurParJeton($selector, $token)
	{
		$requete = $this->_db->prepare(
			'SELECT id_user, token_hash, expires_at FROM password_reset_tokens WHERE selector = :selector'
		);
		$requete->execute([':selector' => $selector]);
		$jeton = $requete->fetch(PDO::FETCH_ASSOC);

		if ($jeton === false || new DateTimeImmutable($jeton['expires_at']) < new DateTimeImmutable())
		{
			return false;
		}

		if (!hash_equals($jeton['token_hash'], hash('sha256', $token)))
		{
			return false;
		}

		return (int) $jeton['id_user'];
	}

	/**
	 * Enregistre un nouveau mot de passe et supprime les jetons du compte.
	 *
	 * @param int $idUtilisateur Identifiant du compte.
	 * @param string $motDePasse Nouveau mot de passe en clair.
	 * @return void
	 */
	public function reinitialiserMotDePasse($idUtilisateur, $motDePasse)
	{
		$requete = $this->_db->prepare('UPDATE users SET Mdp = :motDePasse WHERE id_user = :idUtilisateur');
		$requete->execute([
			':motDePasse' => password_hash($motDePasse, PASSWORD_DEFAULT),
			':idUtilisateur' => $idUtilisateur
		]);

		$requete = $this->_db->prepare('DELETE FROM password_reset_tokens WHERE id_user = :idUtilisateur');
		$requete->execute([':idUtilisateur' => $idUtilisateur]);
	}

	/**
	 * Retourne les liens accessibles pour une habilitation.
	 *
	 * @param string $habilitation Code A, C, P ou V.
	 * @return array Liste des menus à afficher.
	 */
	public function getMenusParHabilitation($habilitation)
	{
		$requete = $this->_db->prepare(
			'SELECT idMenu, nomMenu, Lien FROM menu WHERE Habilitation LIKE :habilitation ORDER BY idMenu'
		);
		$requete->execute([':habilitation' => '%' . $habilitation . '%']);

		return $requete->fetchAll(PDO::FETCH_ASSOC);
	}

	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>
