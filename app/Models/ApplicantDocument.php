<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'applicant_id',
    'document_type',
    'file_path',
    'original_name',
    'mime_type',
    'file_size',
])]
class ApplicantDocument extends Model
{
    /**
     * Daftar MIME type aman yang boleh ditampilkan secara inline di browser.
     *
     * @var list<string>
     */
    public const INLINE_MIME_TYPES = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Periksa apakah MIME type aman untuk preview inline.
     */
    public static function isInlinePreviewSafe(string $mimeType): bool
    {
        return in_array(strtolower($mimeType), self::INLINE_MIME_TYPES, true);
    }

    /**
     * Definisi seluruh jenis dokumen kelengkapan calon karyawan.
     *
     * @var array<string, array{label: string, required: bool, mimes: list<string>, accept: string, max_kb: int, note: string}>
     */
    public const DEFINITIONS = [
        'ktp' => [
            'label' => 'KTP',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan/foto e-KTP asli yang terbaca dengan jelas.',
        ],
        'sim' => [
            'label' => 'SIM',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan/foto SIM yang masih berlaku.',
        ],
        'npwp' => [
            'label' => 'NPWP',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan/foto kartu NPWP atau bukti NPWP digital (Coretax/DJP).',
        ],
        'bpjs_kesehatan' => [
            'label' => 'BPJS Kesehatan',
            'required' => false,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Opsional (tidak wajib). Unggah kartu/bukti kepesertaan BPJS Kesehatan jika ada.',
        ],
        'bpjs_ketenagakerjaan' => [
            'label' => 'BPJS Ketenagakerjaan (BPJS TK)',
            'required' => false,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Opsional (tidak wajib). Unggah kartu/bukti kepesertaan BPJS Ketenagakerjaan jika ada.',
        ],
        'buku_nikah' => [
            'label' => 'Buku Nikah',
            'required' => false,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Opsional (tidak wajib). Unggah khusus bagi pelamar yang sudah menikah.',
        ],
        'buku_tabungan_bca' => [
            'label' => 'Buku Tabungan BCA',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Jika tidak memiliki buku tabungan fisik, unggah screenshot aplikasi mobile banking BCA (BCA Mobile / myBCA) yang menunjukkan nomor rekening dan nama pemilik.',
        ],
        'ijazah' => [
            'label' => 'Ijazah',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan ijazah pendidikan terakhir.',
        ],
        'transkrip_nilai' => [
            'label' => 'Transkrip Nilai',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan transkrip nilai pendidikan terakhir.',
        ],
        'paklaring' => [
            'label' => 'Paklaring (Surat Pengalaman Kerja)',
            'required' => false,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Opsional (tidak wajib). Unggah surat keterangan kerja dari perusahaan sebelumnya jika ada.',
        ],
        'kk' => [
            'label' => 'Kartu Keluarga (KK)',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan Kartu Keluarga terbaru yang terbaca jelas.',
        ],
        'akta_kelahiran' => [
            'label' => 'Akta Kelahiran',
            'required' => true,
            'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
            'accept' => '.pdf,.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Unggah hasil scan Akta Kelahiran pelamar.',
        ],
        'pas_foto' => [
            'label' => 'Pas Foto',
            'required' => true,
            'mimes' => ['jpg', 'jpeg', 'png'],
            'accept' => '.jpg,.jpeg,.png',
            'max_kb' => 5120,
            'note' => 'Wajib menggunakan pakaian batik dengan latar belakang polos.',
        ],
    ];

    /**
     * @return array<string, array{label: string, required: bool, mimes: list<string>, accept: string, max_kb: int, note: string}>
     */
    public static function definitions(): array
    {
        return self::DEFINITIONS;
    }

    /**
     * @return list<string>
     */
    public static function requiredTypes(): array
    {
        return array_keys(array_filter(
            self::DEFINITIONS,
            fn (array $definition): bool => $definition['required'],
        ));
    }

    /**
     * @return list<string>
     */
    public static function optionalTypes(): array
    {
        return array_keys(array_filter(
            self::DEFINITIONS,
            fn (array $definition): bool => ! $definition['required'],
        ));
    }

    /**
     * @return ?array{label: string, required: bool, mimes: list<string>, accept: string, max_kb: int, note: string}
     */
    public static function definition(string $type): ?array
    {
        return self::DEFINITIONS[$type] ?? null;
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1, ',', '.').' KB';
        }

        return $bytes.' B';
    }

    public function isImage(): bool
    {
        return str_starts_with(strtolower((string) $this->mime_type), 'image/');
    }
}
