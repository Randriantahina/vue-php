<?php

class Vente
{
  public ?int $id = null;
  public int $user_id;
  public string $product_number;
  public float $price;
  public int $quantity;
  public string $design;

  public function __construct(int $user_id, string $product_number, float $price, int $quantity, string $design)
  {
    $this->user_id = $user_id;
    $this->product_number = $product_number;
    $this->price = $price;
    $this->quantity = $quantity;
    $this->design = $design;
  }
}
