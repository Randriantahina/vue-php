<?php

require_once __DIR__ . '/../Services/VenteService.php';

class VenteController
{
  private VenteService $venteService;

  public function __construct()
  {
    $this->venteService = new VenteService();
  }

  public function getAllVentes(?array $authUser = null)
  {
    echo json_encode($this->venteService->getAllVentes());
  }

  public function createVente(?array $authUser = null)
  {
    $data            = json_decode(file_get_contents('php://input'), true);
    $data['user_id'] = $authUser['id'] ?? null;
    echo json_encode(['id' => $this->venteService->createVente($data)]);
  }

  public function updateVente(int $id, ?array $authUser = null)
  {
    $data = json_decode(file_get_contents('php://input'), true);
    echo json_encode(['success' => $this->venteService->updateVente($id, $data)]);
  }

  public function deleteVente(int $id, ?array $authUser = null)
  {
    echo json_encode(['success' => $this->venteService->deleteVente($id)]);
  }

  public function getBilan(?array $authUser = null)
  {
    echo json_encode($this->venteService->getBilan());
  }
}
