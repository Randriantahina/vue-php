export interface Vente {
  id: number
  product_number: string
  design: string
  price: number
  quantity: number
}

export interface BilanItem {
  design: string
  montant: number
}

export interface Bilan {
  min: number
  max: number
  total: number
  items: BilanItem[]
}

export interface User {
  username: string
  email: string
}
