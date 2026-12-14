<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Le SDK se construit depuis la spec committée : elle doit être là, complète,
 * et rester une OpenAPI 3.1 qui déclare l'authentification par clé d'API.
 */
final class SpecTest extends TestCase
{
    private const string SPEC = __DIR__.'/../pocket-id-api.json';

    public function testLaSpecEstUneOpenApi31(): void
    {
        $spec = self::spec();

        self::assertIsString($spec['openapi'] ?? null);
        self::assertStringStartsWith('3.1.', $spec['openapi']);
    }

    public function testLaSpecCouvreLesSectionsAttendues(): void
    {
        $paths = self::spec()['paths'] ?? null;
        self::assertIsArray($paths);

        foreach (['users', 'users/{id}', 'user-groups', 'clients', 'audit-logs', 'custom-claims/user/{userId}'] as $section) {
            self::assertArrayHasKey('/api/admin/'.$section, $paths, $section);
        }

        self::assertArrayHasKey('/api/api-keys', $paths);
        self::assertArrayHasKey('/api/users/me', $paths);
    }

    public function testLaCleDApiPartDansLEnTeteXApiKey(): void
    {
        $components = self::spec()['components'] ?? null;
        self::assertIsArray($components);
        $schemes = $components['securitySchemes'] ?? null;
        self::assertIsArray($schemes);
        $scheme = $schemes['apiKey'] ?? null;
        self::assertIsArray($scheme);

        self::assertSame('header', $scheme['in'] ?? null);
        self::assertSame('X-API-Key', $scheme['name'] ?? null);
        self::assertSame('apiKey', $scheme['type'] ?? null);
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function spec(): array
    {
        $spec = json_decode((string) file_get_contents(self::SPEC), true, flags: \JSON_THROW_ON_ERROR);
        self::assertIsArray($spec);

        return $spec;
    }
}
