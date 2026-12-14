<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\View\FileViewFinder;

/**
 * Manages available UI themes and dynamic Blade view path resolution.
 */
final class ThemeManager
{
    public const DEFAULT_THEME = 'classic';
    public const SESSION_KEY = 'ui_theme';

    /**
     * @return array<string, array{name: string, short: string, badge: string, description: string, path: ?string}>
     */
    public static function all(): array
    {
        return [
            'classic' => [
                'name' => 'Tema A — Classic Retail',
                'short' => 'Classic',
                'badge' => 'Retail',
                'description' => 'Tema bawaan dengan kasir mode gelap dan panel admin klasik.',
                'path' => null,
            ],
            'fnb-tave' => [
                'name' => 'Tema B — F&B Tave',
                'short' => 'F&B Tave',
                'badge' => 'F&B',
                'description' => 'Desain F&B modern serba putih dengan aksen biru langit dan order detail.',
                'path' => resource_path('views/themes/fnb-tave'),
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function isValid(?string $theme): bool
    {
        return $theme !== null && array_key_exists($theme, self::all());
    }

    public static function resolve(Request $request): string
    {
        $requested = $request->query('theme');
        if (is_string($requested) && self::isValid($requested)) {
            if ($request->hasSession()) {
                $request->session()->put(self::SESSION_KEY, $requested);
            }

            return $requested;
        }

        if ($request->hasSession()) {
            $sessionTheme = $request->session()->get(self::SESSION_KEY);
            if (is_string($sessionTheme) && self::isValid($sessionTheme)) {
                return $sessionTheme;
            }
        }

        return \App\Services\AppSettingService::getDefaultTheme();
    }

    /**
     * Apply the active theme path cleanly without stacking stale theme locations.
     */
    public static function apply(string $theme): void
    {
        $activeTheme = self::isValid($theme) ? $theme : self::DEFAULT_THEME;
        $themesRoot = rtrim(str_replace('\\', '/', resource_path('views/themes')), '/');

        $finder = View::getFinder();
        if ($finder instanceof FileViewFinder) {
            $basePaths = array_values(array_filter(
                $finder->getPaths(),
                static function (string $path) use ($themesRoot): bool {
                    $normalized = rtrim(str_replace('\\', '/', $path), '/');

                    return ! str_starts_with($normalized, $themesRoot);
                }
            ));

            $themePath = self::all()[$activeTheme]['path'] ?? null;
            if ($themePath !== null && is_dir($themePath)) {
                array_unshift($basePaths, $themePath);
            }

            $finder->setPaths($basePaths);
            $finder->flush();
        }

        View::share('activeTheme', $activeTheme);
        View::share('availableThemes', self::all());
    }
}
