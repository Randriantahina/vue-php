<?php

class Vente
{
  public ?int $id = null;
  public int $user_id;
  public string $product_number;
  public float $price;
  public int $quantity;
  public string $design;

  public function __construct(array $data)
  {
    $this->user_id = $data['user_id'];
    $this->product_number = $data['product_number'];
    $this->price = $data['price'];
    $this->quantity = $data['quantity'];
    $this->design = $data['design'];
  }
}
