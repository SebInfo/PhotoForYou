<?php
class User
{
	// Attributs
	private $_id;
	private $_nom;
	private $_prenom;
	private $_type;
	private $_mail;
	private $_mdp;
	private $_credit;
	private $_abonnement = null;
	private $_dateDebutAbonnement = null;
	private $_essaiUtilise = false;
	private $_photo = null;
	private $_adresseFacturation = null;
	private $_societe = null;
	private $_nomPublic = null;
	private $_biographie = null;
	private $_siteWebPhotographe = null;
	

	public function __construct(array $donnees)
	{
		$this->hydrate($donnees);
	}

	public function hydrate(array $donnees)
	{
		foreach ($donnees as $key => $value) {
			$method = 'set'.ucfirst($key);

			if (method_exists($this, $method))
			{
				$this->$method($value);
			}
		}
	}

	// Getters

	public function getId()
	{
		return $this->_id;
	}

	public function getNom()
	{
		return $this->_nom;
	}

	public function getPrenom()
	{
		return $this->_prenom;
	}

	public function getMail()
	{
		return $this->_mail;
	}

	public function getType()
	{
		return $this->_type;
	}

	public function getCredit()
	{
		return $this->_credit;
	}

	public function getMdp()
	{
		return $this->_mdp;
	}

	public function getAbonnement()
	{
		return $this->_abonnement;
	}

	public function getDateDebutAbonnement()
	{
		return $this->_dateDebutAbonnement;
	}

	public function getEssaiUtilise()
	{
		return $this->_essaiUtilise;
	}

	public function getPhoto()
	{
		return $this->_photo;
	}

	public function getAdresseFacturation()
	{
		return $this->_adresseFacturation;
	}

	public function getSociete()
	{
		return $this->_societe;
	}

	public function getNomPublic()
	{
		return $this->_nomPublic;
	}

	public function getBiographie()
	{
		return $this->_biographie;
	}

	public function getSiteWebPhotographe()
	{
		return $this->_siteWebPhotographe;
	}
	// Setters

	public function setId($id)
	{
		$id = (int) $id;
		if ($id > 0)
		{
			$this->_id = $id;
		}	
	}

	public function setCredit($credit)
	{
		$credit = (int) $credit;
		$this->_credit = $credit;
	}

	public function setNom($nom)
	{
		if (is_string($nom))
		{
			$this->_nom = $nom;
		}	
	}

	public function setPrenom($prenom)
	{
		if (is_string($prenom))
		{
			$this->_prenom = $prenom;
		}	
	}

	public function setType($type)
	{
		if (is_string($type))
		{
			$this->_type = $type;
		}
	}
	
	public function setMail($mail)
	{
		$this->_mail = $mail;
	}

	public function setMdp($mdp)
	{
		$this->_mdp = $mdp;
	}

	public function setAbonnement($abonnement)
	{
		$this->_abonnement = $abonnement;
	}

	public function setDateDebutAbonnement($dateDebutAbonnement)
	{
		$this->_dateDebutAbonnement = $dateDebutAbonnement;
	}

	public function setEssaiUtilise($essaiUtilise)
	{
		$this->_essaiUtilise = (bool) $essaiUtilise;
	}

	public function setPhoto($photo)
	{
		$this->_photo = $photo;
	}

	public function setAdresseFacturation($adresseFacturation)
	{
		$this->_adresseFacturation = $adresseFacturation;
	}

	public function setSociete($societe)
	{
		$this->_societe = $societe;
	}

	public function setNomPublic($nomPublic)
	{
		$this->_nomPublic = $nomPublic;
	}

	public function setBiographie($biographie)
	{
		$this->_biographie = $biographie;
	}

	public function setSiteWebPhotographe($siteWebPhotographe)
	{
		$this->_siteWebPhotographe = $siteWebPhotographe;
	}

}
?>
