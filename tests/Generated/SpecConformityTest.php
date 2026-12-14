<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Generated;

use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\PocketID;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;

/**
 * Confronte le code généré à la spec OpenAPI committée, relue ici sans passer
 * par le générateur : une erreur de lecture de celui-ci ne peut donc pas se
 * valider elle-même. `generator/operations.json` — la table des noms — fait le
 * lien entre une opération et sa classe ; `generator/config.json` dit quelles
 * opérations sont écartées et quels DTO sont renommés.
 */
final class SpecConformityTest extends TestCase
{
    private const array HTTP_METHODS = ['get', 'post', 'put', 'patch', 'delete'];

    /**
     * Seule authentification que porte le SDK.
     */
    private const string API_KEY_SCHEME = 'apiKey';

    /**
     * Valeur donnée à toute chaîne d'une réponse fabriquée : un horodatage
     * valide reste une chaîne valide, si bien qu'une propriété texte comme une
     * propriété date doit la recevoir.
     */
    private const string SAMPLE_STRING = '2026-02-26T17:17:17Z';

    private const int MAX_SAMPLE_DEPTH = 8;

    private static ?string $sampleFile = null;

    public static function tearDownAfterClass(): void
    {
        if (null !== self::$sampleFile && is_file(self::$sampleFile)) {
            unlink(self::$sampleFile);
        }

        self::$sampleFile = null;
    }

    public function testTheSpecIsFullyCovered(): void
    {
        $documented = array_keys(iterator_to_array(self::operations()));
        $named = array_keys(self::names());
        sort($documented);
        sort($named);

        self::assertSame(
            $documented,
            $named,
            'generator/operations.json doit lister exactement les opérations générées : non dépréciées, accessibles par clé d\'API ou publiques, hors excludeOperations.',
        );
    }

    /**
     * Le décompte que donne le README : 159 opérations, dont 10 réservées à
     * une session de navigateur et 11 écartées à la main.
     */
    public function testTheOperationCountMatchesTheDocumentation(): void
    {
        $all = 0;
        $sessionOnly = 0;

        foreach (self::allOperations() as [$key, $operation]) {
            ++$all;
            $sessionOnly += null === self::expectedSecurity($operation) ? 1 : 0;
        }

        self::assertSame(159, $all);
        self::assertSame(10, $sessionOnly);
        self::assertCount(11, self::excluded());
        self::assertCount(138, self::names());
    }

    /**
     * @param array<array-key, mixed> $operation
     * @param array<array-key, mixed> $pathItem
     */
    #[DataProvider('operations')]
    public function testEveryOperationHasAConformingRequest(string $method, string $path, array $operation, array $pathItem): void
    {
        $class = self::requestClass($method, $path);
        self::assertTrue(class_exists($class), sprintf('Classe %s absente.', $class));

        $request = new $class(...self::placeholders((new \ReflectionClass($class))->getConstructor()));
        self::assertInstanceOf(Request::class, $request);

        self::assertSame($method, $request->getMethod()->value);
        self::assertSame($path, rawurldecode($request->resolveEndpoint()));
        self::assertSame(self::expectedSecurity($operation), constant($class.'::SECURITY'), 'Constante SECURITY.');

        $expectedQuery = self::parameterNames($operation, $pathItem, 'query');
        $actualQuery = array_keys($request->query()->all());
        sort($actualQuery);
        self::assertSame($expectedQuery, $actualQuery, 'Paramètres de requête.');

        $expectedBody = self::bodyFields($operation);

        if (null === $expectedBody) {
            self::assertNotInstanceOf(HasBody::class, $request);

            return;
        }

        self::assertInstanceOf(HasBody::class, $request);
        $sent = $request->body()->all();
        self::assertIsArray($sent);

        if ('list' === $expectedBody) {
            self::assertTrue(array_is_list($sent), 'Le corps doit être une liste.');

            return;
        }

        $actualBody = array_map(
            static fn (mixed $key, mixed $value): string => $value instanceof MultipartValue ? $value->name : (string) $key,
            array_keys($sent),
            $sent,
        );
        sort($actualBody);
        self::assertSame($expectedBody, $actualBody, 'Champs du corps.');
    }

