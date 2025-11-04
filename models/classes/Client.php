<?php
declare(strict_types=1);

namespace models\classes;

use JsonSerializable;


/**
 * Classe représentant un client dans le CRM.
 * - Fichier : /models/classes/Client.php
 *
 * Principales fonctionnalités :
 * - Propriétés typées (id, nom, prenom, email, telephone, adresse, actif, createdAt)
 * - Constructeur depuis tableau ou valeurs individuelles
 * - Getters / setters minimalistes
 * - Validation légère (email, nom, téléphone)
 * - Sérialisation en tableau / JSON
 *
 * Remarque : cette classe représente le modèle de domaine uniquement.
 * Les opérations de persistance (DAO/Repository) doivent être implémentées séparément.
 */
class Client implements JsonSerializable
{
    public ?int $id = null;
    public string $nom = '';
    public ?string $prenom = null;
    public ?string $email = null;
    public ?string $telephone = null;
    /**
     * adresse : tableau associatif ['rue' => ..., 'code_postal' => ..., 'ville' => ..., 'pays' => ...]
     */
    public array $adresse = [];
    public ?bool $actif = null;
    public $createdAt = null;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int)$data['id'] : null;
        $this->nom = isset($data['nom']) ? trim((string)$data['nom']) : '';
        $this->prenom = isset($data['prenom']) ? trim((string)$data['prenom']) : null;
        $this->email = isset($data['email']) ? strtolower(trim((string)$data['email'])) : null;
        $this->telephone = isset($data['telephone']) ? $this->normalizePhone((string)$data['telephone']) : null;

        $this->adresse = [
            'rue' => $data['adresse']['rue'] ?? null,
            'code_postal' => $data['adresse']['code_postal'] ?? null,
            'ville' => $data['adresse']['ville'] ?? null,
            'pays' => $data['adresse']['pays'] ?? null,
        ];

        $this->actif = isset($data['actif']) ? (bool)$data['actif'] : true;

        // Normalisation de la date de création : accepte \DateTimeImmutable, \DateTime (mutable) ou string
        if (isset($data['createdAt'])) {
            if ($data['createdAt'] instanceof \DateTimeImmutable) {
                $this->createdAt = $data['createdAt'];
            } elseif ($data['createdAt'] instanceof \DateTime) {
                // convertir DateTime mutable en DateTimeImmutable
                $this->createdAt = \DateTimeImmutable::createFromMutable($data['createdAt']);
            } elseif (is_string($data['createdAt'])) {
                $this->createdAt = new \DateTimeImmutable($data['createdAt']);
            } else {
                $this->createdAt = null;
            }
        } else {
            $this->createdAt = null;
        }
    }

    /* ---------- Getters ---------- */

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): ?string { return $this->prenom; }
    public function getEmail(): ?string { return $this->email; }
    public function getTelephone(): ?string { return $this->telephone; }
    public function getAdresse(): array { return $this->adresse; }
    public function isActif(): bool { return $this->actif; }
    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    /* ---------- Utilitaires ---------- */

    public function getFullName(): string
    {
        $parts = array_filter([$this->prenom, $this->nom]);
        return implode(' ', $parts);
    }

    /**
     * Valide les données courantes et retourne la liste des erreurs (vide si OK).
     * - vérifie nom non vide
     * - vérifie email si fourni
     * - vérifie téléphone simple si fourni
     *
     * @return string[] tableau d'erreurs
     */
    public function validate(): array
    {
        $errors = [];

        if ($this->nom === '' || mb_strlen($this->nom) < 2) {
            $errors[] = 'Le nom est requis et doit contenir au moins 2 caractères.';
        }

        if ($this->email !== null && $this->email !== '' && !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'L\'adresse e‑mail est invalide.';
        }

        if ($this->telephone !== null && $this->telephone !== '' && !preg_match('/^\+?[0-9\s\-]{6,20}$/', $this->telephone)) {
            $errors[] = 'Le numéro de téléphone est invalide.';
        }

        return $errors;
    }

    /**
     * Normalise un numéro (supprime espaces / parenthèses / points, garde + si présent au début).
     */
    private function normalizePhone(string $phone): string
    {
        $phone = trim($phone);
        // conserver + initial si présent
        $leadingPlus = strpos($phone, '+') === 0 ? '+' : '';
        // retirer tout sauf chiffres
        $digits = preg_replace('/[^0-9]/', '', $phone);
        return $leadingPlus . $digits;
    }

    /* ---------- Sérialisation ---------- */

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'adresse' => $this->adresse,
            'actif' => $this->actif,
            'createdAt' => $this->createdAt ? $this->createdAt->format('c') : null,
        ];
    }

    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }

    /**
     * Crée un Client depuis une ligne PDO fetch (associative). Utilisez les noms de colonne attendus :
     * id, nom, prenom, email, telephone, adresse_rue, adresse_code_postal, adresse_ville, adresse_pays, actif, created_at
     */
    public static function fromDbRow(array $row): self
    {
        $adresse = [
            'rue' => $row['adresse_rue'] ?? null,
            'code_postal' => $row['adresse_code_postal'] ?? $row['postal'] ?? null,
            'ville' => $row['adresse_ville'] ?? null,
            'pays' => $row['adresse_pays'] ?? null,
        ];

        $data = [
            'id' => $row['id'] ?? null,
            'nom' => $row['nom'] ?? '',
            'prenom' => $row['prenom'] ?? null,
            'email' => $row['email'] ?? null,
            'telephone' => $row['telephone'] ?? null,
            'adresse' => $adresse,
            'actif' => isset($row['actif']) ? (bool)$row['actif'] : true,
            'createdAt' => $row['created_at'] ?? $row['createdAt'] ?? null,
        ];

        return new self($data);
    }
}