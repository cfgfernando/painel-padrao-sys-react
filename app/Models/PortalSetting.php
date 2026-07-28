<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortalSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'type', 'portal_section_id', 'label'];

    public function section()
    {
        return $this->belongsTo(PortalSection::class, 'portal_section_id');
    }

    /**
     * Retorna o valor de uma configuração.
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Alias para compatibilidade.
     */
    public static function get($key, $default = null)
    {
        return self::getValue($key, $default);
    }
}
