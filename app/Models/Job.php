<?php

namespace App\Models;

use Database\Factories\JobFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('office_id', 'admin_id', 'title', 'category', 'occupation', 'type', 'location', 'description', 'qualification', 'opening_date', 'closing_date', 'status')]
class Job extends Model
{
    /** @use HasFactory<JobFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Daftar kategori lowongan beserta label tampilannya.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'profesional' => 'Profesional',
        'fresh_graduate' => 'Fresh Graduate',
        'management_trainee' => 'Management Trainee',
        'internship' => 'Internship / PKL',
        'magang' => 'Magang',
    ];

    /**
     * Daftar wilayah untuk filter lowongan pada halaman Beranda dan Lowongan.
     *
     * @var list<string>
     */
    public const REGIONS = [
        'Sumatera Utara',
        'Nangroe Aceh Darusalam',
        'Sumatera Barat',
        'Kepulauan Riau',
        'Sumatera Selatan',
        'Bangka Belitung',
        'Jakarta & Banten',
        'Jawa Barat',
        'Jawa Tengah',
        'Jawa Timur',
        'Bali & Nusra',
        'Kalimantan',
        'Sulawesi',
        'Maluku',
        'Papua',
    ];

    /**
     * Pemetaan kata kunci kota/lokasi pada kolom jobs.location ke masing-masing wilayah.
     *
     * @var array<string, list<string>>
     */
    public const REGION_KEYWORDS = [
        'Sumatera Utara' => [
            'sumatera utara', 'sumut', 'medan', 'binjai', 'kisaran', 'padang sidempuan',
            'rantau prapat', 'tanjung mulia', 'deli serdang', 'pematangsiantar',
            'pematang siantar', 'tebing tinggi', 'sibolga', 'tanjung balai',
            'lubuk pakam', 'kabanjahe', 'berastagi', 'nias',
        ],
        'Nangroe Aceh Darusalam' => [
            'nangroe aceh darusalam', 'nanggroe aceh darussalam', 'aceh', 'banda aceh',
            'lhokseumawe', 'langsa', 'meulaboh', 'sabang', 'subulussalam', 'sigli',
            'bireuen', 'takengon',
        ],
        'Sumatera Barat' => [
            'sumatera barat', 'sumbar', 'padang', 'bukit tinggi', 'bukittinggi',
            'payakumbuh', 'pariaman', 'solok', 'sawahlunto', 'padang panjang',
        ],
        'Kepulauan Riau' => [
            'kepulauan riau', 'kep. riau', 'kepri', 'batam', 'tanjung pinang',
            'tanjungpinang', 'bintan', 'karimun', 'natuna', 'pekanbaru', 'riau', 'dumai',
        ],
        'Sumatera Selatan' => [
            'sumatera selatan', 'sumsel', 'sumbagsel', 'palembang', 'lahat',
            'lubuklinggau', 'lubuk linggau', 'prabumulih', 'pagar alam', 'baturaja',
            'muara enim', 'jambi', 'bandar lampung', 'lampung', 'bengkulu',
        ],
        'Bangka Belitung' => [
            'bangka belitung', 'babel', 'pangkal pinang', 'pangkalpinang',
            'belitung', 'tanjung pandan', 'sungailiat', 'bangka',
        ],
        'Jakarta & Banten' => [
            'jakarta & banten', 'jakarta banten', 'jakarta', 'cakung', 'daan mogot',
            'kelapa gading', 'pluit', 'palmerah', 'tangerang', 'ciledug', 'banten',
            'serang', 'cilegon', 'pandeglang', 'lebak', 'dki',
        ],
        'Jawa Barat' => [
            'jawa barat', 'jabar', 'bandung', 'bekasi', 'cikarang', 'cibitung',
            'bogor', 'sentul', 'parung panjang', 'depok', 'sawangan', 'cirebon',
            'karawang', 'sukabumi', 'tasikmalaya', 'garut', 'purwakarta', 'subang',
            'cimahi', 'cianjur', 'sumedang', 'indramayu', 'majalengka', 'kuningan',
            'ciamis',
        ],
        'Jawa Tengah' => [
            'jawa tengah', 'jateng', 'semarang', 'ungaran', 'slawi', 'tegal',
            'purbalingga', 'purwokerto', 'banyumas', 'solo', 'surakarta',
            'yogyakarta', 'jogja', 'sleman', 'bantul', 'magelang', 'pekalongan',
            'kudus', 'salatiga', 'cilacap', 'klaten', 'brebes', 'pemalang',
            'kebumen', 'wonogiri', 'jepara', 'pati', 'demak', 'kendal', 'sragen',
            'boyolali', 'sukoharjo', 'karanganyar', 'wonosobo', 'temanggung',
        ],
        'Jawa Timur' => [
            'jawa timur', 'jatim', 'surabaya', 'sidoarjo', 'gresik', 'mojokerto',
            'pandaan', 'pasuruan', 'malang', 'batu', 'kediri', 'blitar', 'madiun',
            'jember', 'banyuwangi', 'probolinggo', 'jombang', 'tuban', 'lamongan',
            'bojonegoro', 'nganjuk', 'tulungagung', 'lumajang', 'situbondo',
            'bondowoso', 'ponorogo', 'ngawi', 'magetan', 'trenggalek', 'pacitan',
            'madura', 'bangkalan', 'pamekasan', 'sumenep', 'sampang',
        ],
        'Bali & Nusra' => [
            'bali & nusra', 'bali nusra', 'bali', 'denpasar', 'gianyar', 'badung',
            'tabanan', 'singaraja', 'buleleng', 'klungkung', 'bangli', 'karangasem',
            'jembrana', 'nusa tenggara', 'ntb', 'ntt', 'lombok', 'mataram',
            'sumbawa', 'bima', 'kupang', 'flores', 'labuan bajo', 'ende',
            'maumere', 'sumba',
        ],
        'Kalimantan' => [
            'kalimantan', 'pontianak', 'singkawang', 'banjarmasin', 'banjarbaru',
            'balikpapan', 'samarinda', 'bontang', 'palangkaraya', 'palangka raya',
            'tarakan', 'sampit', 'pangkalan bun', 'ketapang', 'sintang', 'berau',
            'kaltim', 'kalsel', 'kalbar', 'kalteng', 'kaltara',
        ],
        'Sulawesi' => [
            'sulawesi', 'makassar', 'manado', 'palu', 'kendari', 'gorontalo',
            'mamuju', 'parepare', 'pare-pare', 'palopo', 'bitung', 'tomohon',
            'kotamobagu', 'bau-bau', 'baubau', 'sulsel', 'sulut', 'sulteng',
            'sultra', 'sulbar',
        ],
        'Maluku' => [
            'maluku', 'ambon', 'ternate', 'tidore', 'sofifi', 'tual', 'masohi',
            'tobelo', 'halmahera',
        ],
        'Papua' => [
            'papua', 'jayapura', 'sorong', 'manokwari', 'merauke', 'timika',
            'mimika', 'biak', 'nabire', 'wamena', 'fakfak', 'fak-fak',
        ],
    ];