    /**
     * Chaque opération s'appelle depuis la façade, reçoit une réponse
     * fabriquée d'après son schéma, et la rend sous le type attendu.
     *
     * @param array<array-key, mixed> $operation
     */
    #[DataProvider('operations')]
    public function testEveryOperationIsCallableFromTheFacade(string $method, string $path, array $operation): void
    {
        [$api, $reflection] = self::method($method, $path);
        $mockClient = new MockClient(['*' => self::sampleResponse($operation)]);
        $pocketId = new PocketID('https://pocket-id.test', 'secret-key', maxRetries: 0);
        $pocketId->connector()->withMockClient($mockClient);

        $api = $pocketId->{lcfirst($api)}();
        self::assertIsObject($api);
        $reflection->invokeArgs($api, self::placeholders($reflection));

        $mockClient->assertSent(self::requestClass($method, $path));
        self::assertSame(self::expectedReturnType($operation), (string) $reflection->getReturnType());
    }

    /**
     * Une réponse où chaque champ documenté est renseigné doit se retrouver,
     * champ par champ, dans les propriétés du DTO — objets imbriqués compris.
     *
     * @param array<array-key, mixed> $operation
     */
    #[DataProvider('operations')]
    public function testEveryDocumentedFieldReachesItsDto(string $method, string $path, array $operation): void
    {
        [$api, $reflection] = self::method($method, $path);
        $sample = self::sampleBody($operation);
        $pocketId = new PocketID('https://pocket-id.test', 'secret-key', maxRetries: 0);
        $pocketId->connector()->withMockClient(new MockClient(['*' => MockResponse::make(self::encode($sample))]));

        $api = $pocketId->{lcfirst($api)}();
        self::assertIsObject($api);
        $result = $reflection->invokeArgs($api, self::placeholders($reflection));

        if (!is_array($sample)) {
            $this->addToAssertionCount(1);

            return;
        }

        match (true) {
            $result instanceof Page => self::assertDtoMatches($result->items[0] ?? null, is_array($sample['data'] ?? null) ? ($sample['data'][0] ?? null) : null),
            is_object($result) => self::assertDtoMatches($result, $sample),
            is_array($result) && array_is_list($result) && is_object($result[0] ?? null) => self::assertDtoMatches($result[0], $sample[0] ?? null),
            default => self::assertNotNull($result),
        };
    }

    /**
     * Opérations que le SDK génère : non dépréciées, accessibles par clé d'API
     * ou publiques, hors `excludeOperations`.
     *
     * @return \Generator<string, array{string, string, array<array-key, mixed>, array<array-key, mixed>}>
     */
    public static function operations(): \Generator
    {
        foreach (self::allOperations() as [$key, $operation, $pathItem, $method, $path]) {
            if (null === self::expectedSecurity($operation) || in_array($key, self::excluded(), true)) {
                continue;
            }

            yield $key => [$method, $path, $operation, $pathItem];
        }
    }

    /**
     * @return \Generator<int, array{string, array<array-key, mixed>, array<array-key, mixed>, string, string}>
     */
    private static function allOperations(): \Generator
    {
        $paths = self::spec()['paths'] ?? null;
        self::assertIsArray($paths);

        foreach ($paths as $path => $pathItem) {
            self::assertIsString($path);
            self::assertIsArray($pathItem);

            foreach (self::HTTP_METHODS as $method) {
                $operation = $pathItem[$method] ?? null;

                if (!is_array($operation) || true === ($operation['deprecated'] ?? false)) {
                    continue;
                }

                yield [strtoupper($method).' '.$path, $operation, $pathItem, strtoupper($method), $path];
            }
        }
    }

    /**
     * Authentifications portées par le SDK pour cette opération : `[]` pour un
     * endpoint public, `['apiKey']` s'il accepte la clé d'API, `null` s'il
     * n'accepte que ce que le SDK ne porte pas (une session de navigateur).
     *
     * @param array<array-key, mixed> $operation
     *
     * @return list<string>|null
     */
    private static function expectedSecurity(array $operation): ?array
    {
        $alternatives = $operation['security'] ?? self::spec()['security'] ?? null;

        if (!is_array($alternatives) || [] === $alternatives) {
            return [];
        }

        $supported = [];

        foreach ($alternatives as $alternative) {
            self::assertIsArray($alternative);

            if ([] === $alternative) {
                return [];
            }

            if ([self::API_KEY_SCHEME] === array_keys($alternative)) {
                $supported[] = self::API_KEY_SCHEME;
            }
        }

        return [] === $supported ? null : array_values(array_unique($supported));
    }

