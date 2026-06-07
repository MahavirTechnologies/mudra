<?php

namespace Mahavirtech\Mudra\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SchoolSettingsService
{
    protected const FILE_PATH = 'app/settings/school-settings.json';

    protected const DEFAULTS = [
        'school_name' => null,
        'tagline' => null,
        'logo' => null,
        'panel_color' => '#2563eb',
        'phone' => null,
        'email' => null,
        'website' => null,
        'address' => null,
        'city' => null,
        'state' => null,
        'postal_code' => null,
        'principal_name' => null,
        'school_code' => null,
        'footer_note' => null,
    ];

    public function all(): array
    {
        $settings = [];

        if (File::exists($this->path())) {
            $decoded = json_decode(File::get($this->path()), true);

            if (is_array($decoded)) {
                $settings = $decoded;
            }
        }

        return array_replace($this->defaults(), $this->sanitize($settings));
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function save(array $settings): array
    {
        $currentSettings = $this->all();
        $newSettings = array_replace($currentSettings, $this->sanitize($settings));

        $this->deleteReplacedLogo(
            oldLogoPath: $currentSettings['logo'] ?? null,
            newLogoPath: $newSettings['logo'] ?? null,
        );

        File::ensureDirectoryExists(dirname($this->path()));
        File::put(
            $this->path(),
            json_encode($newSettings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL,
        );

        return $newSettings;
    }

    public function getSchoolName(): string
    {
        return $this->get('school_name') ?: 'School';
    }

    public function getPanelColor(): string
    {
        return $this->sanitizeColor($this->get('panel_color'));
    }

    public function getLogoUrl(): ?string
    {
        $logoPath = $this->get('logo');

        if (blank($logoPath)) {
            return null;
        }

        return asset('storage/' . ltrim($logoPath, '/'));
    }

    protected function defaults(): array
    {
        return self::DEFAULTS;
    }

    protected function path(): string
    {
        return storage_path(config('mudra.settings_path', self::FILE_PATH));
    }

    protected function sanitize(array $settings): array
    {
        $sanitized = [];

        foreach ($this->defaults() as $key => $default) {
            $value = $settings[$key] ?? $default;

            if (($key === 'logo') && is_array($value)) {
                $value = blank($value) ? null : reset($value);
            }

            if (is_string($value)) {
                $value = trim($value);
                $value = ($value === '') ? null : $value;
            }

            $sanitized[$key] = $value;
        }

        $sanitized['school_name'] ??= 'School';
        $sanitized['panel_color'] = $this->sanitizeColor($sanitized['panel_color'] ?? null);

        return $sanitized;
    }

    protected function sanitizeColor(?string $color): string
    {
        if (blank($color)) {
            return config('mudra.default_panel_color', self::DEFAULTS['panel_color']);
        }

        $color = trim($color);

        if (! preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color)) {
            return config('mudra.default_panel_color', self::DEFAULTS['panel_color']);
        }

        return $color;
    }

    protected function deleteReplacedLogo(?string $oldLogoPath, ?string $newLogoPath): void
    {
        if (blank($oldLogoPath) || ($oldLogoPath === $newLogoPath)) {
            return;
        }

        Storage::disk('public')->delete($oldLogoPath);
    }
}
