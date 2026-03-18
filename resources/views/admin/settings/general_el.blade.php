@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.settings') }} : {{ __('messages.general_el') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="Classification" />

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

        <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
        
            <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
                <!-- Site Name -->
                <div class="flex items-center">
                    <label for="site_name" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.site_name') }}</label>
                    <input type="text" id="site_name" name="site_name" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('site_name') }}">
                </div>
        
                <!-- Copyright -->
                <div class="flex items-center">
                    <label for="copyright" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.copyright') }}</label>
                    <input type="text" id="copyright" name="copyright" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('copyright') }}">
                </div>
        
                <!-- Company -->
                <div class="flex items-center">
                    <label for="company" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.company') }}</label>
                    <input type="text" id="company" name="company" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('company') }}">
                </div>
        
                <!-- Address -->
                <div class="flex items-center">
                    <label for="address" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.address') }}</label>
                    <input type="text" id="address" name="address" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('address') }}">
                </div>
        
                <!-- City -->
                <div class="flex items-center">
                    <label for="city" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.city') }}</label>
                    <input type="text" id="city" name="city" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('city') }}">
                </div>
        
                <!-- Email (public) -->
                <div class="flex items-center">
                    <label for="email_public" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.email_public') }}</label>
                    <input type="email" id="email_public" name="email_public" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('email_public') }}">
                </div>
        
                <!-- Signature -->
                <div class="flex items-center">
                    <label for="signature" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.signature') }}</label>
                    <textarea id="signature" name="signature" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ get_setting('signature') }}</textarea>
                </div>
        
                <!-- Notes -->
                <div class="flex items-center">
                    <label for="notes" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.notes') }}</label>
                    <textarea id="notes" name="notes" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ get_setting('notes') }}</textarea>
                </div>
        
                <!-- Meta Description -->
                <div class="flex items-center">
                    <label for="meta_description" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.meta_description') }}</label>
                    <textarea id="meta_description" name="meta_description" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ get_setting('meta_description') }}</textarea>
                </div>
        
                <!-- Meta Keywords -->
                <div class="flex items-center">
                    <label for="meta_keywords" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.meta_keywords') }}</label>
                    <textarea id="meta_keywords" name="meta_keywords" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ get_setting('meta_keywords') }}</textarea>
                </div>
        
                <!-- Telephone Orders -->
                <div class="flex items-center">
                    <label for="telephone_orders" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.telephone') }}</label>
                    <input type="text" id="telephone_orders" name="telephone_orders" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('telephone_orders') }}">
                </div>
        
                <!-- Logo Image -->
                <div class="flex items-center">
                    <label for="logo_image" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.logo_image') }}</label>
                    <input type="file" id="logo_image" name="logo_image" class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                @if(get_setting('logo_image'))
                <div class="flex items-center">
                    <span class="w-1/4 text-sm font-semibold text-gray-700 mr-4"></span>
                    <table class="w-full border-collapse border border-gray-300 text-sm mb-4">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="border border-gray-300 px-4 py-2" style="width: 5%">#</th>
                                <th class="border border-gray-300 px-4 py-2" style="width: 20%">{{ __('messages.picture') }}</th>
                                <th class="border border-gray-300 px-4 py-2">{{ __('messages.information') }}</th>
                                <th class="border border-gray-300 px-4 py-2 text-center" style="width: 10%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">1</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <img src="{{ asset('storage/' . get_setting('logo_image')) }}" alt="Logo" class="h-auto w-full max-w-[150px]">
                                </td>
                                <td class="border border-gray-300 px-4 py-2 align-top">
                                    <strong>{{ get_setting('logo_image_original') }}</strong><br>
                                    image/{{ pathinfo(get_setting('logo_image'), PATHINFO_EXTENSION) }}<br>
                                    {{ number_format(filesize(storage_path('app/public/' . get_setting('logo_image'))) / 1024, 2) }} KB<br>
                                    {{ getimagesize(storage_path('app/public/' . get_setting('logo_image')))[0] }}x{{ getimagesize(storage_path('app/public/' . get_setting('logo_image')))[1] }}<br>
                                    {{ \Carbon\Carbon::createFromTimestamp(filemtime(storage_path('app/public/' . get_setting('logo_image'))))->format('Y-m-d H:i:s') }}
                                </td>                                
                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    <a href="javascript:void(0);" id="delete-logo" class="text-red-500 hover:text-red-700">
                                        <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="mr-1" />
                                    </a>
                                </td>
                                
                                <script>
                                    document.getElementById('delete-logo').addEventListener('click', function(e) {
                                        e.preventDefault();
                                
                                        if (confirm('Are you sure you want to delete the logo?')) {
                                            fetch('{{ route('settings.logo.delete') }}', {
                                                method: 'DELETE',
                                                headers: {
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'Content-Type': 'application/json',
                                                }
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {
                                                    alert(data.success);
                                                    
                                                    location.reload(); 
                                                }
                                            })
                                            .catch(error => console.error('Error:', error));
                                        }
                                    });
                                </script>                                                              
                            </tr>
                        </tbody>
                    </table>
                </div>
                @endif

        
                <!-- Logo Width -->
                <div class="flex items-center">
                    <label for="logo_width" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.logo_width') }}</label>
                    <input type="number" id="logo_width" name="logo_width" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('logo_width') }}">
                </div>
        
                <!-- Footer Title About Us -->
                <div class="flex items-center">
                    <label for="footer_title_about_us" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.footer_title_about') }}</label>
                    <input type="text" id="footer_title_about_us" name="footer_title_about_us" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('footer_title_about_us') }}">
                </div>
        
                <!-- Footer Title Sitemap -->
                <div class="flex items-center">
                    <label for="footer_title_sitemap" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.footer_title_sitemap') }}</label>
                    <input type="text" id="footer_title_sitemap" name="footer_title_sitemap" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('footer_title_sitemap') }}">
                </div>
        
                <!-- Facebook URL -->
                <div class="flex items-center">
                    <label for="facebook_url" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.facebook_url') }}</label>
                    <input type="text" id="facebook_url" name="facebook_url" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('facebook_url') }}">
                </div>
        
                <!-- Twitter URL -->
                <div class="flex items-center">
                    <label for="twitter_url" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.twitter_url') }}</label>
                    <input type="text" id="twitter_url" name="twitter_url" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('twitter_url') }}">
                </div>
        
                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
                        {{ __('messages.save_settings') }}
                    </button>
                </div>
            </div>
        </form>        
@endsection
