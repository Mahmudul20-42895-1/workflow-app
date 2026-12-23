<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationSystemTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email): User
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
        ])->assertSessionHasNoErrors();

        $user = User::where('email', $email)->firstOrFail();
        $this->actingAs($user);

        return $user;
    }

    private function titles(): array
    {
        return collect($this->getJson('/api/notifications')->assertOk()->json('notifications'))->pluck('message')->all();
    }

    public function test_full_notification_workflow(): void
    {
        $a = $this->makeUser('a@notif.dev');

        // 1. Real events (account creation + schedule generation) produced real DB notifications - no dummy data
        $msgs = $this->titles();
        $this->assertContains('Account created successfully! Welcome to WorkFlow.', $msgs);
        $this->assertContains('Smart schedule generated successfully based on your custom configuration!', $msgs);
        $this->get('/dashboard')->assertOk()
            ->assertDontSee('Shift starts in 30 min')->assertDontSee('Break time reminder')->assertDontSee('Schedule updated')
            ->assertSee('id="notifBtn"', false);

        // 2. Create shift / delete shift -> notifications
        $this->post('/shifts', ['shift_name' => 'Night Run', 'start_time' => '22:00', 'end_time' => '06:00', 'break_minutes' => 30])->assertRedirect();
        $this->assertContains("Shift 'Night Run' created.", $this->titles());
        $shift = Shift::where('user_id', $a->id)->where('shift_name', 'Night Run')->firstOrFail();
        $this->delete("/shifts/{$shift->id}")->assertRedirect();
        $this->assertContains("Shift 'Night Run' deleted.", $this->titles());

        // 3. Client-side events (to-do / work / timer / break) are saved through the API, no duplicates on a double fire
        $this->postJson('/api/notifications', ['title' => 'To-Do added', 'message' => '"Buy milk" was added to your to-do list.'])->assertCreated();
        $this->postJson('/api/notifications', ['title' => 'To-Do added', 'message' => '"Buy milk" was added to your to-do list.'])->assertCreated();
        $this->assertSame(1, AppNotification::where('user_id', $a->id)->where('message', '"Buy milk" was added to your to-do list.')->count());

        // 4. The SAME bell exists on every authenticated page (Dashboard uses its own bell wired to the same module)
        foreach (['/shifts', '/schedules', '/reports', '/calendar', '/notes', '/settings/schedule', '/shifts/create'] as $url) {
            $this->get($url)->assertOk()->assertSee('id="wfBellBtn"', false)->assertSee('id="wfNotifPop"', false);
        }
        $this->get('/shifts/' . Shift::where('user_id', $a->id)->first()->id . '/edit')->assertOk()->assertSee('id="wfBellBtn"', false);

        // 5. Refreshing a page never re-creates notifications
        $before = AppNotification::where('user_id', $a->id)->count();
        $this->get('/shifts');
        $this->get('/shifts');
        $this->assertSame($before, AppNotification::where('user_id', $a->id)->count());

        // 6. Mark one read, then all read - state is stored in the DB
        $first = AppNotification::where('user_id', $a->id)->latest('id')->first();
        $this->assertNull($first->read_at);
        $this->patchJson("/api/notifications/{$first->id}/read")->assertOk();
        $this->assertNotNull($first->fresh()->read_at);
        $this->patchJson('/api/notifications/read-all')->assertOk();
        $this->assertSame(0, AppNotification::where('user_id', $a->id)->whereNull('read_at')->count());
        $this->assertSame(0, $this->getJson('/api/notifications')->json('unread_count'));

        // 7. Dismiss one -> gone forever, also after refresh / navigation
        $victim = AppNotification::where('user_id', $a->id)->latest('id')->first();
        $this->deleteJson("/api/notifications/{$victim->id}")->assertOk();
        $this->assertDatabaseMissing('app_notifications', ['id' => $victim->id]);
        $this->get('/shifts');
        $this->get('/dashboard');
        $this->assertNotContains($victim->message, array_column($this->getJson('/api/notifications')->json('notifications'), 'message') ?: []);
        $this->assertDatabaseMissing('app_notifications', ['id' => $victim->id]);

        // 8. Isolation: user B sees nothing of A and cannot touch A's rows
        $a1 = AppNotification::where('user_id', $a->id)->first();
        $this->post('/logout');
        $b = $this->makeUser('b@notif.dev');
        foreach ($this->titles() as $m) {
            $this->assertNotContains($m, ["Shift 'Night Run' created.", '"Buy milk" was added to your to-do list.']);
        }
        $this->patchJson("/api/notifications/{$a1->id}/read")->assertForbidden();
        $this->deleteJson("/api/notifications/{$a1->id}")->assertForbidden();
        $this->assertDatabaseHas('app_notifications', ['id' => $a1->id]);

        // 9. Clear all -> permanent
        $this->deleteJson('/api/notifications')->assertOk();
        $this->assertSame(0, AppNotification::where('user_id', $b->id)->count());
        $this->get('/shifts'); $this->get('/reports');
        $this->assertSame(0, AppNotification::where('user_id', $b->id)->count());
        $this->assertGreaterThan(0, AppNotification::where('user_id', $a->id)->count(), "A's notifications are untouched");
    }

    public function test_guests_cannot_use_notification_api(): void
    {
        $this->getJson('/api/notifications')->assertUnauthorized();
        $this->postJson('/api/notifications', ['title' => 'x', 'message' => 'y'])->assertUnauthorized();
        $this->deleteJson('/api/notifications')->assertUnauthorized();
    }
}
