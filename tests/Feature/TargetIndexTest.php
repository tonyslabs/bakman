<?php

namespace Tests\Feature;

use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TargetIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_targets_with_user_host_and_port(): void
    {
        Target::create(['name' => 'vps-web', 'hostname' => '203.0.113.10', 'ssh_port' => 2222, 'ssh_user' => 'deploy']);

        $this->actingAs(User::factory()->create())
            ->get(route('targets.index'))
            ->assertOk()
            ->assertSee('deploy@203.0.113.10', false)
            ->assertSee(':2222', false)
            ->assertDontSee('$target->hostname', false);
    }
}
