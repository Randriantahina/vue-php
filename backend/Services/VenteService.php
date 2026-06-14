<?php

require_once __DIR__ . '/../Repositories/VenteRepository.php';
require_once __DIR__ . '/../dto/VenteDto.php';

class VenteService
{
  private VenteRepository $vente;

  public function __construct()
  {
    $this->vente = new VenteRepository();
  }

  public function getAllVentes(): array
  {
    return $this->vente->findAll();
  }

  public function createVente(array $data): int
  {
    $venteDto = new VenteDto($data);
    return $this->vente->create($venteDto->toArray());
  }

  public function updateVente(int $id, array $data): bool
  {
    $venteDto = new VenteDto($data);
    return $this->vente->update($id, $venteDto->toArray());
  }

  public function deleteVente(int $id): bool
  {
    return $this->vente->delete($id);
  }

  public function getBilan(): array
  {
    return $this->vente->getBilan();
  }
}
