<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\DeleteBackgroundImage;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\DeleteDefaultProfilePicture;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\DeleteLogo;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\DeleteTitleFont;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\GetBackgroundImage;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\GetDefaultProfilePicture;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\GetEmailLogo;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\GetFavicon;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\GetLogo;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\GetTitleFont;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\UpdateBackgroundImage;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\UpdateDefaultProfilePicture;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\UpdateEmailLogo;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\UpdateFavicon;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\UpdateLogo;
use Noneo\Sdk\PocketID\Requests\ApplicationAssets\UpdateTitleFont;

/**
 * Section « ApplicationAssets » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class ApplicationAssets
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * Update background image.
     *
     * `PUT /api/admin/application-assets/background`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $file chemin du fichier à envoyer
     * @param string|null $url  HTTP or HTTPS URL that Pocket ID downloads the file from instead of an uploaded file, which it takes precedence over
     */
    public function updateBackgroundImage(?string $file = null, ?string $url = null): void
    {
        $this->connector->send(new UpdateBackgroundImage(file: $file, url: $url));
    }

    /**
     * Delete background image.
     *
     * `DELETE /api/admin/application-assets/background`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function deleteBackgroundImage(): void
    {
        $this->connector->send(new DeleteBackgroundImage());
    }

    /**
     * Get default profile picture image.
     *
     * `GET /api/admin/application-assets/default-profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param bool|null $default Return the bundled default if no custom one is set
     */
    public function getDefaultProfilePicture(?bool $default = null): string
    {
        $response = $this->connector->send(new GetDefaultProfilePicture(default: $default));

        return ResponseDecoder::text($response);
    }

    /**
     * Update default profile picture image.
     *
     * `PUT /api/admin/application-assets/default-profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $file chemin du fichier à envoyer
     * @param string|null $url  HTTP or HTTPS URL that Pocket ID downloads the file from instead of an uploaded file, which it takes precedence over
     */
    public function updateDefaultProfilePicture(?string $file = null, ?string $url = null): void
    {
        $this->connector->send(new UpdateDefaultProfilePicture(file: $file, url: $url));
    }

    /**
     * Delete default profile picture image.
     *
     * `DELETE /api/admin/application-assets/default-profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function deleteDefaultProfilePicture(): void
    {
        $this->connector->send(new DeleteDefaultProfilePicture());
    }

    /**
     * Update email logo.
     *
     * `PUT /api/admin/application-assets/email`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $file chemin du fichier à envoyer
     * @param string|null $url  HTTP or HTTPS URL that Pocket ID downloads the file from instead of an uploaded file, which it takes precedence over
     */
    public function updateEmailLogo(?string $file = null, ?string $url = null): void
    {
        $this->connector->send(new UpdateEmailLogo(file: $file, url: $url));
    }

    /**
     * Update favicon.
     *
     * `PUT /api/admin/application-assets/favicon`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $file chemin du fichier à envoyer
     * @param string|null $url  HTTP or HTTPS URL that Pocket ID downloads the file from instead of an uploaded file, which it takes precedence over
     */
    public function updateFavicon(?string $file = null, ?string $url = null): void
    {
        $this->connector->send(new UpdateFavicon(file: $file, url: $url));
    }

    /**
     * Update title font.
     *
     * `PUT /api/admin/application-assets/font`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $file chemin du fichier à envoyer
     */
    public function updateTitleFont(string $file): void
    {
        $this->connector->send(new UpdateTitleFont(file: $file));
    }

    /**
     * Delete title font.
     *
     * `DELETE /api/admin/application-assets/font`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function deleteTitleFont(): void
    {
        $this->connector->send(new DeleteTitleFont());
    }

    /**
     * Update logo.
     *
     * `PUT /api/admin/application-assets/logo`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $file  chemin du fichier à envoyer
     * @param string|null $url   HTTP or HTTPS URL that Pocket ID downloads the file from instead of an uploaded file, which it takes precedence over
     * @param bool|null   $light Light mode logo (true) or dark mode logo (false)
     */
    public function updateLogo(
        ?string $file = null,
        ?string $url = null,
        ?bool $light = null,
    ): void {
        $this->connector->send(new UpdateLogo(
            file: $file,
            url: $url,
            light: $light,
        ));
    }

    /**
     * Delete logo image.
     *
     * `DELETE /api/admin/application-assets/logo`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param bool|null $light Light mode logo (true) or dark mode logo (false)
     */
    public function deleteLogo(?bool $light = null): void
    {
        $this->connector->send(new DeleteLogo(light: $light));
    }

    /**
     * Get background image.
     *
     * `GET /api/application-assets/background`
     *
     * Authentification : aucune.
     *
     * @param bool|null $default Return the bundled default if no custom one is set
     */
    public function getBackgroundImage(?bool $default = null): string
    {
        $response = $this->connector->send(new GetBackgroundImage(default: $default));

        return ResponseDecoder::text($response);
    }

    /**
     * Get email logo image.
     *
     * `GET /api/application-assets/email`
     *
     * Authentification : aucune.
     *
     * @param bool|null $default Return the bundled default if no custom one is set
     */
    public function getEmailLogo(?bool $default = null): string
    {
        $response = $this->connector->send(new GetEmailLogo(default: $default));

        return ResponseDecoder::text($response);
    }

    /**
     * Get favicon.
     *
     * `GET /api/application-assets/favicon`
     *
     * Authentification : aucune.
     *
     * @param bool|null $default Return the bundled default if no custom one is set
     */
    public function getFavicon(?bool $default = null): string
    {
        $response = $this->connector->send(new GetFavicon(default: $default));

        return ResponseDecoder::text($response);
    }

    /**
     * Get title font.
     *
     * `GET /api/application-assets/font`
     *
     * Authentification : aucune.
     *
     * @param bool|null $default Return the bundled default if no custom one is set
     */
    public function getTitleFont(?bool $default = null): string
    {
        $response = $this->connector->send(new GetTitleFont(default: $default));

        return ResponseDecoder::text($response);
    }

    /**
     * Get logo image.
     *
     * `GET /api/application-assets/logo`
     *
     * Authentification : aucune.
     *
     * @param bool|null $light   Light mode logo (true) or dark mode logo (false)
     * @param bool|null $default Return the bundled default if no custom one is set
     */
    public function getLogo(?bool $light = null, ?bool $default = null): string
    {
        $response = $this->connector->send(new GetLogo(light: $light, default: $default));

        return ResponseDecoder::text($response);
    }
}
