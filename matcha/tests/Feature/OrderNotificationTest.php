<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_sends_new_order_notification_to_pemilik_and_superadmin(): void
    {
        $buyer = User::create([
            'name' => 'Pembeli Test',
            'username' => 'pembelitest',
            'email' => 'pembeli@example.com',
            'password' => 'secret',
            'role' => 'user',
        ]);

        $superadmin = User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin1',
            'email' => 'superadmin@example.com',
            'password' => 'secret',
            'role' => 'superadmin',
        ]);

        $pemilik = User::create([
            'name' => 'Pemilik Toko',
            'username' => 'pemilik1',
            'email' => 'pemilik@example.com',
            'password' => 'secret',
            'role' => 'pemilik',
        ]);

        $admin = User::create([
            'name' => 'Admin Toko',
            'username' => 'admin1',
            'email' => 'admin@example.com',
            'password' => 'secret',
            'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Matcha',
            'slug' => 'matcha',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'description' => 'Minuman matcha',
            'price' => 18000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $response = $this
            ->actingAs($buyer)
            ->withSession([
                'cart' => [
                    $product->id => [
                        'name' => $product->name,
                        'quantity' => 2,
                        'price' => 18000,
                        'image' => null,
                    ],
                ],
            ])
            ->post(route('cart.process-checkout'), [
                'payment_method' => 'transfer',
                'delivery_type' => 'pickup',
                'payment_proof' => UploadedFile::fake()->image('payment-proof.jpg'),
            ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('notifications', [
            'user_id' => $superadmin->id,
            'title' => 'Pesanan Baru!',
            'type' => 'order',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $pemilik->id,
            'title' => 'Pesanan Baru!',
            'type' => 'order',
        ]);

        $this->assertDatabaseMissing('notifications', [
            'user_id' => $admin->id,
            'title' => 'Pesanan Baru!',
            'type' => 'order',
        ]);

        $notification = Notification::where('user_id', $superadmin->id)->latest()->first();

        $this->assertNotNull($notification);
        $this->assertStringContainsString('Pembeli Test', $notification->message);
        $this->assertStringContainsString('Matcha Latte (x2)', $notification->message);
    }
}
