<?php

use App\Models\Admin;
use App\Models\Job;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('attaches standard security headers to HTTP responses', function () {
    $this->get(route('guest.login'))
        ->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
});

it('prevents superadmin from demoting or deactivating their own account via admin update', function () {
    $office = Office::factory()->create(['type' => 'HO']);
    $superAdmin = Admin::factory()->create([
        'role' => 'superadmin',
        'office_id' => $office->id,
        'is_active' => true,
    ]);

    $this->actingAs($superAdmin->user)
        ->put(route('admin.update', $superAdmin), [
            'name' => 'Superadmin Updated',
            'email' => $superAdmin->user->email,
            'office_id' => $office->id,
            'role' => 'admin',
            'is_active' => 0,
        ])
        ->assertRedirect(route('admin.index'));

    $superAdmin->refresh();
    expect($superAdmin->name)->toBe('Superadmin Updated')
        ->and($superAdmin->role)->toBe('superadmin')
        ->and((bool) $superAdmin->is_active)->toBeTrue();
});

it('prevents deleting an office that still has admins or jobs', function () {
    $hoOffice = Office::factory()->create(['type' => 'HO']);
    $superAdmin = Admin::factory()->create([
        'role' => 'superadmin',
        'office_id' => $hoOffice->id,
    ]);

    $branchOffice = Office::factory()->create(['type' => 'KPW']);
    Job::factory()->create(['office_id' => $branchOffice->id, 'admin_id' => $superAdmin->id]);

    $this->actingAs($superAdmin->user)
        ->delete(route('office.destroy', $branchOffice))
        ->assertRedirect(route('office.index'))
        ->assertSessionHas('error');

    expect(Office::find($branchOffice->id))->not->toBeNull();

    $emptyOffice = Office::factory()->create(['type' => 'KPW']);

    $this->actingAs($superAdmin->user)
        ->delete(route('office.destroy', $emptyOffice))
        ->assertRedirect(route('office.index'))
        ->assertSessionHas('success');

    expect(Office::find($emptyOffice->id))->toBeNull();
});

it('redirects gracefully when posting to step 2-4 biodata without step 1 applicant record', function () {
    $userWithoutApplicant = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($userWithoutApplicant)
        ->post(route('biodata.workExperience.store'), ['has_applied_sosro' => 'n'])
        ->assertRedirect(route('biodata.create'))
        ->assertSessionHas('warning');
});
