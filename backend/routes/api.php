<?php

return [
  ['POST',   '/api/login',        'AuthController',  'login',        false],
  ['GET',    '/api/ventes',       'VenteController', 'getAllVentes',  true],
  ['POST',   '/api/ventes',       'VenteController', 'createVente',  true],
  ['PUT',    '/api/ventes/{id}',  'VenteController', 'updateVente',  true],
  ['DELETE', '/api/ventes/{id}',  'VenteController', 'deleteVente',  true],
  ['GET',    '/api/bilan',        'VenteController', 'getBilan',     true],
];
