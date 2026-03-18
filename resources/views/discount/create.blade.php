@extends('layouts.adminmenu')


@section('content')

<x-navigation title="{{ __('messages.discount_codes') }}" backLink="{{ route(name: 'discount_index') }}" titleimage="/images/return.png"
        button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

        <form action="{{ route('discount_store') }}" method="POST">
            @csrf
       
            <div class="grid grid-cols-1 gap-6 px-6 py-10 bg-white rounded-lg shadow-lg">
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.code') }}</label>
                    <input 
                    type="text" 
                    name="code" 
                    id="BookingDiscountCode" 
                    value="{{ $newCode }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                    autocomplete="off"
                    maxlength="15"
                    >
                    @error('code')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.discount') }}</label>
                    <input type="number" name="discount" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    @error('discount')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.reservation') }}</label>
                    <input type="text" name="reservation" value="-" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.name') }}</label>
                    <input type="text" name="name" value="-" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.surname') }}</label>
                    <input type="text" name="surname" value="-" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>

                <div class="flex justify-end mt-3">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-10 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                        <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                        <span>{{ __('messages.save') }}</span>
                    </button>
                </div>
            </div>
           
            
        </form>
       
    
          <script>
              const input = document.getElementById('BookingDiscountCode');
              const errorMessage = document.createElement('div');
              errorMessage.classList.add('text-sm', 'font-semibold', 'text-red-600');
              errorMessage.style.display = 'none';
              input.parentNode.appendChild(errorMessage);
            
              function formatAndValidate() {
                let val = input.value.toUpperCase();
            
                // Allow only G, R, I, E, 9, digits, and dashes
                val = val.replace(/[^GRIE09\d-]/g, '');
            
                // Remove dashes for reformatting
                val = val.replace(/-/g, '');
            
                // Limit length max 12 (4 prefix + 8 digits)
                if (val.length > 12) {
                  val = val.slice(0, 12);
                }
            
                const prefix = val.slice(0, 4);
            
                if (prefix !== 'GRI9' && prefix !== 'GRE9') {
                  errorMessage.textContent = 'Code must start with GRI9 or GRE9';
                  errorMessage.style.display = 'block';
                  input.classList.add('border-red-500');
                  input.classList.remove('border-green-500');
                  input.value = val;
                  return;
                } else {
                  errorMessage.style.display = 'none';
                  input.classList.remove('border-red-500');
                }
            
                let rest = val.slice(4).replace(/\D/g, '');
            
                // Force 6th digit to '1' if it exists
                if (rest.length >= 6 && rest.charAt(5) !== '1') {
                  rest = rest.substring(0, 5) + '1' + rest.substring(6);
                }
            
                // Limit rest to 8 digits max
                if (rest.length > 8) {
                  rest = rest.slice(0, 8);
                }
            
                // Format with dashes: 5 digits, dash, '1', dash, last 2 digits
                let formatted = prefix;
            
                if (rest.length > 0) formatted += rest.substring(0, 5);      // first 5 digits
                if (rest.length > 5) formatted += '-' + rest.charAt(5);      // 6th digit (forced 1)
                if (rest.length > 6) formatted += '-' + rest.substring(6, 8); // last 2 digits
            
                input.value = formatted;
            
                // Validation regex pattern
                const pattern = /^(GRI9|GRE9)\d{5}-1-\d{2}$/;
            
                if (pattern.test(formatted)) {
                  errorMessage.style.display = 'none';
                  input.classList.remove('border-red-500');
                  input.classList.add('border-green-500');
                } else {
                  errorMessage.textContent = 'Invalid code format';
                  errorMessage.style.display = 'block';
                  input.classList.remove('border-green-500');
                  input.classList.add('border-red-500');
                }
              }
            
              input.addEventListener('input', formatAndValidate);
              window.addEventListener('DOMContentLoaded', formatAndValidate);
            </script>
    
@endsection
