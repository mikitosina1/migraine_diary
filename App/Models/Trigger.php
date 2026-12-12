<?php

namespace Modules\MigraineDiary\App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Trigger Model
 *
 * Represents predefined migraine triggers with multilingual support.
 * Provides standardized trigger options that can be translated into different languages.
 *
 *
 * @method static Builder|Trigger create(array $attributes = [])
 * @method static Builder|Trigger find($id, $columns = ['*'])
 * @method static Builder|Trigger findOrFail($id, $columns = ['*'])
 * @method static Builder|Trigger where($column, $operator = null, $value = null, $boolean = 'and')
 * @method static Builder|Trigger whereIn($column, $values, $boolean = 'and', $not = false)
 * @method static Builder|Trigger orderBy($column, $direction = 'asc')
 * @method static Collection|Trigger[] get($columns = ['*'])
 * @method static Collection|Trigger[] all($columns = ['*'])
 */
class Trigger extends Model
{
    protected $table = 'migraine_triggers';

    protected $fillable = [
        'code',
        'locale',
        'name',
    ];

    /**
     * Get a list of triggers with translations for the specified locale
     */
    public static function getListWithTranslations(string $locale = 'en'): Collection
    {
        $locale = session('locale') ?? app()->getLocale() ?? $locale;

        return self::with([
            'translations' => function ($query) use ($locale) {
                $query->where('locale', $locale);
            }
        ])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->translations->first()->name ?? $item->code,
            ];
        });
    }

    /**
     * Get all translations for this trigger
     */
    public function translations(): HasMany
    {
        return $this->hasMany(TriggerTranslation::class, 'trigger_id');
    }

    /**
     * Get the translated name for the current locale
     */
    public function getNameAttribute(): string
    {
        return $this->translations
            ->where('locale', app()->getLocale())
            ->first()?->name ?? $this->code;
    }
}
