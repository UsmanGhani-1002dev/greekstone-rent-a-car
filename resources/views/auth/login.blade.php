@extends('layouts.app')

@section('content')

    @if(Auth::check())
        {{-- User is already logged in --}}
        <div class="flex justify-center items-center py-24 bg-gray-100 px-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
                <div class="flex flex-col items-center text-center">
                    <!-- Avatar Placeholder (Optional) -->
                    <div class="w-20 h-20 bg-primary-500 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-md">
                        {{ strtoupper(substr(Auth::user()->username ?? Auth::user()->name, 0, 1)) }}
                    </div>

                    <h1 class="text-2xl font-bold text-primary-500 font-lato mb-2">
                        {{ __('messages.welcome_login') }}
                    </h1>
                    <p class="text-gray-600 mb-6">{{ __('messages.already_logged_in') }}</p>

                    <div class="w-full text-left space-y-4 text-sm text-gray-700 font-lato">
                        <div class="flex justify-between border-b pb-2">
                            <span class="font-semibold">{{ __('messages.user_name') }}:</span>
                            <span>{{ Auth::user()->username ?? Auth::user()->name }}</span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span class="font-semibold">{{ __('messages.login_email') }}:</span>
                            <span>{{ Auth::user()->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold">{{ __('messages.logged_in_on') }}:</span>
                            <span>
                                {{ Auth::user()->logged ? \Carbon\Carbon::parse(Auth::user()->logged)->format('d M Y, h:i A') : '-' }}
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="mt-8 w-full">
                        @csrf
                        <button class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-lg shadow-sm transition">
                            {{ __('messages.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>


    @else
        <div class="flex justify-center items-center py-20">
            <div class="w-full max-w-md">
                <div class="bg-white shadow-lg rounded-lg p-8">
                    <h1 class="text-2xl font-semibold mb-6">{{ __('messages.login') }}</h1>
                    <form action="{{ route('login') }}" method="post">
                        @csrf
                        <div class="mb-4">
                            <label for="user_name" class="block text-sm font-medium mb-2">{{ __('messages.username') }}*</label>
                            <input type="text" name="user_name" id="user_name" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="John Doe" value="{{ old('user_name') }}">
                            @error('user_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium mb-2">{{ __('messages.password') }}*</label>
                            <input type="password" name="password" id="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter Password">
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
    
                        @if($errors->has('login_failed'))
                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('login_failed') }}</p>
                        @endif
    
                        <button class="w-full bg-primary-500 text-white py-2 rounded-lg hover:bg-primary-600 transition-colors mt-4">{{ __('messages.login_button') }}</button>
                    </form>                
                </div>
            </div>
        </div>
     @endif
@endsection