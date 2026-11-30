<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SD2Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setDate(2026, 11, 17)->setTime(12, 0));
        $this->seed();
    }

    private function asUser(string $account): void
    {
        $this->actingAs(User::where('email', $account.'@example.test')->firstOrFail());
    }

    private function conferenceData(): array
    {
        return [
            'name' => 'Test conference',
            'description' => 'Conference description',
            'lecturers' => 'Test Lecturer',
            'date' => '2026-12-01',
            'time' => '10:30',
            'address' => 'Test address',
        ];
    }

    public function test_home_shows_owner_and_the_signed_in_users_subsystem(): void
    {
        $this->get('/')->assertOk()->assertSee('Renatas Levdanskij')->assertSee('PIT-22-I-NT')
            ->assertSee(route('login'))->assertSee(route('register'))
            ->assertDontSee(route('admin.home'))->assertDontSee(route('employee.conferences.index'))
            ->assertDontSee(route('client.conferences.index'));

        $this->asUser('renatas');
        $this->get('/')->assertOk()->assertSee(route('client.conferences.index'))->assertSee(route('logout'))
            ->assertDontSee(route('admin.home'))->assertDontSee(route('employee.conferences.index'))
            ->assertDontSee(route('login'))->assertDontSee(route('register'));

        $this->asUser('ona');
        $this->get('/')->assertOk()->assertSee(route('employee.conferences.index'))
            ->assertDontSee(route('admin.home'))->assertDontSee(route('client.conferences.index'));

        $this->asUser('petras');
        $this->get('/')->assertOk()->assertSee(route('admin.home'))
            ->assertDontSee(route('employee.conferences.index'))->assertDontSee(route('client.conferences.index'));
    }

    public function test_admin_home_links_to_both_management_screens(): void
    {
        $this->asUser('petras');

        $this->get('/admin')->assertOk()->assertSee(route('admin.conferences.index'))
            ->assertSee(route('admin.users.index'));
    }

    public function test_client_sees_only_upcoming_conferences(): void
    {
        $this->asUser('renatas');

        $this->get('/client/conferences')->assertOk()->assertSee('Svetainių kūrimo pagrindai')
            ->assertSee('Laravel praktika')->assertDontSee('PHP įvadas');
        $this->get('/client/conferences/1')->assertOk()->assertSee('Studentų g. 10')
            ->assertSee(route('client.conferences.register', 1));
        $this->get('/client/conferences/3')->assertNotFound();
    }

    public function test_client_list_and_details_use_database_records_and_conference_time(): void
    {
        $this->asUser('renatas');

        $started = Conference::factory()->create(['date' => now()->toDateString(), 'time' => '11:59']);
        $upcoming = Conference::factory()->create(['date' => now()->toDateString(), 'time' => '12:00']);

        $this->get('/client/conferences')->assertOk()->assertSee($upcoming->name)->assertDontSee($started->name);
        $this->get(route('client.conferences.show', $upcoming->id))->assertOk()->assertSee($upcoming->description);
        $this->get(route('client.conferences.show', $started->id))->assertNotFound();
        $this->asUser('ona');
        $this->get('/employee/conferences')->assertOk()->assertSee($started->name);

        $this->asUser('petras');
        $this->get('/admin/conferences')->assertOk()->assertSee($upcoming->name);
    }

    public function test_registration_uses_signed_in_client_and_appears_in_employee_participant_list(): void
    {
        $this->asUser('renatas');
        $this->post('/client/conferences/1/register', ['user_id' => 3])
            ->assertRedirect(route('client.conferences.show', 1))
            ->assertSessionHas('status', __('app.conference_registered'));

        $this->assertDatabaseHas('users_conferences', ['conference_id' => 1, 'user_id' => 1]);
        $this->assertDatabaseMissing('users_conferences', ['conference_id' => 1, 'user_id' => 3]);

        $this->get('/client/conferences/1')->assertOk()->assertSee(__('app.already_registered'))
            ->assertDontSee(route('client.conferences.register', 1));
        $this->get('/client/conferences')->assertOk()->assertSee(__('app.already_registered'))
            ->assertDontSee(route('client.conferences.register', 1));

        $this->asUser('ona');
        $this->get('/employee/conferences/1')->assertOk()->assertSee('jonas@example.test')
            ->assertSee('renatas@example.test')->assertDontSee('ona@example.test');
    }

    public function test_duplicate_registration_is_rejected_without_a_second_row(): void
    {
        $this->asUser('jonas');
        $this->post('/client/conferences/1/register')->assertRedirect(route('client.conferences.show', 1))
            ->assertSessionHas('error', __('app.duplicate_registration'));
        $this->assertDatabaseCount('users_conferences', 3);
    }

    public function test_direct_registration_for_past_conference_is_rejected(): void
    {
        $this->asUser('jonas');
        $past = Conference::factory()->create(['date' => now()->subDay()->toDateString()]);
        $this->post(route('client.conferences.register', $past->id))->assertRedirect(route('client.conferences.index'))
            ->assertSessionHas('error', __('app.past_registration'));
        $this->assertDatabaseMissing('users_conferences', ['conference_id' => $past->id]);
    }

    public function test_employee_sees_all_conferences_and_participants_without_write_actions(): void
    {
        $this->asUser('ona');

        $this->get('/employee/conferences')->assertOk()->assertSee('PHP įvadas')
            ->assertDontSee(route('admin.conferences.create'))->assertDontSee(__('app.edit'));
        $this->get('/employee/conferences/3')->assertOk()->assertSee('renatas@example.test')
            ->assertSee('jonas@example.test')->assertDontSee(route('client.conferences.register', 3));
        $this->post('/employee/conferences')->assertStatus(405);
        $this->delete('/employee/conferences/1')->assertStatus(405);
    }

    public function test_employee_empty_participant_list_is_handled(): void
    {
        $this->asUser('ona');

        $this->get('/employee/conferences/2')->assertOk()->assertSee(__('app.no_participants'));
    }

    public function test_admin_conference_screens_and_edit_defaults(): void
    {
        $this->asUser('petras');

        $this->get('/admin/conferences')->assertOk()->assertSee('PHP įvadas')
            ->assertSee(route('admin.conferences.create'));
        $this->get('/admin/conferences/1')->assertOk()->assertSee('Jonas Jonaitis');
        $this->get('/admin/conferences/create')->assertOk()->assertSee('class="form-control flatpickr', false);
        $this->get('/admin/conferences/1/edit')->assertOk()
            ->assertSee('value="Svetainių kūrimo pagrindai"', false)
            ->assertSee('value="10:00"', false)->assertSee('2026-11-24');
    }

    public function test_create_requires_all_fields_and_displays_lithuanian_errors(): void
    {
        $this->asUser('petras');

        $this->from('/admin/conferences/create')->post('/admin/conferences', [])
            ->assertRedirect('/admin/conferences/create')
            ->assertSessionHasErrors(['name', 'description', 'lecturers', 'date', 'time', 'address']);
        $this->get('/admin/conferences/create')->assertOk()
            ->assertSee('Laukas „pavadinimas“ yra privalomas.');
    }

    public function test_update_uses_same_required_conference_rules(): void
    {
        $this->asUser('petras');

        $this->from('/admin/conferences/1/edit')->put('/admin/conferences/1', [])
            ->assertRedirect('/admin/conferences/1/edit')
            ->assertSessionHasErrors(['name', 'description', 'lecturers', 'date', 'time', 'address']);
    }

    public function test_date_time_and_field_types_are_checked_on_server(): void
    {
        $this->asUser('petras');

        $data = $this->conferenceData();
        $data['date'] = '2026-02-30';
        $data['time'] = '25:00';
        $data['name'] = ['unexpected array'];
        $this->post('/admin/conferences', $data)->assertSessionHasErrors(['date', 'time', 'name']);
        $this->assertDatabaseCount('conferences', 3);
    }

    public function test_invalid_submission_preserves_and_escapes_input(): void
    {
        $this->asUser('petras');

        $data = $this->conferenceData();
        $data['name'] = '<script>alert(1)</script>';
        $data['address'] = '';
        $this->from('/admin/conferences/create')->post('/admin/conferences', $data)
            ->assertSessionHasErrors('address');
        $this->get('/admin/conferences/create')->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Test Lecturer');
    }

    public function test_valid_create_persists_conference_and_shows_it_in_the_list(): void
    {
        $this->asUser('petras');

        $this->post('/admin/conferences', $this->conferenceData())
            ->assertRedirect(route('admin.conferences.index'))->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('app.conference_created'));
        $this->assertDatabaseHas('conferences', $this->conferenceData());
        $this->get('/admin/conferences')->assertOk()->assertSee('Test conference');
    }

    public function test_valid_update_persists_and_prefills_the_updated_values(): void
    {
        $this->asUser('petras');

        $this->put('/admin/conferences/1', $this->conferenceData())
            ->assertRedirect(route('admin.conferences.index'))->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('app.conference_updated'));
        $this->assertDatabaseHas('conferences', ['id' => 1, ...$this->conferenceData()]);
        $this->get('/admin/conferences/1/edit')->assertSee('value="Test conference"', false);
    }

    public function test_direct_delete_for_past_conference_is_blocked_on_server(): void
    {
        $this->asUser('petras');

        $this->delete('/admin/conferences/3')->assertRedirect(route('admin.conferences.index'))
            ->assertSessionHas('error', __('app.past_delete'));
        $this->get('/admin/conferences/3')->assertOk()->assertSee('PHP įvadas');
    }

    public function test_future_delete_removes_conference_and_registrations_but_keeps_users(): void
    {
        $this->asUser('petras');

        $this->delete('/admin/conferences/1')->assertRedirect(route('admin.conferences.index'))
            ->assertSessionHas('status', __('app.conference_deleted'));
        $this->get('/admin/conferences/1')->assertNotFound();
        $this->assertDatabaseMissing('conferences', ['id' => 1]);
        $this->assertDatabaseMissing('users_conferences', ['conference_id' => 1]);
        $this->assertDatabaseHas('users_conferences', ['conference_id' => 3, 'user_id' => 2]);
        $this->assertDatabaseHas('users', ['email' => 'jonas@example.test']);
    }

    public function test_user_screens_and_prefilled_edit_form(): void
    {
        $this->asUser('petras');

        $this->get('/admin/users')->assertOk()->assertSee('ona@example.test')
            ->assertSee(route('admin.users.edit', 1));
        $this->get('/admin/users/1/edit')->assertOk()->assertSee('value="Renatas"', false)
            ->assertSee('value="Levdanskij"', false)->assertSee('value="renatas@example.test"', false);
    }

    public function test_user_fields_are_required_and_email_must_be_valid(): void
    {
        $this->asUser('petras');

        $this->from('/admin/users/1/edit')->put('/admin/users/1', [])
            ->assertRedirect('/admin/users/1/edit')->assertSessionHasErrors(['first_name', 'last_name', 'email']);
        $this->get('/admin/users/1/edit')->assertOk()->assertSee('Laukas „vardas“ yra privalomas.');
        $this->put('/admin/users/1', ['first_name' => 'Test', 'last_name' => 'User', 'email' => 'invalid'])
            ->assertSessionHasErrors('email');
    }

    public function test_valid_user_update_is_persisted_after_reload(): void
    {
        $this->asUser('petras');

        $this->put('/admin/users/1', ['first_name' => 'Test', 'last_name' => 'User', 'email' => 'test@example.test'])
            ->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('app.user_updated'));
        $this->assertDatabaseHas('users', ['id' => 1, 'first_name' => 'Test', 'last_name' => 'User', 'email' => 'test@example.test']);
        $this->get('/admin/users/1/edit')->assertSee('value="Test"', false)->assertSee('value="test@example.test"', false);
    }

    public function test_user_can_keep_their_email_but_cannot_take_another_users_email(): void
    {
        $this->asUser('petras');

        $data = ['first_name' => 'Test', 'last_name' => 'User', 'email' => 'renatas@example.test'];
        $this->put('/admin/users/1', $data)->assertSessionHasNoErrors();

        $data['email'] = 'JONAS@example.test';
        $this->put('/admin/users/1', $data)->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', ['id' => 1, 'email' => 'renatas@example.test']);
    }

    public function test_guest_is_redirected_to_login_from_private_urls_and_actions(): void
    {
        foreach (['/client/conferences', '/employee/conferences/1', '/admin', '/admin/users/1/edit'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post('/admin/conferences', $this->conferenceData())->assertRedirect(route('login'));
        $this->post('/client/conferences/1/register')->assertRedirect(route('login'));
    }

    public function test_wrong_roles_cannot_open_private_pages_or_modify_records(): void
    {
        foreach (['renatas', 'ona'] as $account) {
            $this->asUser($account);
            $this->get('/admin')->assertForbidden()->assertSee(__('app.access_denied'));
            $this->get('/admin/conferences/create')->assertForbidden();
            $this->get('/admin/users/1/edit')->assertForbidden();
            $this->get('/admin/users/999/edit')->assertForbidden();
            $this->post('/admin/conferences', $this->conferenceData())->assertForbidden();
            $this->put('/admin/conferences/1', $this->conferenceData())->assertForbidden();
            $this->delete('/admin/conferences/1')->assertForbidden();
            $this->put('/admin/users/1', ['first_name' => 'Unauthorized'])->assertForbidden();
        }

        $this->get('/client/conferences/1')->assertForbidden();
        $this->post('/client/conferences/1/register')->assertForbidden();

        $this->asUser('renatas');
        $this->get('/employee/conferences/1')->assertForbidden();

        $this->asUser('petras');
        $this->get('/employee/conferences/1')->assertForbidden();
        $this->get('/client/conferences')->assertForbidden();
        $this->post('/client/conferences/1/register')->assertForbidden();
        $this->assertDatabaseMissing('conferences', ['name' => 'Test conference']);
        $this->assertDatabaseHas('conferences', ['id' => 1, 'name' => 'Svetainių kūrimo pagrindai']);
        $this->assertDatabaseHas('users', ['id' => 1, 'first_name' => 'Renatas']);
        $this->assertDatabaseCount('users_conferences', 3);
    }

    public function test_unknown_or_malformed_ids_return_not_found(): void
    {
        $this->asUser('renatas');
        $this->get('/client/conferences/999')->assertNotFound();
        $this->post('/client/conferences/999/register')->assertNotFound();

        $this->asUser('ona');
        $this->get('/employee/conferences/999')->assertNotFound();

        $this->asUser('petras');
        foreach (['/admin/conferences/999', '/admin/conferences/999/edit', '/admin/users/999/edit',
            '/admin/conferences/abc', '/missing'] as $url) {
            $this->get($url)->assertNotFound()->assertSee(__('app.not_found'));
        }
        $this->delete('/admin/conferences/999')->assertNotFound();
        $this->put('/admin/conferences/999', $this->conferenceData())->assertNotFound();
        $this->put('/admin/users/999', [])->assertNotFound();
    }

}
