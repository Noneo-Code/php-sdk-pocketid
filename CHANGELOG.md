# Changelog

Toutes les évolutions notables de ce paquet sont consignées ici.

Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le
versionnement suit [Semantic Versioning](https://semver.org/lang/fr/).

Chaque version publiée porte un tag Git `vX.Y.Z` correspondant à sa section.

## [Non publié]

## [3.0.1] - 2026-12-17

Code identique à la 3.0.0 : à utiliser à sa place.

### Modifié

- README : exemples génériques dans le guide de migration depuis la 2.x.

## [3.0.0] - 2026-12-17

Réécriture complète, générée depuis la spec OpenAPI de
Pocket ID. Changement cassant : le README détaille la migration depuis la 2.x.

### Modifié

- **Rupture** — Routes de l'API actuelle de Pocket ID (`/api/admin/users`,
  `/api/admin/user-groups`…) : la 2.x visait des routes retirées, qui
  répondent désormais 404.
- **Rupture** — La façade `PocketID` est `final` et n'étend plus
  `Saloon\Http\Connector` : on la compose au lieu d'en hériter. Constructeur
  `(string $baseUrl, string $apiKey, int $maxRetries = 3, float $requestTimeout = 60.0, float $connectTimeout = 10.0)` ;
  l'argument nommé `token` devient `apiKey`.
- **Rupture** — Les méthodes rendent un DTO, une `Page`, une liste ou rien, au
  lieu d'une `Saloon\Http\Response` : plus de `->dto()` ni de `->throw()`.
- **Rupture** — Ressources et méthodes renommées : `oidcClients()` devient
  `clients()`, `appConfig()` devient `applicationConfiguration()`,
  `users()->updateCustomClaim()` devient
  `customClaims()->setUserCustomClaims()`, `users()->updateUserGroups()`
  devient `users()->setUserGroups()`, `updateUser()` passe de PUT à PATCH
  (`replaceUser()` pour le PUT)…
- **Rupture** — DTO à plat dans `Noneo\Sdk\PocketID\Dto` (`DtoUser` devient
  `UserDto`, `DtoUserGroup` devient `UserGroupMinimalDto` ou `UserGroupDto`),
  aux propriétés toutes nullables.
- **Rupture** — Les listes (`listUsers()`, `listUserGroups()`…) rendent une
  `Page` — 20 éléments par défaut côté Pocket ID — au lieu de tout renvoyer
  (`pagination[limit]=9999`).
- **Rupture** — Erreurs levées en `Noneo\Sdk\PocketID\Exception\*` au lieu des
  exceptions de Saloon.
- PHP `>=8.3` au lieu de `>=8.4`.

### Ajouté

- 138 opérations de la spec OpenAPI Pocket ID, réparties en 17 ressources aux
  noms stables (`listUsers`, `getUser`, `createUser`, `replaceUser` /
  `updateUser`, `setUserGroups`…), générées depuis `pocket-id-api.json` par
  `noneo/sdk-generator` ; dont les clients OIDC, API protégées, portées et
  politiques de claims, SCIM, jetons d'inscription, sessions, passkeys,
  ressources graphiques et `me()`.
- `Clear::value()` pour envoyer un `null` explicite sur un champ nullable.
- Hiérarchie `PocketIDException` lue du problem+json de Pocket ID — message
  `detail`, `errorCode()`, `requestId()`, `title()`, `errors()` — sans
  référence à la requête signée ; `ConnectionException` sur panne réseau.
- Rejeu des `429` (selon `Retry-After`) et des `5xx` idempotents, délais
  d'expiration (60 s, 10 s pour la connexion).
- HTTPS exigé hors localhost, URL d'instance terminée par `/api` refusée,
  redirections jamais suivies, clé d'API omise sur les endpoints publics.
- Filtres multiples envoyés en clés répétées
  (`filters[disabled]=true&filters[disabled]=false`).
- `Paginator` pour parcourir une collection paginée.
- `Testing\MockPocketID`, double de test sans réseau, avec
  `connectionFailure()` pour simuler une instance injoignable.
- Suite de tests (conformité à la spec, exemples du README), PHPStan niveau
  `max`, PHP-CS-Fixer, pipeline GitLab avec contrôle du code généré.

### Supprimé

- `apiKeys()->create()` et `apiKeys()->renew()` : Pocket ID les réserve
  désormais à une session de navigateur.
- `users()->createOwnOneTimeAccessToken()` et `oidcClients()->getMeta()` :
  routes retirées de Pocket ID.
- `users()->exchangeOneTimeAccessToken()` : l'échange ouvre une session de
  navigateur, sans objet pour un client par clé d'API.

## [2.4.1] - 2026-04-02

### Modifié

- Saloon `^4` au lieu de `^3.14`.

## [2.4.0] - 2026-03-17

### Ajouté

- Couverture de l'API Pocket ID d'alors : utilisateurs courants, photos de
  profil, accès à usage unique, vérification d'e-mail ; CRUD des groupes et de
  leurs membres ; clients OIDC (secrets, logos, aperçus, SCIM, clients
  autorisés) ; configuration de l'application ; journaux d'audit ; claims
  personnalisés ; clés d'API.
- `DtoUser` : `emailVerified`, `displayName`, `email` et `lastName` nullables.

## [1.0.0] - 2025-12-07

### Ajouté

- Connecteur Saloon `PocketID` (URL de l'instance, clé d'API en `X-API-KEY`).
- Utilisateurs : liste, lecture, création, claims personnalisés, groupes.
- Groupes : liste.
