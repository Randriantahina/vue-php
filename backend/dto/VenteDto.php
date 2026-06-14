<?php

class VenteDto
{
  public ?int $id = null;
  public ?int $user_id;
  public string $product_number;
  public float $price;
  public int $quantity;
  public string $design;

  public function __construct(array $data)
  {
    $this->user_id = $data['user_id'] ?? null;
    $this->product_number = $data['product_number'];
    $this->price = $data['price'];
    $this->quantity = $data['quantity'];
    $this->design = $data['design'];
  }

  public function toArray(): array
  {
    return [
      'id' => $this->id,
      'user_id' => $this->user_id,
      'product_number' => $this->product_number,
      'price' => $this->price,
      'quantity' => $this->quantity,
      'design' => $this->design,
    ];
  }
}