    /**
     * Pengecualian kata kunci agar tidak terjadi tumpang tindih antar wilayah.
     *
     * @var array<string, list<string>>
     */
    public const REGION_EXCLUSIONS = [
        'Sumatera Barat' => ['padang sidempuan'],
    ];

    /**
     * Kata kunci nama kantor yang spesifik dan tidak ambigu untuk fallback pencarian wilayah.
     *
     * @var array<string, list<string>>
     */
    public const REGION_OFFICE_KEYWORDS = [
        'Sumatera Utara' => ['pabrik deli serdang'],
        'Kepulauan Riau' => ['kpp bintan'],
        'Sumatera Selatan' => ['pabrik palembang'],
        'Jakarta & Banten' => ['pabrik cakung'],
        'Jawa Barat' => ['kpw jawa barat', 'pabrik cibitung', 'pabrik sentul'],
        'Jawa Tengah' => ['kpw jawa tengah', 'pabrik purbalingga', 'pabrik slawi', 'pabrik ungaran'],
        'Jawa Timur' => ['kpw jawa timur', 'pabrik mojokerto', 'pabrik pandaan'],
        'Bali & Nusra' => ['kpw bali nusra', 'pabrik gianyar'],
    ];

    public const CITIES = [
        'Bandar Lampung',
        'Batam',
        'Bekasi',
        'Belitung',
        'Bengkulu',
        'Binjai',
        'Bukit Tinggi',
        'Cakung',
        'Cikarang',
        'Daan Mogot',
        'Jakarta Barat',
        'Jakarta Pusat',
        'Jakarta Utara',
        'Jambi',
        'Kelapa Gading',
        'Kisaran',
        'Lahat',
        'Medan',
        'Padang',
        'Padang Sidempuan',
        'Palembang',
        'Pangkal Pinang',
        'Parung Panjang',
        'Pekanbaru',
        'Pluit',
        'Rantau Prapat',
        'Sawangan',
        'Tangerang',
        'Tanjung Mulia',
        'Tanjung Pinang',
    ];

