<?php

namespace App\Http\Controllers;

use App\Enums\RewardType;
use App\Enums\UserRole;
use App\Models\RewardTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * LOGIN / REGISTER / PROFILE
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect('/admin');
            }

            return redirect('/');
        }

        return back()->with('error', 'Wrong email or password.')->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => UserRole::Customer,
            'phone' => $data['phone'] ?? null,
        ]);

        RewardTransaction::create([
            'user_id' => $user->id,
            'points' => 50,
            'type' => RewardType::Bonus,
            'description' => 'Welcome bonus',
        ]);
        $user->update(['reward_points' => 50]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Welcome to Mithi Melody!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /** Profile edit form */
    public function profile()
    {
        return view('profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|confirmed',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect('/profile')->with('success', 'Profile updated!');
    }

    /** Order history page */
    public function orders()
    {
        $orders = Auth::user()->orders()->with('items.product')->latest()->get();

        return view('profile-orders', compact('orders'));
    }

    /** Reward points page */
    public function rewards()
    {
        $user = Auth::user();
        $transactions = $user->rewardTransactions()->latest()->get();

        return view('profile-rewards', compact('user', 'transactions'));
    }

    public function redeemPoints(Request $request)
    {
        $request->validate(['points' => 'required|integer|min:10']);

        $user = Auth::user();
        $points = (int) $request->points;

        if ($points > $user->reward_points) {
            return redirect('/profile/rewards')->with('error', 'Not enough points.');
        }

        RewardTransaction::create([
            'user_id' => $user->id,
            'points' => -$points,
            'type' => RewardType::Redeemed,
            'description' => 'Redeemed for café credit',
        ]);
        $user->decrement('reward_points', $points);

        return redirect('/profile/rewards')->with('success', 'Points redeemed!');
    }
}
