# noneo/sdk-pocketid

SDK PHP pour l'API [Pocket ID](https://pocket-id.org/) : utilisateurs,
groupes, clients OIDC, clés d'API et journaux d'audit du fournisseur
d'identité — les 138 opérations de la spec OpenAPI accessibles par clé d'API,
réparties en 17 ressources.

> [!IMPORTANT]
> Le dépôt d'origine vit sur
> **<https://gitlab.noneo.fr/noneo/php-packages/php-sdk-pocketid>**. Le dépôt
> GitHub n'en est qu'un **miroir en lecture seule** : issues et merge requests
> se font sur le GitLab.

Le paquet est **agnostique de tout framework** : il ne dépend ni de Symfony, ni
de Laravel, et s'utilise par simple injection de dépendances.

## Installation

```bash
composer require noneo/sdk-pocketid
```

Requiert PHP `>=8.3`.

Vous venez de la 2.x ? La 3.0 est une réécriture : voir
[Migrer depuis la 2.x](#migrer-depuis-la-2x).

## Démarrage

Pocket ID est auto-hébergé : le client s'instancie avec l'**URL de
l'instance** — sans `/api`, les chemins de l'API le portent déjà — et une
**clé d'API**, envoyée dans l'en-tête `X-API-Key` :

```php
use Noneo\Sdk\PocketID\PocketID;

$pocketId = new PocketID('https://auth.example.com', $apiKey);

$user = $pocketId->users()->getUser($userId);
echo $user->displayName, ' <', $user->email, '>';

foreach ($pocketId->users()->listUsers(search: 'ada') as $user) {
    echo $user->username, "\n";
}

$pocketId->users()->setUserGroups($userId, userGroupIds: [$groupId]);
```

L'URL doit être en HTTPS — la clé part dans chaque requête —, sauf pour
`localhost`. Une URL qui se termine par `/api` est refusée : elle ferait viser
`/api/api/…`.

Une clé d'API Pocket ID porte les portées choisies à sa création
(`users:read`, `groups:write`…) : une méthode hors de ces portées lève une
`ForbiddenException`. Les méthodes de `me()` portent sur le propriétaire de la
clé. Les endpoints publics (photo de profil, logos, configuration publique,
`.well-known`, `/healthz`) sont appelés **sans** la clé : elle ne circule pas
où elle ne sert à rien. Le docblock de chaque méthode dit l'authentification
qu'elle demande.

**Appelez les méthodes avec des arguments nommés.** Les signatures suivent la
spec, l'ordre des arguments optionnels peut évoluer avec elle. Les noms sont
ceux de l'API (`displayName`, `userGroupIds`) ; les paramètres de requête à
crochets perdent leurs crochets : `pagination[page]` devient `paginationPage`,
`filters[disabled]` devient `filtersDisabled`.

### Sous Symfony

Le client se déclare comme n'importe quel service :

```yaml
# config/services.yaml
services:
    Noneo\Sdk\PocketID\PocketID:
        arguments:
            $baseUrl: '%env(POCKET_ID_BASE_URL)%'
            $apiKey: '%env(POCKET_ID_API_KEY)%'
```

Il s'injecte ensuite par son type, `Noneo\Sdk\PocketID\PocketID`. Pour
plusieurs instances, déclarez un service par instance et choisissez-le à
l'injection :

```yaml
services:
    pocket_id.secondaire:
        class: Noneo\Sdk\PocketID\PocketID
        arguments:
            $baseUrl: '%env(POCKET_ID_SECONDAIRE_BASE_URL)%'
            $apiKey: '%env(POCKET_ID_SECONDAIRE_API_KEY)%'
```

```php
use Noneo\Sdk\PocketID\PocketID;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class SynchronisationService
{
    public function __construct(
        #[Autowire(service: 'pocket_id.secondaire')]
        private PocketID $pocketId,
    ) {
    }
}
```

## Ressources et noms des méthodes

| Point d'entrée                 | Chemins                                  | Contenu                                                              |
|--------------------------------|------------------------------------------|----------------------------------------------------------------------|
| `users()`                      | `/api/admin/users…`                      | utilisateurs, leurs groupes, photo, passkeys, accès à usage unique   |
| `userGroups()`                 | `/api/admin/user-groups…`                | groupes et leurs membres                                             |
| `customClaims()`               | `/api/admin/custom-claims…`              | claims personnalisés d'un utilisateur ou d'un groupe                 |
| `clients()`                    | `/api/admin/clients…`                    | clients OIDC, secrets, logos, groupes autorisés, autorisations       |
| `scim()`                       | `/api/admin/scim…`                       | fournisseurs SCIM des clients                                        |
| `apis()`                       | `/api/admin/apis…`, `/api/admin/api-access…` | API protégées, leurs permissions et l'accès des clients              |
| `claimMappingPolicies()`       | `/api/admin/claim-mapping-policies…`     | politiques de correspondance des claims                              |
| `customScopes()`               | `/api/admin/custom-scopes…`              | portées personnalisées                                               |
| `signupTokens()`               | `/api/admin/signup-tokens…`              | jetons d'inscription                                                 |
| `sessions()`                   | `/api/admin/users/{id}/sessions…`        | sessions d'un utilisateur                                            |
| `apiKeys()`                    | `/api/api-keys…`                         | clés d'API du propriétaire de la clé                                 |
| `auditLogs()`                  | `/api/admin/audit-logs…`, `/api/audit-logs` | journaux d'audit : tous, ou ceux du propriétaire de la clé        |
| `applicationConfiguration()`   | `/api/admin/application-configuration…`  | configuration de l'instance, LDAP, e-mail de test                    |
| `applicationAssets()`          | `/api/…/application-assets…`             | logo, favicon, fond, police, photo de profil par défaut              |
| `me()`                         | `/api/users/me…`                         | le propriétaire de la clé : profil, préférences, photo, e-mail       |
| `instance()`                   | `/healthz`, `/livez`, `/api/version…`…   | santé, version, fonctionnalités, avertissements d'administration     |
| `wellKnown()`                  | `/.well-known/…`                         | JWKS, découverte OpenID Connect, métadonnées OAuth 2.0               |

Les noms sont choisis à la main, en anglais, et ne changent plus — la spec ne
fournit que des `operationId` calqués sur le chemin (`GET_/api/admin/users`) :

| Verbe                  | Méthode HTTP | Sens                                                              |
|------------------------|--------------|-------------------------------------------------------------------|
| `list…`                | `GET`        | une collection : `listUsers()`, `listUserGroups()`                |
| `get…`                 | `GET`        | un élément : `getUser($id)`                                       |
| `create…`              | `POST`       | `createUser(…)`, `createClientSecret($id)`                        |
| `replace…`             | `PUT`        | remplace la ressource : `replaceUser($id, …)`                     |
| `update…`              | `PATCH`      | ne change que les champs passés : `updateUser($id, …)`            |
| `set…`                 | `PUT`        | remplace une liste d'association : `setUserGroups($id, …)`        |
| `delete…`, `revoke…`, `reset…` | `DELETE` | `deleteUser($id)`, `revokeUserSession($id, $sessionId)`        |

Dans `users()`, ce qui appartient à un utilisateur porte `User` :
`listUserGroups($id)`, `listUserPasskeys($id)`, `resetUserProfilePicture($id)`.

### Opérations écartées

La spec décrit 159 opérations. Ne sont pas générées :

- **10 opérations réservées à une session de navigateur** (réglage
  `security`) : créer, modifier ou renouveler une clé d'API, gérer ses propres
  sessions, valider une connexion par appareil. Pocket ID les refuse à une
  clé d'API ;
- **11 opérations sans objet pour un client par clé d'API** (réglage
  `excludeOperations`) :

