<?php

namespace App\Helpers;

class FontAwesomeIcons
{
    private static ?array $catalog = null;

    /** @return array<string, array{name:string,style:string,label:string,search:string}> */
    public static function all(): array
    {
        if (self::$catalog === null) {
            $data = json_decode(file_get_contents(resource_path('fontawesome-icons.json')), true, 512, JSON_THROW_ON_ERROR);
            self::$catalog = [];
            foreach ($data['icons'] as $icon) {
                self::$catalog[$icon['style'].':'.$icon['name']] = $icon;
            }
        }

        return self::$catalog;
    }

    public static function contains(string $name, string $style): bool
    {
        return isset(self::all()[$style.':'.$name]);
    }

    public static function styleFor(string $name, ?string $preferred = null, string $fallback = 'solid'): string
    {
        foreach (array_unique([$preferred, $fallback, 'solid', 'regular', 'brands']) as $style) {
            if ($style && self::contains($name, $style)) {
                return $style;
            }
        }

        return in_array($fallback, ['solid', 'regular', 'brands'], true) ? $fallback : 'solid';
    }
}