    public function office()
    {
        return $this->belongsTo(Office::class, 'office_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function psikotesLinks(): HasMany
    {
        return $this->hasMany(PsikotesLink::class);
    }

    public function stageType(): string
    {
        return $this->category === 'fresh_graduate' ? 'profesional' : (string) $this->category;
    }

    public function psikotesStage(): ?Stage
    {
        return Stage::where('type', $this->stageType())->where('name', 'psikotes')->first();
    }

    public function isManageableBy(?Admin $admin): bool
    {
        if ($admin?->role === 'superadmin') {
            return true;
        }

        return $admin !== null
            && $admin->office_id !== null
            && $this->office_id === $admin->office_id;
    }

    /**
     * Memeriksa apakah lowongan ini termasuk dalam wilayah tertentu berdasarkan lokasi atau kantor.
     */
    public function matchesRegion(string $region): bool
    {
        $region = trim($region);
        if ($region === '' || ! array_key_exists($region, self::REGION_KEYWORDS)) {
            return false;
        }

        $location = strtolower((string) $this->location);
        $officeName = strtolower((string) ($this->office?->name ?? ''));

        $exclusions = self::REGION_EXCLUSIONS[$region] ?? [];
        $isExcluded = false;
        foreach ($exclusions as $excluded) {
            if (str_contains($location, $excluded)) {
                $isExcluded = true;
                break;
            }
        }

        if (! $isExcluded) {
            foreach (self::REGION_KEYWORDS[$region] as $keyword) {
                if (str_contains($location, $keyword)) {
                    return true;
                }
            }
        }

        foreach (self::REGION_OFFICE_KEYWORDS[$region] ?? [] as $officeKeyword) {
            if (str_contains($officeName, $officeKeyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Filter lowongan berdasarkan wilayah (15 wilayah utama) atau teks lokasi.
     */
    public function scopeInRegion(Builder $query, ?string $region): Builder
    {
        $region = trim((string) $region);
        if ($region === '') {
            return $query;
        }

        if (! array_key_exists($region, self::REGION_KEYWORDS)) {
            $like = '%'.strtolower($region).'%';

            return $query->where(function (Builder $q) use ($like): void {
                $q->whereRaw('LOWER(location) LIKE ?', [$like])
                    ->orWhereHas('office', fn (Builder $officeQuery) => $officeQuery->whereRaw('LOWER(name) LIKE ?', [$like]));
            });
        }

        $keywords = self::REGION_KEYWORDS[$region];
        $exclusions = self::REGION_EXCLUSIONS[$region] ?? [];
        $officeKeywords = self::REGION_OFFICE_KEYWORDS[$region] ?? [];

        return $query->where(function (Builder $regionQuery) use ($keywords, $exclusions, $officeKeywords): void {
            $regionQuery->where(function (Builder $locationQuery) use ($keywords, $exclusions): void {
                $locationQuery->where(function (Builder $matchQuery) use ($keywords): void {
                    foreach ($keywords as $keyword) {
                        $matchQuery->orWhereRaw('LOWER(location) LIKE ?', ['%'.$keyword.'%']);
                    }
                });

                foreach ($exclusions as $excluded) {
                    $locationQuery->whereRaw('LOWER(location) NOT LIKE ?', ['%'.$excluded.'%']);
                }
            });

            if ($officeKeywords !== []) {
                $regionQuery->orWhereHas('office', function (Builder $officeQuery) use ($officeKeywords): void {
                    $officeQuery->where(function (Builder $matchOfficeQuery) use ($officeKeywords): void {
                        foreach ($officeKeywords as $officeKeyword) {
                            $matchOfficeQuery->orWhereRaw('LOWER(name) LIKE ?', ['%'.$officeKeyword.'%']);
                        }
                    });
                });
            }
        });
    }
}
