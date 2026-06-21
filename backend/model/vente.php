<?php

class Materiel
{
  public ?int $id = null;
  public int $user_id;
  public string $numero_materiel;
  public string $design;
  public string $etat;
  public int $quantite;

  public function __construct(array $data)
  {
    $this->user_id = $data['user_id'];
    $this->numero_materiel = $data['numero_materiel'];
    $this->design = $data['design'];
    $this->etat = $data['etat'];
    $this->quantite = $data['quantite'];
  }
}