    private static function assertDtoMatches(mixed $dto, mixed $raw): void
    {
        self::assertIsObject($dto);
        self::assertIsArray($raw);
        self::assertSame($raw, (new \ReflectionProperty($dto, 'raw'))->getValue($dto));

        foreach ($raw as $wire => $value) {
            $name = lcfirst(str_replace('_', '', ucwords((string) $wire, '_')));
            $label = sprintf('%s::$%s (« %s »)', $dto::class, $name, $wire);

            self::assertTrue(property_exists($dto, $name), $label.' absente.');

            $actual = (new \ReflectionProperty($dto, $name))->getValue($dto);

            if (null === $value) {
                continue;
            }

            self::assertNotNull($actual, $label.' devait être renseignée.');

            if (is_object($actual) && !$actual instanceof \DateTimeInterface) {
                self::assertDtoMatches($actual, $value);
            } elseif (is_array($actual) && is_object($actual[0] ?? null)) {
                self::assertIsArray($value);
                self::assertDtoMatches($actual[0], $value[0] ?? null);
            }
        }
    }

    /**
     * @return array{string, \ReflectionMethod}
     */
    private static function method(string $method, string $path): array
    {
        [$resource, $name] = explode('/', self::names()[$method.' '.$path]);
        $class = 'Noneo\\Sdk\\PocketID\\Resource\\'.$resource;

        self::assertTrue(method_exists(PocketID::class, lcfirst($resource)), sprintf('PocketID::%s() absente.', lcfirst($resource)));
        self::assertTrue(method_exists($class, lcfirst($name)), sprintf('%s::%s() absente.', $class, lcfirst($name)));

        return [$resource, new \ReflectionMethod($class, lcfirst($name))];
    }

    /**
     * @return class-string
     */
    private static function requestClass(string $method, string $path): string
    {
        $name = self::names()[$method.' '.$path] ?? null;
        self::assertIsString($name, sprintf('%s %s absent de generator/operations.json.', $method, $path));

        /** @var class-string $class */
        $class = 'Noneo\\Sdk\\PocketID\\Requests\\'.str_replace('/', '\\', $name);

        return $class;
    }

    /**
     * Une valeur par paramètre, optionnels compris, pour que requête et corps
     * portent tout ce que la classe sait envoyer. Un fichier à envoyer doit
     * exister : il est créé une fois pour toutes.
     *
     * @return array<string, mixed>
     */
    private static function placeholders(?\ReflectionMethod $method): array
    {
        $arguments = [];

        foreach ($method?->getParameters() ?? [] as $parameter) {
            $name = $parameter->getName();
            $types = array_map(
                static fn (string $type): string => ltrim($type, '?'),
                explode('|', (string) $parameter->getType()),
            );

            $arguments[$name] = match (true) {
                'additional' === $name => ['additional_key' => 'value'],
                'file' === $name => self::sampleFile(),
                in_array('string', $types, true) => '{'.$name.'}',
                in_array('int', $types, true) => 7,
                in_array('float', $types, true) => 1.5,
                in_array('bool', $types, true) => true,
                in_array('array', $types, true) => ['value'],
                default => 'value',
            };
        }

        return $arguments;
    }

    private static function sampleFile(): string
    {
        if (null === self::$sampleFile) {
            self::$sampleFile = (string) tempnam(sys_get_temp_dir(), 'pocketid');
            file_put_contents(self::$sampleFile, 'image');
        }

        return self::$sampleFile;
    }

    /**
     * @param array<array-key, mixed> $operation
     * @param array<array-key, mixed> $pathItem
     *
     * @return list<string>
     */
    private static function parameterNames(array $operation, array $pathItem, string $in): array
    {
        $names = [];

        foreach ([$pathItem['parameters'] ?? [], $operation['parameters'] ?? []] as $parameters) {
            self::assertIsArray($parameters);

            foreach ($parameters as $parameter) {
                if (is_array($parameter) && $in === ($parameter['in'] ?? null) && is_string($parameter['name'] ?? null)) {
                    $names[$parameter['name']] = true;
                }
            }
        }

        $names = array_map(strval(...), array_keys($names));
        sort($names);

        return $names;
    }

