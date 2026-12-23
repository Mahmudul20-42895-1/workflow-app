<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDataIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email, float $salary): User
    {
        $this->post('/register', [
            'name' => 'User ' . $email, 'email' => $email,
            'password' => 'Secret#12345', 'password_confirmation' => 'Secret#12345',
        ])->assertRedirect(route('setup.wizard'));

        $this->post('/setup', [
            'employee_name' => 'User ' . $email,
            'schedule_type' => 'custom_range',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(29)->toDateString(),
            'shift_name' => 'Day', 'start_time' => '09:00', 'end_time' => '18:00',
            'break_hours' => 1, 'break_minutes' => 0,
            'weekly_off_days' => [5],
            'basic_salary' => $salary, 'allowance' => 500, 'deduction' => 100,
            'update_profile' => 1,
        ])->assertSessionHasNoErrors();

        $user = User::where('email', $email)->firstOrFail();
        // Each real HTTP request reloads the user; in tests the guard keeps one instance, so refresh it.
        $this->actingAs($user);

        return $user;
    }

    public function test_full_isolation_flow(): void
    {
        // ---- User A: signup with income, add a note + client data, logout
        $a = $this->makeUser('a@test.dev', 30000);
        $this->assertEquals(30000, (float) $a->employeeProfile->basic_salary);
        $this->assertSame(0, $a->notes()->count(), 'new account must start with no notes');

        $this->postJson('/notes', ['title' => 'A secret note'])->assertOk();
        $noteA = Note::where('user_id', $a->id)->firstOrFail();
        $this->putJson('/api/user-data/cal-planner', ['value' => '[{"t":"A event"}]'])->assertOk();
        $this->get('/reports')->assertOk()->assertSee('"salary":30000', false);
        $this->post('/logout');
        $this->assertGuest();

        // ---- User B: sees nothing of A
        $b = $this->makeUser('b@test.dev', 45000);
        $this->get('/notes')->assertOk()->assertDontSee('A secret note');
        $this->assertSame(0, $b->notes()->count());
        $this->getJson('/api/user-data')->assertOk()->assertExactJson([]);
        $this->getJson('/api/user-data/cal-planner')->assertJson(['value' => null]);
        $this->get('/reports')->assertOk()->assertSee('"salary":45000', false)->assertDontSee('"salary":30000', false);

        // ---- B attacks A's records by ID directly
        $this->patchJson("/notes/{$noteA->id}", ['title' => 'hacked'])->assertForbidden();
        $this->patchJson("/notes/{$noteA->id}/pin")->assertForbidden();
        $this->deleteJson("/notes/{$noteA->id}")->assertForbidden();
        $schedA = $a->schedules()->firstOrFail();
        $this->get("/schedules/{$schedA->id}")->assertForbidden();
        $this->get("/schedules/{$schedA->id}/export/csv")->assertForbidden();
        $this->deleteJson("/schedules/{$schedA->id}")->assertForbidden();
        $dayA = $a->scheduleDays()->firstOrFail();
        $this->putJson("/schedule-days/{$dayA->id}", ['status' => 'off'])->assertForbidden();
        $this->deleteJson("/schedule-days/{$dayA->id}")->assertForbidden();
        $shiftA = $a->shifts()->firstOrFail();
        $this->get("/shifts/{$shiftA->id}/edit")->assertForbidden();
        $this->deleteJson("/shifts/{$shiftA->id}")->assertForbidden();
        // Client-supplied user_id is ignored
        $this->putJson('/api/user-data/cal-planner', ['value' => 'B', 'user_id' => $a->id])->assertOk();

        $this->assertSame('A secret note', $noteA->fresh()->title);
        $this->assertDatabaseHas('schedules', ['id' => $schedA->id]);
        $this->assertDatabaseHas('user_data', ['user_id' => $a->id, 'key' => 'cal-planner', 'value' => '[{"t":"A event"}]']);
        $this->post('/logout');

        // ---- A logs in again: everything intact (also after a "refresh")
        $this->post('/login', ['email' => 'a@test.dev', 'password' => 'Secret#12345'])->assertRedirect();
        foreach ([1, 2] as $_) {
            $this->get('/notes')->assertOk()->assertSee('A secret note');
            $this->getJson('/api/user-data/cal-planner')->assertJson(['value' => '[{"t":"A event"}]']);
            $this->get('/reports')->assertOk()->assertSee('"salary":30000', false);
        }
    }

    public function test_guests_cannot_reach_user_data_or_note_pages(): void
    {
        $this->getJson('/api/user-data')->assertUnauthorized();
        $this->putJson('/api/user-data/x', ['value' => '1'])->assertUnauthorized();
        $this->get('/notes/page/bulb')->assertRedirect('/login');
    }

    public function test_salary_details_persist_and_render_on_reports(): void
    {
        $this->post('/register', [
            'name' => 'Salary User', 'email' => 'salary@test.dev',
            'password' => 'Secret#12345', 'password_confirmation' => 'Secret#12345',
        ])->assertRedirect(route('setup.wizard'));

        $this->post('/setup', [
            'employee_name' => 'Salary User',
            'schedule_type' => 'custom_range',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'shift_name' => 'Day', 'start_time' => '09:00', 'end_time' => '18:00',
            'break_hours' => 1, 'break_minutes' => 0,
            'weekly_off_days' => [5],
            'salary_type' => 'monthly',
            'basic_salary' => 30000,
            'allowance' => 5000,
            'overtime_rate' => 200,
            'deduction' => 2000,
            'update_profile' => 1,
        ])->assertSessionHasNoErrors();

        $user = User::where('email', 'salary@test.dev')->firstOrFail();
        $this->actingAs($user);

        $this->assertDatabaseHas('employee_profiles', [
            'user_id' => $user->id,
            'salary_type' => 'monthly',
            'basic_salary' => 30000.00,
            'allowance' => 5000.00,
            'overtime_rate' => 200.00,
            'deduction' => 2000.00,
        ]);

        // Initial load & page refresh both receive the exact DB_INC values
        foreach ([1, 2] as $_) {
            $this->get('/reports')
                ->assertOk()
                ->assertSee('"salary":30000,"bonus":5000,"other":2000', false);
        }
    }
}
