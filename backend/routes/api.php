<?php

return [
  ['POST',   '/api/login',             'AuthController',  'login',        false],
  ['POST',   '/api/register',          'AuthController',  'register',     false],
  ['GET',    '/api/materiels',         'VenteController', 'getAllVentes',  true],
  ['POST',   '/api/materiels',         'VenteController', 'createVente',  true],
  ['PUT',    '/api/materiels/{id}',    'VenteController', 'updateVente',  true],
  ['DELETE', '/api/materiels/{id}',    'VenteController', 'deleteVente',  true],
  ['GET',    '/api/bilan',             'VenteController', 'getBilan',     true],
];