    /**
     * Champs attendus dans le corps, `'list'` pour un corps tableau, `null`
     * sans corps.
     *
     * @param array<array-key, mixed> $operation
     *
     * @return list<string>|'list'|null
     */
    private static function bodyFields(array $operation): array|string|null
    {
        $content = self::dig($operation, 'requestBody', 'content');

        if (!is_array($content)) {
            return null;
        }

        $schema = self::dig($content, 'application/json', 'schema') ?? self::dig($content, 'multipart/form-data', 'schema');
        self::assertNotNull($schema, 'Type de corps inattendu.');

        $schema = self::resolve($schema);

        if ('array' === ($schema['type'] ?? null)) {
            return 'list';
        }

        $properties = $schema['properties'] ?? [];
        self::assertIsArray($properties);
        $fields = array_map(strval(...), array_keys($properties));

        if (is_array($schema['additionalProperties'] ?? null) || true === ($schema['additionalProperties'] ?? false)) {
            $fields[] = 'additional_key';
        }

        sort($fields);

        return $fields;
    }

    /**
     * Le contrat de retour : un DTO là où la spec nomme un schéma objet, une
     * `Page` pour une enveloppe `{data, pagination}`, `void` pour un 204, une
     * chaîne pour une image ou une police, un tableau décodé là où la réponse
     * est décrite de façon anonyme.
     *
     * @param array<array-key, mixed> $operation
     */
    private static function expectedReturnType(array $operation): string
    {
        $code = self::successCode($operation);

        if ('204' === $code) {
            return 'void';
        }

        $content = self::dig($operation, 'responses', $code, 'content');

        if (!is_array($content) || [] === $content) {
            return 'mixed';
        }

        $schema = $content['application/json'] ?? null;

        if (!is_array($schema)) {
            return 'string';
        }

        $schema = $schema['schema'] ?? [];
        self::assertIsArray($schema);
        $resolved = self::resolve($schema);

        if (self::isPage($resolved)) {
            return Page::class;
        }

        $name = self::referenceName($schema);

        if (null !== $name && self::describesObject($resolved)) {
            return self::dtoClass($name);
        }

        return match (true) {
            self::describesObject($resolved), isset($resolved['anyOf']), isset($resolved['oneOf']), 'array' === ($resolved['type'] ?? null) => 'array',
            'integer' === ($resolved['type'] ?? null) => 'int',
            default => 'mixed',
        };
    }

    /**
     * @param array<array-key, mixed> $schema
     */
    private static function isPage(array $schema): bool
    {
        $properties = $schema['properties'] ?? null;

        return is_array($properties) && isset($properties['data'], $properties['pagination']);
    }

    /**
     * Nom du DTO d'un schéma : celui que fixe `schemaNames`, sinon le nom du
     * schéma sans son suffixe `Dto` (quelle que soit sa casse).
     */
    private static function dtoClass(string $schemaName): string
    {
        $schemaNames = self::config()['schemaNames'] ?? [];
        self::assertIsArray($schemaNames);
        $name = $schemaNames[$schemaName] ?? ucfirst((string) preg_replace('/dto$/i', '', $schemaName));
        self::assertIsString($name);

        return 'Noneo\\Sdk\\PocketID\\Dto\\'.$name.'Dto';
    }

    /**
     * @param array<array-key, mixed> $operation
     */
    private static function sampleResponse(array $operation): MockResponse
    {
        return MockResponse::make(self::encode(self::sampleBody($operation)), (int) self::successCode($operation));
    }

    /**
     * @return array<array-key, mixed>|string
     */
    private static function encode(mixed $body): array|string
    {
        return match (true) {
            null === $body => '',
            is_array($body) => $body,
            default => json_encode($body, \JSON_THROW_ON_ERROR),
        };
    }