| Opérations                                                                  | Pourquoi                                                                 |
|-----------------------------------------------------------------------------|--------------------------------------------------------------------------|
| `POST /api/device-login/requests`, `…/{id}/exchange`                        | connexion par appareil : aboutit à une session de navigateur (cookie)    |
| `POST /api/one-time-access-token`                                           | échange un jeton à usage unique contre une session de navigateur         |
| `POST /api/one-time-access-email`                                           | formulaire de la page de connexion ; `users()->sendOneTimeAccessEmail()` en est l'équivalent d'administration |
| `POST /api/signup`, `GET` et `POST /api/signup/setup`                       | inscription et premier administrateur : parcours de navigateur           |
| `GET /api/oidc/userinfo`, `POST /api/oidc/introspect`                       | exigent le jeton OIDC d'un utilisateur ou les identifiants d'un client, pas une clé d'API ; une bibliothèque OIDC s'en charge |
| `GET /.well-known/oauth-protected-resource/api/admin/mcp`                   | destiné aux clients MCP                                                   |
| `GET /.well-known/passkey-endpoints`                                        | destiné aux gestionnaires de mots de passe                                |

Les opérations marquées `deprecated` ne seraient pas générées non plus ; la
spec actuelle n'en a pas.

## Écrire des données

Un argument laissé à `null` n'est **pas envoyé** : Pocket ID conserve la
valeur en place. Pour **vider** un champ que la spec déclare nullable, passez
`Clear::value()`, qui envoie un `null` explicite :

```php
use Noneo\Sdk\PocketID\Clear;

$pocketId->users()->updateUser(
    id: $userId,
    displayName: 'Ada L.',   // modifié
    locale: Clear::value(),  // "locale": null — la langue de l'instance s'applique
    email: null,             // absent du corps — l'adresse est conservée
);
```

- **`update…` (PATCH) ou `replace…` (PUT).** D'après la spec, seul PATCH se
  limite aux champs envoyés : avec `replace…`, envoyez la ressource complète.
