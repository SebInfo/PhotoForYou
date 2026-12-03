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
		$q = $this->_db->prepare('SELECT Nom, Prenom, Mail, Mdp, Type FROM users WHERE Mail = :mail');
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
