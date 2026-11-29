<?php

namespace Tests\Feature\Api;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminOrderStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_order_statistics(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-stat@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer-stat@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $this->createOrder($customer, 'ORD-STAT-001', 'pending', 118000);
        $this->createOrder($customer, 'ORD-STAT-002', 'confirmed', 118000);
        $this->createOrder($customer, 'ORD-STAT-003', 'completed', 150000);

        Sanctum::actingAs($admin, ['admin']);

        $response = $this->getJson('/api/v1/admin/order-statistics');

        $response->assertOk()
            ->assertJsonPath('data.total_orders', 3)
            ->assertJsonPath('data.orders_by_status.pending', 1)
            ->assertJsonPath('data.orders_by_status.confirmed', 1)
            ->assertJsonPath('data.orders_by_status.completed', 1)
            ->assertJsonPath('data.completed_revenue', 150000);
    }

    public function test_customer_cannot_access_order_statistics(): void
    {
        $customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer-only@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($customer, ['customer']);

        $this->getJson('/api/v1/admin/order-statistics')
            ->assertForbidden();
    }

    private function createOrder(
        User $customer,
        string $code,
        string $status,
        float $grandTotal
    ): void {
        Order::create([
            'code' => $code,
            'user_id' => $customer->id,
            'shipping_service_id' => null,
            'recipient_name' => 'Pelanggan Test',
            'phone' => '081234567890',
            'address' => 'Purwokerto',
            'shipping_courier' => 'JNE',
            'shipping_service' => 'REG',
            'shipping_eta' => '2-3 hari',
            'subtotal' => 100000,
            'shipping_cost' => 18000,
            'grand_total' => $grandTotal,
            'status' => $status,
            'ordered_at' => now(),
        ]);
    }
}
