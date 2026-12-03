<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kyc extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nominee_name',
        'relation',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'bank_name',
        'branch_name',
        'aadhaar_number',
        'pan_number',

    ];

    public const COMPLETE_FIELDS = [
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'bank_name',
        'aadhaar_number',
        'pan_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isComplete(): bool
    {
        foreach (self::COMPLETE_FIELDS as $field) {
            if (!filled($this->{$field})) {
                return false;
            }
        }

        return true;
    }

    public function scopeComplete($query)
    {
        foreach (self::COMPLETE_FIELDS as $field) {
            $query->whereNotNull($field)->where($field, '!=', '');
        }

        return $query;
    }

    public static function rules(): array
    {
        return [
            'nominee_name' => 'nullable|string|max:100',
            'relation' => 'nullable|string|max:50',
            'account_holder_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|digits_between:9,18',
            'ifsc_code' => ['nullable', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'bank_name' => 'nullable|string|max:100',
            'branch_name' => 'nullable|string|max:100',
            'aadhaar_number' => 'nullable|digits:12',
            'pan_number' => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
        ];
    }

    public static function messages(): array
    {
        return [
            'aadhaar_number.digits' => 'Aadhaar must be 12 digits.',
            'pan_number.regex' => 'PAN must look like ABCDE1234F.',
            'ifsc_code.regex' => 'IFSC must look like SBIN0001234.',
            'account_number.digits_between' => 'Account number must be 9 to 18 digits.',
        ];
    }

    public static function normalize(array $input): array
    {
        $aadhaar = preg_replace('/\D/', '', (string) ($input['aadhaar_number'] ?? ''));
        $account = preg_replace('/\D/', '', (string) ($input['account_number'] ?? ''));
        $pan = strtoupper(preg_replace('/\s+/', '', (string) ($input['pan_number'] ?? '')));
        $ifsc = strtoupper(preg_replace('/\s+/', '', (string) ($input['ifsc_code'] ?? '')));

        return [
            'nominee_name' => self::blankToNull($input['nominee_name'] ?? null),
            'relation' => self::blankToNull($input['relation'] ?? null),
            'account_holder_name' => self::blankToNull($input['account_holder_name'] ?? null),
            'account_number' => $account !== '' ? $account : null,
            'ifsc_code' => $ifsc !== '' ? $ifsc : null,
            'bank_name' => self::blankToNull($input['bank_name'] ?? null),
            'branch_name' => self::blankToNull($input['branch_name'] ?? null),
            'aadhaar_number' => $aadhaar !== '' ? $aadhaar : null,
            'pan_number' => $pan !== '' ? $pan : null,
        ];
    }

    private static function blankToNull($value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
