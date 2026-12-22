<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use ReflectionMethod;
use RuntimeException;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_command_verifies_the_account_and_preserves_the_primary_role(): void
    {
        $password = bin2hex(random_bytes(12));
        foreach ([false, true] as $super) {
            $email = ($super ? 'super' : 'admin').'@example.test';
            $this->artisan('admin:create', ['email' => $email, 'name' => 'Quản trị', '--super' => $super])
                ->expectsQuestion('Mật khẩu quản trị viên', $password)->assertSuccessful();
            $user = User::where('email', $email)->sole();
            $this->assertTrue(Hash::check($password, $user->password));
            $this->assertTrue($user->hasVerifiedEmail());
            $this->assertTrue($user->isAdmin());
            $this->assertSame($super, $user->roles()->where('slug', 'super_admin')->exists());
            $this->actingAs($user)->get(route('admin.dashboard'))->assertOk();
        }
    }

    public function test_each_registered_controller_action_is_public_and_route_names_are_unique(): void
    {
        $names = [];
        foreach (Route::getRoutes() as $route) {
            if ($route->getName() !== null) {
                $this->assertArrayNotHasKey($route->getName(), $names, $route->uri());
                $names[$route->getName()] = true;
            }
            if ($class = $route->getControllerClass()) {
                $method = str_contains($route->getActionName(), '@') ? $route->getActionMethod() : '__invoke';
                $this->assertTrue((new ReflectionMethod($class, $method))->isPublic(), $route->getActionName());
            }
        }
    }

    public function test_demo_seeder_stops_before_modifying_an_existing_database(): void
    {
        $user = User::factory()->create();
        try {
            app(DatabaseSeeder::class)->run();
            $this->fail('Expected the demo seeder to reject existing data.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('users', $exception->getMessage());
        }
        $this->assertModelExists($user);
        $this->assertDatabaseCount('users', 1);
    }
}
