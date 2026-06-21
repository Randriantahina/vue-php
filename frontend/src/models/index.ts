export interface Materiel {
  id: number
  numero_materiel: string
  design: string
  etat: 'Mauvais' | 'Bon' | 'Abîmé'
  quantite: number
}

export interface Bilan {
  total_quantite: number
  nb_mauvais: number
  nb_bon: number
  nb_abime: number
}

export interface User {
  username: string
  email: string
}
