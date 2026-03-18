<?php

namespace App\Http\Controllers;

use App\Models\CmsGroups;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\VerifyUserMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function loginuser(Request $request)
    {
        $validations = Validator::make($request->all(), [
            'user_name' => 'required|string',
            'password' => 'required|string|min:8',
        ], [
            'user_name.required' => 'Username is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
        ]);

        if ($validations->fails()) {
            return redirect()->route('login')
                ->withErrors($validations)
                ->withInput($request->only('user_name'));
        }

        $user = User::where('username', $request->user_name)->first();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['login_failed' => 'User does not exist.'])
                ->withInput($request->only('user_name'));
        }

        if ($user->status !== 'Active') {
            return redirect()->route('login')
                ->withErrors(['login_failed' => 'Your account is not active.'])
                ->withInput($request->only('user_name'));
        }

        if (Auth::attempt(['username' => $request->user_name, 'password' => $request->password])) {
            $user->update(['logged' => now()]);
            session(['auto_logout_time' => now()->addMinutes(5)]);

            return redirect()->intended(route('home'))->with('success', 'Login successful');
        }

        return redirect()->route('login')
            ->withErrors(['login_failed' => 'Invalid credentials.'])
            ->withInput($request->only('user_name'));
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'You have been logged out.');
    }

    public function index()
    {
        $cmsusers = User::with('groups')->get();
        return view('auth.users',[
            'cmsusers' => $cmsusers
        ]);
    }

    public function create(){
        $cmsgroups = CmsGroups::all();
        return view('auth.adduser',[
            'cmsgroups' => $cmsgroups
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'groups' => 'required|array',
            'groups.*' => 'integer', 
            'situation' => 'required|in:Inactive,Temporary,Waiting for Verification,Waiting for Activation,Active',
        ]);

        $user = new User();
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->status = 'Waiting for Verification';
        $user->token = Str::random(60);

        $user->save();

        $user->groups()->sync($request->input('groups'));

        $verificationUrl = route('verify.email', ['token' => $user->token]);

        Mail::to($user->email)->send(new VerifyUserMail($user, $verificationUrl));

        return redirect()->route('cmsuser_index')->with('success', 'User added successfully! Verification email sent.');
    }

    public function edit($id)
    {
        $user = User::with('groups')->findOrFail($id);
        $groups = CmsGroups::all();
        return view('auth.edituser', compact('user', 'groups'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
    
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
            'c_password' => 'nullable|same:password',
            'groups' => 'required|array',
            'groups.*' => 'exists:cms_groups,id',
            'situation' => 'required|in:Active,Inactive,Temporary,Waiting for Verification,Waiting for Activation',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        // Update user data
        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'status' => $request->situation,
        ]);
    
        // If password is filled, update the password
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }
    
        // Sync user groups
        $user->groups()->sync($request->groups);
    
        return redirect()->route('cmsuser_index')->with('success', 'User updated successfully!');
    }
    

    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $users->delete();  
        return redirect()->route('cmsuser_index')->with('success', 'User deleted successfully.');
    }

    public function deleteMultiple(Request $request)
    {
        $users = $request->input('users_ids');
   
        if (!empty($users)) {     
            User::whereIn('id', $users)->delete();
            return redirect()->back()->with('error', 'Selected Users are deleted successfully.');
        }
   
        return redirect()->back()->with('error', 'No User are selected for deletion.');
    }

    public function verifyEmail($token)
    {
        $user = User::where('token', $token)->firstOrFail();

        $user->update([
            'status' => 'Waiting for Activation',
            'token' => null,
        ]);

        return redirect()->route('login')->with('success', 'Email verified successfully. Your account is waiting for activation.');
    }

}