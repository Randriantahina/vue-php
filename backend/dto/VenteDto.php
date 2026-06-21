<?php

class VenteDto
{
  public ?int $id = null;
  public ?int $user_id;
  public string $numero_materiel;
  public string $design;
  public string $etat;
  public int $quantite;

  public function __construct(array $data)
  {
    $this->user_id = $data['user_id'] ?? null;
    $this->numero_materiel = $data['numero_materiel'];
    $this->design = $data['design'];
    $this->etat = $data['etat'];
    $this->quantite = (int) $data['quantite'];
  }

  public function toArray(): array
  {
    return [
      'id'               => $this->id,
      'user_id'          => $this->user_id,
      'numero_materiel'  => $this->numero_materiel,
      'design'           => $this->design,
      'etat'             => $this->etat,
      'quantite'         => $this->quantite,
    ];
  }
}
