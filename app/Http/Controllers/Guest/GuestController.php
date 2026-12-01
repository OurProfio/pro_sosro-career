<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Division;
use App\Models\Job;
use App\Rules\Turnstile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(): View
    {
        Job::where('status', 'aktif')
            ->whereDate('closing_date', '<', today())
            ->update(['status' => 'nonaktif']);

        $jobs = Job::where('status', 'aktif')
            ->whereDate('closing_date', '>=', today())
            ->with('office')
            ->latest()
            ->get();

        $regions = Job::REGIONS;
        $categories = Job::CATEGORIES;
        $occupations = Division::query()->orderBy('name')->pluck('name')->values();
        [$regionCounts, $categoryCounts, $occupationCounts] = $this->buildFilterCounts($jobs, $occupations);

        return view('guest.index', compact(
            'jobs',
            'regions',
            'categories',
            'occupations',
            'regionCounts',
            'categoryCounts',
            'occupationCounts',
        ));
    }

    public function lowongan(Request $request): View
    {
        Job::where('status', 'aktif')
            ->whereDate('closing_date', '<', today())
            ->update(['status' => 'nonaktif']);

        $baseQuery = Job::query()
            ->where('status', 'aktif')
            ->whereDate('closing_date', '>=', today());

        $regions = Job::REGIONS;
        $categories = Job::CATEGORIES;
        $occupations = Division::query()->orderBy('name')->pluck('name')->values();

        $allActiveJobs = (clone $baseQuery)
            ->with('office:id,name')
            ->get(['id', 'office_id', 'location', 'category', 'occupation']);
        [$regionCounts, $categoryCounts, $occupationCounts] = $this->buildFilterCounts($allActiveJobs, $occupations);

        $search = trim((string) $request->query('search', ''));
        $location = trim((string) $request->query('location', ''));
        $category = trim((string) $request->query('category', ''));
        $bidang = trim((string) $request->query('bidang', ''));

        $jobs = (clone $baseQuery)
            ->with('office')
            ->when($location !== '', fn ($query) => $query->inRegion($location))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($bidang !== '', fn ($query) => $query->where('occupation', $bidang))
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.strtolower($search).'%';

                $query->where(function ($searchQuery) use ($like) {
                    $searchQuery
                        ->whereRaw('LOWER(title) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(category) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(occupation) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(type) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(qualification) LIKE ?', [$like])
                        ->orWhereHas('office', fn ($officeQuery) => $officeQuery->whereRaw('LOWER(name) LIKE ?', [$like]));
                });
            })
            ->latest()
            ->get();

        $filters = [
            'search' => $search,
            'location' => $location,
            'category' => $category,
            'bidang' => $bidang,
        ];
        $hasActiveFilter = $search !== '' || $location !== '' || $category !== '' || $bidang !== '';

        return view('guest.lowongan', compact(
            'jobs',
            'regions',
            'categories',
            'occupations',
            'regionCounts',
            'categoryCounts',
            'occupationCounts',
            'filters',
            'hasActiveFilter',
        ));
    }

    /**
     * Menghitung jumlah lowongan aktif untuk setiap opsi wilayah, kategori, dan bidang.
     *
     * @param  Collection<int, Job>  $activeJobs
     * @param  Collection<int, string>  $occupations
     * @return array{0: array<string, int>, 1: array<string, int>, 2: array<string, int>}
     */
    private function buildFilterCounts(Collection $activeJobs, Collection $occupations): array
    {
        $regionCounts = [];
        foreach (Job::REGIONS as $region) {
            $regionCounts[$region] = $activeJobs->filter(fn (Job $job): bool => $job->matchesRegion($region))->count();
        }

        $categoryCounts = [];
        foreach (array_keys(Job::CATEGORIES) as $catValue) {
            $categoryCounts[$catValue] = $activeJobs->where('category', $catValue)->count();
        }

        $occupationCounts = [];
        foreach ($occupations as $occ) {
            $occupationCounts[$occ] = $activeJobs->where('occupation', $occ)->count();
        }

        return [$regionCounts, $categoryCounts, $occupationCounts];
    }

    public function tentang(): View
    {
        return view('guest.tentang');
    }

    public function program(): View
    {
        return view('guest.program');
    }

    public function kontak(): View
    {
        $regions = ContactMessage::REGIONS;

        return view('guest.kontak', compact('regions'));
    }

    public function storeKontak(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'region' => ['required', 'string', 'max:120', Rule::in(ContactMessage::REGIONS)],
            'message' => 'required|string|max:2000',
            'cf-turnstile-response' => [new Turnstile],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'region.required' => 'Tujuan wilayah wajib dipilih.',
            'region.in' => 'Tujuan wilayah yang dipilih tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
        ]);

        ContactMessage::create([
            'user_id' => auth()->id(),
            'assigned_office_id' => null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'region' => $validated['region'],
            'message' => $validated['message'],
            'status' => 'unread',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'assigned_at' => null,
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Tim rekrutmen kami akan segera menindaklanjutinya.');
    }
}