    /**
     * Corps de réponse fabriqué d'après le schéma de succès documenté : chaque
     * champ décrit y est présent et non nul, sauf si la spec le dit toujours
     * `null`.
     *
     * @param array<array-key, mixed> $operation
     */
    private static function sampleBody(array $operation): mixed
    {
        $schema = self::dig($operation, 'responses', self::successCode($operation), 'content', 'application/json', 'schema');

        return null === $schema ? null : self::sample($schema, 0);
    }

    private static function sample(mixed $schema, int $depth): mixed
    {
        $schema = self::resolve($schema);

        if ($depth > self::MAX_SAMPLE_DEPTH) {
            return null;
        }

        foreach (['anyOf', 'oneOf'] as $keyword) {
            if (is_array($schema[$keyword] ?? null)) {
                foreach ($schema[$keyword] as $alternative) {
                    if ('null' !== (self::resolve($alternative)['type'] ?? null)) {
                        return self::sample($alternative, $depth);
                    }
                }

                return self::SAMPLE_STRING;
            }
        }

        $types = array_values(array_filter((array) ($schema['type'] ?? []), is_string(...)));
        $type = array_values(array_diff($types, ['null']))[0] ?? null;

        if (null === $type && [] !== $types) {
            return null;
        }

        if ('object' === $type || is_array($schema['properties'] ?? null)) {
            $object = [];

            foreach ((array) ($schema['properties'] ?? []) as $name => $property) {
                $object[$name] = self::sample($property, $depth + 1);
            }

            return $object;
        }

        return match ($type) {
            'array' => [self::sample($schema['items'] ?? [], $depth + 1)],
            'integer' => 7,
            'number' => 1.5,
            'boolean' => true,
            default => self::SAMPLE_STRING,
        };
    }

    /**
     * @param array<array-key, mixed> $operation
     */
    private static function successCode(array $operation): string
    {
        $responses = $operation['responses'] ?? [];
        self::assertIsArray($responses);
        $codes = array_values(array_filter(array_map(strval(...), array_keys($responses)), static fn (string $code): bool => str_starts_with($code, '2')));
        sort($codes);
        self::assertNotSame([], $codes);

        return $codes[0];
    }

    /**
     * @param array<array-key, mixed> $schema
     */
    private static function describesObject(array $schema): bool
    {
        return in_array('object', (array) ($schema['type'] ?? []), true) || (is_array($schema['properties'] ?? null) && [] !== $schema['properties']);
    }

    /**
     * @param array<array-key, mixed> $schema
     */
    private static function referenceName(array $schema): ?string
    {
        $reference = $schema['$ref'] ?? null;

        return is_string($reference) ? substr($reference, (int) strrpos($reference, '/') + 1) : null;
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function resolve(mixed $schema): array
    {
        if (!is_array($schema)) {
            return [];
        }

        $name = self::referenceName($schema);

        if (null === $name) {
            return $schema;
        }

        return self::resolve(self::dig(self::spec(), 'components', 'schemas', $name));
    }

    private static function dig(mixed $value, string ...$keys): mixed
    {
        foreach ($keys as $key) {
            if (!is_array($value)) {
                return null;
            }

            $value = $value[$key] ?? null;
        }

        return $value;
    }

    /**
     * @return array<string, string>
     */
    private static function names(): array
    {
        /** @var array<string, string>|null $names */
        static $names = null;

        if (null === $names) {
            $names = [];

            foreach (self::json(__DIR__.'/../../generator/operations.json') as $key => $name) {
                self::assertIsString($key);
                self::assertIsString($name);
                $names[$key] = $name;
            }
        }

        return $names;
    }

    /**
     * @return list<string>
     */
    private static function excluded(): array
    {
        $excluded = self::config()['excludeOperations'] ?? [];
        self::assertIsArray($excluded);
        $keys = [];

        foreach ($excluded as $key) {
            self::assertIsString($key);
            $keys[] = $key;
        }

        return $keys;
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function config(): array
    {
        /** @var array<array-key, mixed>|null $config */
        static $config = null;

        return $config ??= self::json(__DIR__.'/../../generator/config.json');
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function spec(): array
    {
        /** @var array<array-key, mixed>|null $spec */
        static $spec = null;

        return $spec ??= self::json(__DIR__.'/../../pocket-id-api.json');
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function json(string $file): array
    {
        $decoded = json_decode((string) file_get_contents($file), true, flags: \JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);

        return $decoded;
    }
}