- **`set…` remplace toute la liste** : `setUserGroups($id, userGroupIds: […])`
  retire l'utilisateur des groupes absents de la liste. Pour ajouter un
  groupe, relisez d'abord les groupes actuels.
- **Fichiers** : un argument `file` attend le chemin d'un fichier lisible,
  ouvert à l'envoi ; un chemin introuvable lève une
  `InvalidArgumentException` avant tout appel réseau.

```php
$pocketId->users()->updateUserProfilePicture($userId, file: '/tmp/ada.png');
$pocketId->clients()->updateClientLogo($clientId, file: '/tmp/logo.svg', light: true);
```

- **Horodatages** : un `DateTimeInterface` part en RFC 3339, en UTC
  (`2026-10-02T07:30:00Z`) ; une chaîne est envoyée telle quelle.
- **Durées** (`ttl` d'un accès à usage unique) : `'15m'`, `'24h'` ou un nombre
  de secondes.

```php
$token = $pocketId->users()->createOneTimeAccessToken($userId, ttl: '15m');
$token->token; // à transmettre à l'utilisateur
```

## Migrer depuis la 2.x

La 3.0 est une réécriture, générée depuis la spec OpenAPI de Pocket ID. Le
plus urgent : **la 2.x appelle des routes que Pocket ID a retirées**
(`/api/users/{id}`, `/api/user-groups`… répondent désormais
`404 {"error": "API endpoint not found"}`) ; la 3.0 suit l'API actuelle
(`/api/admin/users/{id}`, `/api/admin/user-groups`…).

Ce qui change :

- **La façade est `final`** et n'étend plus `Saloon\Http\Connector` : on la
  **compose** — on l'injecte, ou on l'enveloppe dans son propre service — au
  lieu d'en hériter. Son constructeur devient
  `(string $baseUrl, string $apiKey, int $maxRetries = 3, float $requestTimeout = 60.0, float $connectTimeout = 10.0)` :
  l'argument nommé `token` s'appelle `apiKey`, et les délais se passent au
  constructeur au lieu de surcharger `defaultConfig()`.
- **Plus de `Response`** : une méthode rend un DTO, une `Page`, une liste ou
  rien. Plus de `->dto()` ni de `->throw()` : une erreur lève toujours une
  exception du SDK.
- **DTO à plat**, dans `Noneo\Sdk\PocketID\Dto`, aux **propriétés toutes
  nullables** ; une liste vide peut valoir `null` (voir
  [Ce que rendent les méthodes](#ce-que-rendent-les-méthodes)).
- **Listes paginées** : la 2.x demandait 9 999 éléments d'un coup ; la 3.0
  rend une `Page` de 20 éléments par défaut (`paginationLimit` pour en
  demander plus, `Paginator` pour tout parcourir).
- **Exceptions du SDK** (`Noneo\Sdk\PocketID\Exception\*`) au lieu de celles
  de Saloon ; une panne réseau lève une `ConnectionException`.
- **Nouvelles tentatives** sur un 429 et sur un 5xx idempotent, 3 par défaut :
  pour une connexion interactive qui doit échouer vite, passez
  `maxRetries: 0`.

### Composer au lieu d'hériter

mon-application (`MonClientPocketID`) et autre-application (`MonClientPocketID`) étendent
`PocketID` pour y attacher leurs variables d'environnement — et, pour
autre-application, des délais. En 3.0, ce rôle revient à la déclaration du service
(voir [Sous Symfony](#sous-symfony)) :

```yaml
# autre-application — config/services.yaml
services:
    Noneo\Sdk\PocketID\PocketID:
        arguments:
            $baseUrl: '%env(POCKET_ID_BASE_URL)%'
            $apiKey: '%env(POCKET_ID_API_KEY)%'
            $maxRetries: 0          # une connexion interactive échoue vite
            $requestTimeout: 10.0   # au lieu de defaultConfig()
            $connectTimeout: 5.0
```

Les services reçoivent alors `PocketID` au lieu de `MonClientPocketID` ou de
`MonClientPocketID` — ce qui permet aussi de leur passer
`MockPocketID::create(…)->pocketId()` en test. Pour garder une classe à soi,
enveloppez la façade au lieu d'en hériter :

```php
use Noneo\Sdk\PocketID\PocketID;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class MonClientPocketID
{
    public PocketID $pocketId;

    public function __construct(
        #[Autowire(env: 'POCKET_ID_SECONDAIRE_BASE_URL')] string $baseUrl,
        #[Autowire(env: 'POCKET_ID_SECONDAIRE_API_KEY'), \SensitiveParameter] string $apiKey,
    ) {
        $this->pocketId = new PocketID($baseUrl, $apiKey);
    }
}
```

### Les appels de mon-application et de autre-application

| 2.x                                                                    | 3.0                                                                           | Rend                        |
|------------------------------------------------------------------------|-------------------------------------------------------------------------------|-----------------------------|
| `users()->getUser($id)->dto()`, `->throw()->dto()`                     | `users()->getUser($id)`                                                       | `UserDto`                   |
| `users()->listUsers($email)->dto()`                                    | `users()->listUsers(search: $email)`                                          | `Page` de `UserDto`         |
| `users()->createUser(email: …, emailVerified: …, username: …, …)->dto()` | `users()->createUser(username: …, email: …, emailVerified: …, …)` — mêmes arguments nommés | `UserDto`  |
| `users()->updateCustomClaim($id, $claims)`                             | `customClaims()->setUserCustomClaims($id, $claims)` — même tableau `[['key' => …, 'value' => …]]` | liste de `CustomClaimDto` |
| `users()->updateUserGroups($id, $groupIds)`                            | `users()->setUserGroups($id, userGroupIds: $groupIds)`                        | `UserDto`                   |
| `userGroups()->listUserGroups('MON_GROUPE')->dto()`          | `userGroups()->listUserGroups(search: 'MON_GROUPE')`                | `Page` de `UserGroupMinimalDto` |
| `catch (Saloon\Exceptions\Request\Statuses\NotFoundException)`         | `catch (Noneo\Sdk\PocketID\Exception\NotFoundException)`                      |                             |
| `catch (\Throwable)` pour un incident transitoire                      | `catch (Noneo\Sdk\PocketID\Exception\PocketIDException)` : réseau (`ConnectionException`), 5xx… |   |
| `defaultConfig()` surchargé (`connect_timeout`, `timeout`)             | `new PocketID(…, requestTimeout: 10.0, connectTimeout: 5.0)`                  |                             |
| `$client->withMockClient(new MockClient([…]))`                         | `MockPocketID::create([…])->pocketId()`                                       |                             |
| `MockResponse::make(…)->throw(fn (…) => new FatalRequestException(…))` | `MockPocketID::connectionFailure('timeout de connexion')`                     |                             |
| `$mock->assertSentCount(1)`                                            | `self::assertCount(1, $mock->requests())`                                     |                             |

| DTO 2.x                                   | DTO 3.0                                                                                      |
|-------------------------------------------|----------------------------------------------------------------------------------------------|
| `Dto\Users\DtoUser`                       | `Dto\UserDto` (en plus : `emailVerificationDeadline`)                                         |
| `Dto\UserGroups\DtoUserGroup`             | `Dto\UserGroupMinimalDto` dans `UserDto::$userGroups` et `userGroups()->listUserGroups()` (en plus : `userCount`) ; `Dto\UserGroupDto` pour `getUserGroup()` et `users()->listUserGroups($id)` |
| `Dto\CustomClaims\DtoCustomClaim`         | `Dto\CustomClaimDto` (mêmes `key` et `value`)                                                 |

Trois points d'attention en réécrivant :

- `UserDto::$customClaims` et `$userGroups` valent `null` quand la liste est
  vide, `$id` et les autres propriétés sont nullables : écrivez
  `$user->customClaims ?? []`.
- La recherche `search:` n'est pas une égalité : `MON_GROUPE`
  trouverait aussi `MON_GROUPE_ADMIN`. Filtrez sur `name`.
- `listUsers(search: $email)` ne rend que la première page (20 par défaut) ;
  `$page->total` donne le nombre de résultats.

La synchronisation de mon-application, en 3.0 :

```php
use Noneo\Sdk\PocketID\Dto\CustomClaimDto;
use Noneo\Sdk\PocketID\Dto\UserGroupMinimalDto;

$matches = $pocketId->users()->listUsers(search: $email);

if (($matches->total ?? count($matches)) > 1) {
    throw new \LogicException(sprintf('Utilisateur %s trouvé %d fois dans Pocket ID', $email, $matches->total));
}

$user = $matches->items[0] ?? $pocketId->users()->createUser(
    username: $username,
    email: $email,
    emailVerified: true,
    firstName: $firstName,
    lastName: $lastName,
    displayName: $firstName.' '.$lastName,
    disabled: false,
    isAdmin: false,
);
$userId = (string) $user->id;

// Le claim « external-id », s'il manque : la liste envoyée remplace l'ancienne
$claims = array_map(
    static fn (CustomClaimDto $claim): array => ['key' => $claim->key, 'value' => $claim->value],
    $user->customClaims ?? [],
);

if (!in_array('external-id', array_column($claims, 'key'), true)) {
    $claims[] = ['key' => 'external-id', 'value' => $noneoApiId];
    $pocketId->customClaims()->setUserCustomClaims($userId, $claims);
}

// Le groupe MON_GROUPE, s'il manque : search n'est pas une égalité

$hub = array_values(array_filter(
    $pocketId->userGroups()->listUserGroups(search: 'MON_GROUPE')->items,
    static fn (UserGroupMinimalDto $group): bool => 'MON_GROUPE' === $group->name,
))[0] ?? throw new \LogicException('Groupe MON_GROUPE non trouvé dans Pocket ID');

$groupIds = array_map(static fn (UserGroupMinimalDto $group): string => (string) $group->id, $user->userGroups ?? []);

if (!in_array($hub->id, $groupIds, true)) {
    $pocketId->users()->setUserGroups($userId, userGroupIds: [...$groupIds, (string) $hub->id]);
}
```

L'URL de photo que mon-application construit à la main
(`/api/users/{id}/profile-picture.png`) reste valable ; le SDK la lit aussi,
publique et sans clé : `users()->getUserProfilePicture($id)`.

Le fournisseur d'utilisateurs de autre-application, en 3.0 :

```php
use Noneo\Sdk\PocketID\Dto\UserGroupMinimalDto;
use Noneo\Sdk\PocketID\Exception\NotFoundException;
use Noneo\Sdk\PocketID\Exception\PocketIDException;

try {
    $user = $pocketId->users()->getUser($identifiant);
    $email = $user->email;
    $roles = array_map(
        static fn (UserGroupMinimalDto $group): string => str_replace('APP_', 'ROLE_', (string) $group->name),
        array_filter($user->userGroups ?? [], static fn (UserGroupMinimalDto $group): bool => str_starts_with((string) $group->name, 'APP_')),
    );
} catch (NotFoundException) {
    // compte réellement absent (404) : cache court
} catch (PocketIDException) {
    // incident transitoire (réseau, délai, 5xx…) : ne rien mettre en cache
}
```

Et son test, sans Saloon :

```php
use Noneo\Sdk\PocketID\Testing\MockPocketID;

$mock = MockPocketID::create([
    MockPocketID::connectionFailure('timeout de connexion'),
    MockPocketID::json(['id' => 'pid-123', 'email' => 'jdoe@example.test', 'userGroups' => []]),
]);
$provider = new MonFournisseurUtilisateurs($mock->pocketId(), new ArrayAdapter());
```

### Les autres méthodes de la 2.x

| 2.x                                                 | 3.0                                                              |
|-----------------------------------------------------|------------------------------------------------------------------|
| `users()->getCurrentUser()`                         | `me()->getCurrentUser()`                                         |
| `users()->updateUser($id, …)` (PUT)                 | `users()->updateUser($id, …)` (PATCH) ou `users()->replaceUser($id, …)` (PUT) |
| `users()->updateCurrentUser(…)`                     | `me()->updateCurrentUser(…)` ou `me()->replaceCurrentUser(…)`    |
| `users()->deleteUser($id)`                          | `users()->deleteUser($id)`                                       |
| `users()->getUserGroups($id)`                       | `users()->listUserGroups($id)`                                   |
| `users()->getUserProfilePicture($id)`               | `users()->getUserProfilePicture($id)`                            |
| `users()->updateUserProfilePicture($id, $path)`     | `users()->updateUserProfilePicture($id, file: $path)`            |
| `users()->resetUserProfilePicture($id)`             | `users()->resetUserProfilePicture($id)`                          |
| `users()->updateCurrentUserProfilePicture($path)`   | `me()->updateProfilePicture(file: $path)`                        |
| `users()->resetCurrentUserProfilePicture()`         | `me()->resetProfilePicture()`                                    |
| `users()->createOneTimeAccessToken($id, $expiresAt)` | `users()->createOneTimeAccessToken($id, ttl: '15m')`            |
| `users()->sendOneTimeAccessEmail($id)`              | `users()->sendOneTimeAccessEmail($id)`                           |
| `users()->sendEmailVerification()`, `verifyEmail($token)` | `me()->sendEmailVerification()`, `me()->verifyEmail($token)` |
| `users()->createOwnOneTimeAccessToken()`, `exchangeOneTimeAccessToken()` | aucun : route retirée, ou écartée (session de navigateur) |
| `userGroups()->getUserGroup($id)`, `createUserGroup(…)`, `deleteUserGroup($id)` | inchangés                              |
| `userGroups()->updateUserGroup($id, …)` (PUT)       | `userGroups()->updateUserGroup($id, …)` (PATCH) ou `replaceUserGroup($id, …)` |
| `userGroups()->updateUserGroupUsers($id, $userIds)` | `userGroups()->setUserGroupUsers($id, userIds: $userIds)`        |
| `userGroups()->updateUserGroupAllowedOidcClients($id, $ids)` | `clients()->setUserGroupAllowedClients($id, clientIds: $ids)` |
| `oidcClients()->list()`, `get()`, `create()`, `delete()` | `clients()->listClients()`, `getClient()`, `createClient()`, `deleteClient()` |
| `oidcClients()->update($id, …)`                     | `clients()->updateClient($id, …)` ou `replaceClient($id, …)`     |
| `oidcClients()->updateAllowedUserGroups($id, $ids)` | `clients()->setClientAllowedUserGroups($id, userGroupIds: $ids)` |
| `oidcClients()->createSecret($id)`                  | `clients()->createClientSecret($id)`                             |
| `oidcClients()->getLogo()`, `updateLogo()`, `deleteLogo()` | `clients()->getClientLogo()`, `updateClientLogo(file: …)`, `deleteClientLogo()` |
| `oidcClients()->getPreview($id, $userId)`           | `clients()->previewClientData($id, $userId)`                     |
| `oidcClients()->getScimServiceProvider($id)`        | `scim()->getClientScimServiceProvider($id)`                      |
| `oidcClients()->listAuthorizedClients($userId)`     | `clients()->listUserAuthorizedClients($userId)`                  |
| `oidcClients()->listOwnAuthorizedClients()`, `revokeOwnClientAuthorization($id)`, `listOwnAccessibleClients()` | `me()->listAuthorizedClients()`, `me()->revokeClientAuthorization($id)`, `me()->listAccessibleClients()` |
| `oidcClients()->getMeta($id)`                       | aucun : route retirée                                            |
| `appConfig()->list()`, `listAll()`                  | `applicationConfiguration()->listPublicApplicationConfiguration()`, `listApplicationConfiguration()` |
| `appConfig()->update($config)`                      | `applicationConfiguration()->updateApplicationConfiguration(…)` (arguments nommés) |
| `appConfig()->testEmail($email)`, `syncLdap()`      | `applicationConfiguration()->sendTestEmail()`, `syncLdap()`      |
| `auditLogs()->list()`, `listAll()`                  | `auditLogs()->listOwnAuditLogs()`, `listAuditLogs()`             |
| `auditLogs()->listClientNames()`, `listUsers()`     | `auditLogs()->listAuditLogClientNames()`, `listAuditLogUsers()`  |
| `customClaims()->getSuggestions()`                  | `customClaims()->listCustomClaimSuggestions()`                   |
| `customClaims()->updateForUser()`, `updateForUserGroup()` | `customClaims()->setUserCustomClaims()`, `setUserGroupCustomClaims()` |
| `apiKeys()->list()`, `revoke($id)`                  | `apiKeys()->listApiKeys()`, `revokeApiKey($id)`                  |
| `apiKeys()->create()`, `renew()`                    | aucun : réservés par Pocket ID à une session de navigateur       |

## Ce que rendent les méthodes

| La spec décrit la réponse…                               | La méthode rend                         |
|----------------------------------------------------------|-----------------------------------------|
| par un schéma nommé (`UserDto`…)                         | un DTO : `UserDto`                      |
| par une enveloppe `{data, pagination}` (`Paginated_…`)   | une `Page` de DTO                       |
| par un tableau d'un schéma nommé                         | une liste de DTO                        |
| de façon anonyme (configuration, JWKS…)                  | le tableau décodé                       |
| par une image ou une police                              | ses octets, en `string`                 |
| par un `204 No Content`                                  | rien (`void`)                           |
| sans corps (`syncScimServiceProvider()`)                 | la valeur décodée, `mixed`              |

Les DTO portent les noms de propriétés de l'API (`$user->displayName`), les
horodatages en `DateTimeImmutable`. Ils sont **tolérants** : toutes leurs
propriétés sont nullables, et une valeur absente ou d'un type inattendu devient
`null` au lieu de lever. Le corps d'origine reste disponible dans `raw`, champs
non documentés compris :

```php
$user = $pocketId->users()->getUser($userId);

$user->emailVerificationDeadline; // ?DateTimeImmutable
$user->customClaims ?? [];        // Pocket ID rend null pour une liste vide
$user->raw['champInconnu'] ?? null;
```

Pocket ID est écrit en Go, qui sérialise volontiers une liste vide en `null` :
une propriété de liste peut donc valoir `null`. Une page dont `data` vaut
`null` est une page vide.

`me()->getPendingEmailChange()` rend un `EmailChangeDto` aux propriétés
nulles quand aucun changement n'est en attente (réponse `204`).

## Pagination

Une `Page` se parcourt et se compte comme un tableau, et expose `items`,
`total`, `currentPage`, `lastPage` et `perPage` — les `totalItems`,
`currentPage`, `totalPages` et `itemsPerPage` de `pagination`. Pocket ID rend
20 éléments par page si `paginationLimit` n'est pas précisé. Pour parcourir
**toute** une collection, `Paginator` va chercher les pages au fil de
l'itération :

```php
use Noneo\Sdk\PocketID\Pagination\Paginator;

$users = Paginator::pages(
    fn (int $page) => $pocketId->users()->listUsers(
        paginationPage: $page,
        paginationLimit: 100,
        filtersDisabled: [false],
    ),
);

foreach ($users as $user) {
    // …
}
```

Les filtres multiples (`filtersDisabled: [true, false]`, `filtersEvent: […]`)
partent en clés répétées, `filters[disabled]=true&filters[disabled]=false`,
comme le veut le style par défaut d'OpenAPI.

## Erreurs

Tout échec lève une `Noneo\Sdk\PocketID\Exception\PocketIDException` :

| Exception                     | Cas                                                    |
|-------------------------------|--------------------------------------------------------|
| `BadRequestException`         | 400 — requête refusée, voir `errorCode()`              |
| `UnauthorizedException`       | 401 — clé absente, invalide, expirée ou révoquée       |
| `ForbiddenException`          | 403 — portée de la clé insuffisante                    |
| `NotFoundException`           | 404 — ressource introuvable, ou route inconnue de l'instance |
| `ConflictException`           | 409                                                    |
| `ValidationException`         | 422 — voir `errors()`                                  |
| `RateLimitException`          | 429, une fois les nouvelles tentatives épuisées        |
| `ClientException`             | autre 4xx                                              |
| `ServerException`             | 5xx                                                    |
| `RedirectException`           | 3xx — jamais suivi                                     |
| `ConnectionException`         | aucune réponse : DNS, TLS, délai dépassé               |
| `UnexpectedResponseException` | succès HTTP, mais corps inexploitable                  |

Pocket ID décrit ses erreurs en `application/problem+json`
(`{"title", "status", "detail", "code", "request_id"}`) :

```php
use Noneo\Sdk\PocketID\Exception\PocketIDException;
use Noneo\Sdk\PocketID\Exception\ValidationException;

try {
    $pocketId->users()->createUser(username: '');
} catch (ValidationException $exception) {
    $exception->errors();          // ['body.username' => ['…']]
} catch (PocketIDException $exception) {
    $exception->status();          // statut HTTP, 0 si aucune réponse
    $exception->getMessage();      // « detail » : 'You are not signed in'
    $exception->errorCode();       // « code » : 'not_signed_in'
    $exception->requestId();       // « request_id », à retrouver dans les journaux de l'instance
    $exception->title();           // « title » : 'Unauthorized'
    $exception->responseBody();    // corps brut, tronqué à 2 000 octets
    $exception->responseHeaders(); // Retry-After, X-Request-Id…
}
```

Une `NotFoundException` dont le message est `API endpoint not found` signale
une route que l'instance ne connaît pas — un Pocket ID plus ancien que la spec
du SDK.

Une exception ne retient jamais la requête : la clé d'API ne peut pas fuir
dans un log ou un événement Sentry par ce biais.

## Débit, nouvelles tentatives et délais

Pocket ID ne publie pas de quota pour son API, et chaque instance fixe le
sien : le SDK ne bride pas son débit a priori. Il :

- rejoue un `429` après le délai `Retry-After` annoncé (60 s au plus), quelle
  que soit la méthode ;
- rejoue un `5xx` avec un backoff exponentiel, **uniquement** pour `GET`,
  `HEAD`, `PUT` et `DELETE` — rejouer un `POST` pourrait créer un doublon, et
  un `PATCH` n'est pas forcément idempotent ;
- abandonne après 3 nouvelles tentatives (`maxRetries`, `0` pour désactiver) ;
- coupe une requête au bout de 60 s, 10 s pour la connexion.

```php
$pocketId = new PocketID(
    'https://auth.example.com',
    $apiKey,
    maxRetries: 0,
    requestTimeout: 10.0,
    connectTimeout: 5.0,
);
```

## Tester votre intégration

`MockPocketID` simule l'API sans réseau ni symbole Saloon. Il requiert
PHPUnit pour ses assertions.

```php
use Noneo\Sdk\PocketID\Testing\MockPocketID;

$mock = MockPocketID::create([
    'GET /api/admin/users/usr_1' => MockPocketID::json(['id' => 'usr_1', 'email' => 'ada@example.com']),
    'PUT /api/admin/users/*/user-groups' => MockPocketID::json(['id' => 'usr_1']),
    'GET /api/admin/user-groups' => MockPocketID::error(403, ['title' => 'Forbidden', 'status' => 403, 'detail' => 'missing scope']),
]);

$service = new MonService($mock->pocketId());
$service->synchroniser('usr_1');

$mock->assertSent('PUT', '/api/admin/users/usr_1/user-groups');
$mock->assertNotSent('DELETE', '/api/admin/users/*');

// Ce qui est réellement parti :
$request = $mock->requests()[1];
$request->query; // []
$request->body;  // ['userGroupIds' => ['grp_1']]
```

Les chemins s'écrivent comme dans la spec, depuis la racine de l'instance,
`*` servant de joker. Sans clés, les réponses sont servies dans l'ordre. Une
requête à laquelle rien ne correspond lève `UnexpectedRequestException` ;
`assertNothingElseSent()` signale les appels qu'aucun `assertSent()` n'a
couverts. `MockPocketID::connectionFailure()` simule une instance
injoignable : le code sous test reçoit une `ConnectionException`. Le double
ne rejoue jamais une erreur.

Les DTO et les pages se construisent aussi directement, pour vos propres
doubles : `new UserDto(email: 'ada@example.com')`, `new Page([$user])`.

## Suivre l'évolution de l'API

Requêtes (`src/Requests`), ressources (`src/Resource`) et DTO (`src/Dto`) sont
**générés** depuis `pocket-id-api.json` ; ne les modifiez pas à la main. Le
reste — transport, erreurs, façade, pagination, double de test — est écrit à
la main.

`pocket-id-api.json` est la spec publiée sur
<https://pocket-id.org/openapi.json>, telle quelle. Le générateur est celui,
partagé, des SDK Noneo :
[`noneo/sdk-generator`](https://gitlab.noneo.fr/noneo/php-packages/php-sdk-generator),
en dépendance de dev. Ses réglages pour Pocket ID sont dans
`generator/config.json` ; le README du générateur décrit chacun d'eux.

```bash
curl -sSfo pocket-id-api.json https://pocket-id.org/openapi.json
composer generate                  # régénère le code (vendor/bin/sdk-generator)
vendor/bin/sdk-generator --check   # le code versionné est-il à jour ?
composer check                     # tests + PHPStan + format
```

`generator/operations.json` associe chaque opération au nom de sa classe et de
sa méthode. Un nom attribué ne change plus ; pour renommer une méthode,
modifiez ce fichier puis régénérez. Une opération nouvelle y reçoit un nom
tiré de son résumé, à relire avant de committer.

Lectures propres à la spec Pocket ID, et réglage de `generator/config.json`
qui les traduit :

- les `operationId` y sont calqués sur le chemin (`GET_/api/admin/users`) :
  une opération nouvelle est nommée d'après son `summary`
  (`operationNameSources`) ;
- les listes paginées sont des enveloppes `{data, pagination}` : le SDK rend
  une `Page` (`pageEnvelope`) ;
- seule la clé d'API (`apiKey`) est portée : les opérations réservées à une
  session sont écartées, et chaque requête porte dans `SECURITY` ce que la
  spec lui reconnaît — le connecteur n'envoie pas la clé à un endpoint public
  (`security`) ;
- les opérations sans objet pour un client par clé d'API sont écartées à la
  main (`excludeOperations`, voir [Opérations écartées](#opérations-écartées)) ;
- les schémas se terminent par `Dto`, en toute casse (`apiKeyDto`,
  `ScimServiceProviderDTO`) : le suffixe est retiré avant d'ajouter `Dto`
  (`dtoSchemaSuffix`) ; trois schémas au nom trompeur sont renommés —
  `apiResponseDto` en `ApiDto`, `apiPermissionResponseDto` en
  `ApiPermissionDto`, `tokenCreatedDto` en `OneTimeAccessTokenDto`
  (`schemaNames`) ;
- la spec est en OpenAPI 3.1 : `type: [string, "null"]` y signale un champ
  nullable, ce qui ouvre `Clear::value()` sur les champs de corps
  (`clearNullableFields`) ;
- les bornes `from` et `to` des journaux d'audit sont de simples `string`
  RFC 3339 : elles acceptent aussi un `DateTimeInterface`
  (`timestampPattern`).

La spec déclare les filtres multiples au style OpenAPI par défaut — une clé
répétée par valeur — : le connecteur réécrit la chaîne de requête en
conséquence (`Support\QueryString`).

## Développement

```bash
composer install
composer check   # test + stan + cs
```

- `composer test` — suite unitaire : ni réseau, ni clé d'API. Elle confronte
  notamment chaque opération de la spec au code généré (méthode, chemin,
  authentification, paramètres, corps, type de retour) et fait passer, pour
  chaque réponse documentée, un corps où tout champ est renseigné : chacun
  doit se retrouver dans le DTO. Les exemples PHP de ce README y sont
  confrontés aux signatures réelles.
- `composer stan` — PHPStan niveau `max`.
- `composer cs` — PHP-CS-Fixer (`@Symfony`), en lecture seule.
- `composer generate` — régénère le code depuis la spec, avec
  `noneo/sdk-generator` et les réglages de `generator/config.json`.
  `vendor/bin/sdk-generator --check` vérifie, sans rien écrire, que le code
  versionné est bien celui que produit la spec.

## Dépendances

Le SDK repose sur [Saloon](https://docs.saloon.dev/) v4, mais en fait un
**détail d'implémentation** : aucune classe publique n'expose de type
`Saloon\*`, et un test par réflexion (`PublicApiSurfaceTest`) le vérifie. Une
montée de version de Saloon ne peut donc pas casser un projet consommateur.

Saloon requiert `guzzlehttp/guzzle`. Un projet Symfony aura donc Guzzle
installé en plus de `symfony/http-client` — les deux coexistent sans conflit.

## Licence

MIT
