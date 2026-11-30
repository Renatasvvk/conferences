<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_data_and_relationships_can_be_read_from_sqlite(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->assertDatabaseCount('roles', 3);
        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('conferences', 3);
        $this->assertDatabaseCount('users_roles', 4);
        $this->assertDatabaseCount('users_conferences', 3);

        $jonas = User::where('email', 'jonas@example.test')->firstOrFail();
        $basics = Conference::where('name', 'Svetainių kūrimo pagrindai')->firstOrFail();
        $this->assertSame(['client'], $jonas->roles->pluck('name')->all());
        $this->assertTrue(Role::where('name', 'client')->firstOrFail()->users->contains($jonas));
        $this->assertTrue($jonas->conferences->contains($basics));
        $this->assertTrue($basics->participants->contains($jonas));
        $this->assertTrue(Hash::check('Konferencija123', $jonas->password));
    }

    public function test_sqlite_rejects_nonexistent_users_and_conferences_in_pivots(): void
    {
        $user = User::factory()->create();
        $conference = Conference::factory()->create();
        $role = Role::create(['name' => 'client']);

        $invalidRows = [
            ['users_roles', ['user_id' => 999, 'role_id' => $role->id]],
            ['users_roles', ['user_id' => $user->id, 'role_id' => 999]],
            ['users_conferences', ['user_id' => 999, 'conference_id' => $conference->id]],
            ['users_conferences', ['user_id' => $user->id, 'conference_id' => 999]],
        ];

        foreach ($invalidRows as [$table, $row]) {
            try {
                DB::table($table)->insert($row);
                $this->fail("An invalid foreign key was accepted in {$table}.");
            } catch (QueryException $exception) {
                $this->assertStringContainsString('FOREIGN KEY constraint failed', $exception->getMessage());
            }
        }
    }

    public function test_registration_pair_is_unique(): void
    {
        $user = User::factory()->create();
        $conference = Conference::factory()->create();
        $conference->participants()->attach($user->id);

        $this->expectException(UniqueConstraintViolationException::class);
        $conference->participants()->attach($user->id);
    }

    public function test_deleting_a_conference_removes_only_its_registrations(): void
    {
        $user = User::factory()->create();
        $conference = Conference::factory()->create();
        $otherConference = Conference::factory()->create();
        $user->conferences()->attach([$conference->id, $otherConference->id]);

        $conference->delete();

        $this->assertModelMissing($conference);
        $this->assertModelExists($user);
        $this->assertDatabaseMissing('users_conferences', ['conference_id' => $conference->id]);
        $this->assertDatabaseHas('users_conferences', [
            'user_id' => $user->id,
            'conference_id' => $otherConference->id,
        ]);
    }
}
