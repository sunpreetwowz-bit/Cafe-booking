<div class="flex flex-wrap justify-center gap-2">
    <a href="/profile" class="profile-tab {{ request()->is('profile') && !request()->is('profile/*') ? 'profile-tab-active' : 'profile-tab-inactive' }}">Profile</a>
    <a href="/profile/orders" class="profile-tab {{ request()->is('profile/orders') ? 'profile-tab-active' : 'profile-tab-inactive' }}">Orders</a>
    <a href="/profile/rewards" class="profile-tab {{ request()->is('profile/rewards') ? 'profile-tab-active' : 'profile-tab-inactive' }}">Rewards</a>
</div>

<form action="/logout" method="POST" class="mt-6 text-center">
    @csrf
    <button type="submit" class="text-sm text-burgundy hover:underline">Logout</button>
</form>
