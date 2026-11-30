<?php

namespace Tests\Feature;

use App\Models\Conference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SD1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setDate(2026, 11, 17)->setTime(12, 0));
        $this->seed();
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

    public function test_home_shows_owner_group_and_three_subsystems(): void
    {
        $this->get('/')->assertOk()->assertSee('Renatas Levdanskij')
            ->assertSee('PIT-22-I-NT')->assertSee(route('client.conferences.index'))
            ->assertSee(route('employee.conferences.index'))->assertSee(route('admin.home'))
            ->assertSee(route('login'))->assertSee(route('register'));
    }

    public function test_admin_home_links_to_both_management_screens(): void
    {
        $this->get('/admin')->assertOk()->assertSee(route('admin.conferences.index'))
            ->assertSee(route('admin.users.index'));
    }

    public function test_client_sees_only_upcoming_conferences(): void
    {
        $this->get('/client/conferences')->assertOk()->assertSee('Svetainių kūrimo pagrindai')
            ->assertSee('Laravel praktika')->assertDontSee('PHP įvadas');
        $this->get('/client/conferences/1')->assertOk()->assertSee('Studentų g. 10')
            ->assertSee(route('client.conferences.register', 1));
        $this->get('/client/conferences/3')->assertNotFound();
    }

    public function test_client_list_and_details_use_database_records_and_conference_time(): void
    {
        $started = Conference::factory()->create(['date' => now()->toDateString(), 'time' => '11:59']);
        $upcoming = Conference::factory()->create(['date' => now()->toDateString(), 'time' => '12:00']);

        $this->get('/client/conferences')->assertOk()->assertSee($upcoming->name)->assertDontSee($started->name);
        $this->get(route('client.conferences.show', $upcoming->id))->assertOk()->assertSee($upcoming->description);
        $this->get(route('client.conferences.show', $started->id))->assertNotFound();
        $this->get('/employee/conferences')->assertOk()->assertSee($started->name);
        $this->get('/admin/conferences')->assertOk()->assertSee($upcoming->name);
    }

    public function test_registration_is_processed_without_changing_participants(): void
    {
        $this->post('/client/conferences/1/register')->assertRedirect(route('client.conferences.show', 1))
            ->assertSessionHas('status', __('app.registration_processed', ['name' => 'Svetainių kūrimo pagrindai']));
        $this->get('/employee/conferences/1')->assertOk()->assertSee('jonas@example.test')
            ->assertDontSee('renatas@example.test');
    }

    public function test_direct_registration_for_past_conference_is_rejected(): void
    {
        $this->post('/client/conferences/3/register')->assertRedirect(route('client.conferences.index'))
            ->assertSessionHas('error', __('app.past_registration'));
    }

    public function test_employee_sees_all_conferences_and_participants_without_write_actions(): void
    {
        $this->get('/employee/conferences')->assertOk()->assertSee('PHP įvadas')
            ->assertDontSee('method="POST"', false)->assertDontSee(__('app.edit'));
        $this->get('/employee/conferences/3')->assertOk()->assertSee('renatas@example.test')
            ->assertSee('jonas@example.test')->assertDontSee('method="POST"', false);
        $this->post('/employee/conferences')->assertStatus(405);
        $this->delete('/employee/conferences/1')->assertStatus(405);
    }

    public function test_employee_empty_participant_list_is_handled(): void
    {
        $this->get('/employee/conferences/2')->assertOk()->assertSee(__('app.no_participants'));
    }

    public function test_admin_conference_screens_and_edit_defaults(): void
    {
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
        $this->from('/admin/conferences/create')->post('/admin/conferences', [])
            ->assertRedirect('/admin/conferences/create')
            ->assertSessionHasErrors(['name', 'description', 'lecturers', 'date', 'time', 'address']);
        $this->get('/admin/conferences/create')->assertOk()
            ->assertSee('Laukas „pavadinimas“ yra privalomas.');
    }

    public function test_update_uses_same_required_conference_rules(): void
    {
        $this->from('/admin/conferences/1/edit')->put('/admin/conferences/1', [])
            ->assertRedirect('/admin/conferences/1/edit')
            ->assertSessionHasErrors(['name', 'description', 'lecturers', 'date', 'time', 'address']);
    }

    public function test_date_time_and_field_types_are_checked_on_server(): void
    {
        $data = $this->conferenceData();
        $data['date'] = '2026-02-30';
        $data['time'] = '25:00';
        $data['name'] = ['unexpected array'];
        $this->post('/admin/conferences', $data)->assertSessionHasErrors(['date', 'time', 'name']);
        $this->assertDatabaseCount('conferences', 3);
    }

    public function test_invalid_submission_preserves_and_escapes_input(): void
    {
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
        $this->post('/admin/conferences', $this->conferenceData())
            ->assertRedirect(route('admin.conferences.index'))->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('app.conference_created'));
        $this->assertDatabaseHas('conferences', $this->conferenceData());
        $this->get('/admin/conferences')->assertOk()->assertSee('Test conference');
    }

    public function test_valid_update_persists_and_prefills_the_updated_values(): void
    {
        $this->put('/admin/conferences/1', $this->conferenceData())
            ->assertRedirect(route('admin.conferences.index'))->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('app.conference_updated'));
        $this->assertDatabaseHas('conferences', ['id' => 1, ...$this->conferenceData()]);
        $this->get('/admin/conferences/1/edit')->assertSee('value="Test conference"', false);
    }

    public function test_direct_delete_for_past_conference_is_blocked_on_server(): void
    {
        $this->delete('/admin/conferences/3')->assertRedirect(route('admin.conferences.index'))
            ->assertSessionHas('error', __('app.past_delete'));
        $this->get('/admin/conferences/3')->assertOk()->assertSee('PHP įvadas');
    }

    public function test_future_delete_removes_conference_and_registrations_but_keeps_users(): void
    {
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
        $this->get('/admin/users')->assertOk()->assertSee('ona@example.test')
            ->assertSee(route('admin.users.edit', 1));
        $this->get('/admin/users/1/edit')->assertOk()->assertSee('value="Renatas"', false)
            ->assertSee('value="Levdanskij"', false)->assertSee('value="renatas@example.test"', false);
    }

    public function test_user_fields_are_required_and_email_must_be_valid(): void
    {
        $this->from('/admin/users/1/edit')->put('/admin/users/1', [])
            ->assertRedirect('/admin/users/1/edit')->assertSessionHasErrors(['first_name', 'last_name', 'email']);
        $this->get('/admin/users/1/edit')->assertOk()->assertSee('Laukas „vardas“ yra privalomas.');
        $this->put('/admin/users/1', ['first_name' => 'Test', 'last_name' => 'User', 'email' => 'invalid'])
            ->assertSessionHasErrors('email');
    }

    public function test_valid_user_update_is_persisted_after_reload(): void
    {
        $this->put('/admin/users/1', ['first_name' => 'Test', 'last_name' => 'User', 'email' => 'test@example.test'])
            ->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('app.user_updated'));
        $this->assertDatabaseHas('users', ['id' => 1, 'first_name' => 'Test', 'last_name' => 'User', 'email' => 'test@example.test']);
        $this->get('/admin/users/1/edit')->assertSee('value="Test"', false)->assertSee('value="test@example.test"', false);
    }

    public function test_user_can_keep_their_email_but_cannot_take_another_users_email(): void
    {
        $data = ['first_name' => 'Test', 'last_name' => 'User', 'email' => 'renatas@example.test'];
        $this->put('/admin/users/1', $data)->assertSessionHasNoErrors();

        $data['email'] = 'JONAS@example.test';
        $this->put('/admin/users/1', $data)->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', ['id' => 1, 'email' => 'renatas@example.test']);
    }

    public function test_unknown_or_malformed_ids_return_not_found(): void
    {
        foreach (['/client/conferences/999', '/employee/conferences/999', '/admin/conferences/999',
            '/admin/conferences/999/edit', '/admin/users/999/edit', '/admin/conferences/abc', '/missing'] as $url) {
            $this->get($url)->assertNotFound()->assertSee(__('app.not_found'));
        }
        $this->post('/client/conferences/999/register')->assertNotFound();
        $this->delete('/admin/conferences/999')->assertNotFound();
        $this->put('/admin/conferences/999', $this->conferenceData())->assertNotFound();
        $this->put('/admin/users/999', [])->assertNotFound();
    }

}
