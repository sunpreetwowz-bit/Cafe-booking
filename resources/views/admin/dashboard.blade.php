@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-sub">Welcome back — here's how Mithi Melody is doing today.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat stat-accent-gold">
            <label><span class="stat-icon">₹</span> Today's Revenue</label>
            <strong>{{ format_inr($stats['today_revenue']) }}</strong>
        </div>
        <div class="stat stat-accent-espresso">
            <label><span class="stat-icon">◈</span> Total Revenue</label>
            <strong>{{ format_inr($stats['total_revenue']) }}</strong>
        </div>
        <div class="stat stat-accent-sage">
            <label><span class="stat-icon">📦</span> Today's Orders</label>
            <strong>{{ $stats['today_orders'] }}</strong>
        </div>
        <div class="stat stat-accent-gold">
            <label><span class="stat-icon">📋</span> Total Orders</label>
            <strong>{{ $stats['total_orders'] }}</strong>
        </div>
        <div class="stat stat-accent-espresso">
            <label><span class="stat-icon">☕</span> Products</label>
            <strong>{{ $stats['total_products'] }}</strong>
        </div>
        <div class="stat stat-accent-sage">
            <label><span class="stat-icon">☰</span> Categories</label>
            <strong>{{ $stats['total_categories'] }}</strong>
        </div>
        <div class="stat stat-accent-burgundy">
            <label><span class="stat-icon">👥</span> Customers</label>
            <strong>{{ $stats['total_customers'] }}</strong>
        </div>
        <div class="stat stat-accent-burgundy">
            <label><span class="stat-icon">📅</span> Pending Reservations</label>
            <strong>{{ $stats['pending_reservations'] }}</strong>
        </div>
        <div class="stat stat-accent-gold">
            <label><span class="stat-icon">🎁</span> Active Coupons</label>
            <strong>{{ $stats['active_coupons'] }}</strong>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Quick Actions</h2>
        <div class="quick-actions">
            <a href="/admin/products/create" class="quick-action">
                <span class="quick-action-icon">+</span> Add Product
            </a>
            <a href="/admin/categories/create" class="quick-action">
                <span class="quick-action-icon">☰</span> Add Category
            </a>
            <a href="/admin/coupons/create" class="quick-action">
                <span class="quick-action-icon">🎁</span> Add Coupon
            </a>
            <a href="/admin/reservations" class="quick-action">
                <span class="quick-action-icon">📅</span> View Reservations
            </a>
            <a href="/admin/orders" class="quick-action">
                <span class="quick-action-icon">📦</span> View Orders
            </a>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Recent Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->user->name ?? 'Guest' }}</td>
                        <td><span class="badge">{{ $order->status->value ?? $order->status }}</span></td>
                        <td>{{ format_inr($order->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-state">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
