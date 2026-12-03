<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class ManualTranslations
{
    /** Bahasa yang wajib diisi deskripsinya. Bahasa lain opsional. */
    public const REQUIRED = ['id', 'en'];

    /** Aturan validasi: satu nama, dan deskripsi per bahasa (Indonesia dan English wajib). */
    public static function rules(): array
    {
        $rules = [
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'array'],
        ];

        foreach (array_keys(config('sekalago.locales')) as $code) {
            $rules["description.$code"] = in_array($code, self::REQUIRED, true)
                ? ['required', 'string', 'max:2000']
                : ['nullable', 'string', 'max:2000'];
        }

        return $rules;
    }

    /**
     * Simpan satu nama untuk semua bahasa dan deskripsi per bahasa.
     * Bahasa tambahan yang kosong tidak dibuat (dan terjemahan lama yang tidak diisi lagi dihapus).
     *
     * @param  array<string, ?string>  $descriptions  kode bahasa => deskripsi
     */
    public function sync(Model $model, string $name, array $descriptions): void
    {
        $keep = [];

        foreach (array_keys(config('sekalago.locales')) as $code) {
            $description = trim((string) ($descriptions[$code] ?? ''));

            if ($description === '' && ! in_array($code, self::REQUIRED, true)) {
                continue;
            }

            $model->translations()->updateOrCreate(['locale' => $code], [
                'name'               => $name,
                'description'        => $description !== '' ? $description : null,
                'is_auto_translated' => false,
            ]);

            $keep[] = $code;
        }

        // Tampilan memakai bahasa cadangan untuk bahasa yang tidak ada
        $model->translations()->whereNotIn('locale', $keep)->delete();
    }
}