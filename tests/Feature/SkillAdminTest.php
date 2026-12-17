<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_logged_in_user_can_add_skill(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/post/skills', ['name' => 'Vue'])
            ->assertRedirect('/post/skills');

        $this->assertDatabaseHas('skills', ['name' => 'Vue']);
    }

    public function test_duplicate_or_empty_skill_name_is_rejected(): void
    {
        Skill::factory()->create(['name' => 'PHP']);

        $this->actingAs($this->admin())
            ->post('/post/skills', ['name' => 'PHP'])
            ->assertSessionHasErrors('name');

        $this->actingAs($this->admin())
            ->post('/post/skills', ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('skills', 1);
    }

    public function test_admin_can_delete_skill(): void
    {
        $skill = Skill::factory()->create();

        $this->actingAs($this->admin())
            ->delete('/post/skills/' . $skill->id)
            ->assertRedirect('/post/skills');

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_non_admin_cannot_delete_skill(): void
    {
        $skill = Skill::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete('/post/skills/' . $skill->id)
            ->assertForbidden();

        $this->assertDatabaseHas('skills', ['id' => $skill->id]);
    }
}
