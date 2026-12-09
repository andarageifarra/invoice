<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ApplicationDate
{
    private const TIMEZONE = 'Asia/Jakarta';

    private const SETTING_KEY = 'application_date';

    public static function today(): Carbon
    {
        $date = DB::table('application_settings')
            ->where('setting_key', self::SETTING_KEY)
            ->value('setting_value');

        return $date !== null
            ? Carbon::parse($date, self::TIMEZONE)->startOfDay()
            : Carbon::today(self::TIMEZONE);
    }

    public static function set(string $date): void
    {
        DB::table('application_settings')->updateOrInsert(
            ['setting_key' => self::SETTING_KEY],
            ['setting_value' => $date],
        );
    }

    public static function clear(): void
    {
        DB::table('application_settings')
            ->where('setting_key', self::SETTING_KEY)
            ->delete();
    }

    public static function isOverridden(): bool
    {
        return DB::table('application_settings')
            ->where('setting_key', self::SETTING_KEY)
            ->exists();
    }
}
