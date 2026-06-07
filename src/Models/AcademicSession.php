<?php

namespace Mahavirtech\Mudra\Models;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Mahavirtech\Mudra\Models\Concerns\HasMudraFactory;

class AcademicSession extends Model
{
    use HasMudraFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'status',
        'user_id',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'user_id' => 'integer',
    ];

    protected static function booted(): void
    {
        static::updating(function (AcademicSession $session): void {
            if ($session->getOriginal('status') !== 'active') {
                return;
            }

            $messages = [];

            foreach (['start_date', 'end_date'] as $attribute) {
                if (! $session->isDirty($attribute)) {
                    continue;
                }

                $original = $session->getOriginal($attribute);
                $current = $session->getAttribute($attribute);

                if (! static::dateValuesMatch($original, $current)) {
                    $messages[$attribute] = __('Dates cannot be changed while this academic session is active.');
                }
            }

            if ($messages !== []) {
                throw ValidationException::withMessages($messages);
            }
        });
    }

    protected static function dateValuesMatch(mixed $a, mixed $b): bool
    {
        $normalize = static function (mixed $value): ?string {
            if ($value === null) {
                return null;
            }

            if ($value instanceof CarbonInterface) {
                return $value->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        };

        return $normalize($a) === $normalize($b);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', User::class));
    }
}
