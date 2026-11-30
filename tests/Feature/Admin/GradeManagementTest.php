<?php

use App\Models\Admin;
use App\Models\Hris\ThrmListGrade;
use App\Models\Office;
use App\Models\User;
use Database\Seeders\ThrmListGradeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows superadmin to view, create, update, and delete grades', function () {
    $this->seed(ThrmListGradeSeeder::class);

    $office = Office::factory()->create(['name' => 'Kantor Pusat', 'type' => 'HO']);
    $user = User::factory()->admin()->create();
    Admin::factory()->create(['user_id' => $user->id, 'office_id' => $office->id, 'role' => 'superadmin']);

    $this->actingAs($user)
        ->get(route('grade.index'))
        ->assertOk()
        ->assertSee('1 (NSTF)')
        ->assertSee('13 (CEO)');

    $this->actingAs($user)
        ->post(route('grade.store'), [
            'GRADE_ID' => 14,
            'GRADE_CODE' => 'advisor',
        ])
        ->assertRedirect(route('grade.index'));

    $grade = ThrmListGrade::find(14);
    expect($grade)->not->toBeNull()
        ->and($grade->GRADE_CODE)->toBe('ADVISOR')
        ->and($grade->GRADE_LABEL)->toBe('14 (ADVISOR)');

    $this->actingAs($user)
        ->post(route('grade.store'), [
            'GRADE_ID' => 14,
            'GRADE_CODE' => 'DUP',
        ])
        ->assertSessionHasErrors('GRADE_ID');

    $this->actingAs($user)
        ->put(route('grade.update', 14), [
            'GRADE_CODE' => 'bod',
        ])
        ->assertRedirect(route('grade.index'));

    expect($grade->fresh()->GRADE_CODE)->toBe('BOD')
        ->and($grade->fresh()->GRADE_LABEL)->toBe('14 (BOD)');

    $this->actingAs($user)
        ->delete(route('grade.destroy', 14))
        ->assertRedirect(route('grade.index'));

    expect(ThrmListGrade::find(14))->toBeNull();
});

it('forbids branch admin from accessing grade management', function () {
    $office = Office::factory()->create(['name' => 'KPW Jakarta Banten', 'type' => 'KPW']);
    $user = User::factory()->admin()->create();
    Admin::factory()->create(['user_id' => $user->id, 'office_id' => $office->id, 'role' => 'admin']);

    $this->actingAs($user)
        ->get(route('grade.index'))
        ->assertForbidden();
});
