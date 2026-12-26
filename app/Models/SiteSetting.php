<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Fetch shared business & contact settings in a single query with safe defaults.
     */
    public static function getCompanyContact(): array
    {
        $keys = [
            'company_phone',
            'company_whatsapp',
            'company_email',
            'company_address',
            'company_facebook',
            'company_facebook_label',
            'company_map_query',
            'notification_email',
        ];

        $stored = static::whereIn('key', $keys)->pluck('value', 'key');

        return [
            'phone' => ($stored['company_phone'] ?? '') !== '' ? $stored['company_phone'] : '+94 70 385 0140',
            'whatsapp' => ($stored['company_whatsapp'] ?? '') !== '' ? preg_replace('/[^0-9]/', '', (string) $stored['company_whatsapp']) : '94703850140',
            'email' => ($stored['company_email'] ?? '') !== '' ? $stored['company_email'] : 'buddikatharindujp@gmail.com',
            'address' => ($stored['company_address'] ?? '') !== '' ? $stored['company_address'] : '67, 23rd lane, Dikhenapura Horana, Sri Lanka.',
            'facebook_url' => ($stored['company_facebook'] ?? '') !== '' ? $stored['company_facebook'] : 'https://www.facebook.com/share/1PATJveuuY/',
            'facebook_label' => ($stored['company_facebook_label'] ?? '') !== '' ? $stored['company_facebook_label'] : 'BT Industrial Automation Sri Lanka',
            'map_query' => ($stored['company_map_query'] ?? '') !== '' ? $stored['company_map_query'] : '6.7237315,80.0826187',
            'notification_email' => trim((string) ($stored['notification_email'] ?? '')),
        ];
    }
}
