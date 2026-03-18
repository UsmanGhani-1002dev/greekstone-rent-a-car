@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.payments') }}: {{ $payments->created_at }}" backLink="{{ route('paymentindex') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="Save + Return" />

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">

        <div>
            <label for="createdat" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.booking_id') }}</label>
            <input type="text" id="DisplayPaymentBookingId" value="{{ $payments->booking_id}}" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-context-menu" readonly>
        </div>

        <div>
            <label for="created_ip" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.type') }}</label>
            <input type="text" id="DisplayPaymentType" value="{{ $payments->type }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>
        </div>

        <div>
            <label for="recipient_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.reference') }}</label>
            <input type="text" id="DisplayPaymentReference" value="{{ $payments->reference }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>      
        </div>

        <div>
            <label for="sender_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.method') }}</label>
            <input type="text" id="DisplayPaymentMethod" value="{{ $payments->method }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>           
        </div>
    
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.transaction') }}</label>
            <input type="text" id="DisplayPaymentTransaction" value="{{ $payments->transation ?? '-' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>        
        </div>  

        <div>
            <label for="surname" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.amount') }}</label>
            <input type="text" id="DisplayPaymentAmount" value="{{ $payments->amount }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.currency_code') }}</label>
            <input type="text" id="DisplayPaymentCurrencyCode" value="{{ $payments->currency_code }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="town" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.currency_symbol') }}</label>
            <input type="text" id="DisplayPaymentCurrencySymbol" value="{{ $payments->currency_symbol }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.ip') }}</label>
            <input type="text" id="DisplayPaymentCreatedIp" value="{{ $payments->created_ip }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.creation_time') }}</label>
            <input type="text" id="DisplayPaymentCreated" value="{{ $payments->created_at }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="fax" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.renewal_time') }}</label>
            <input type="text" id="DisplayPaymentUpdated" value="{{ $payments->updated_at }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.control_time') }}</label>
            <input type="text" id="DisplayPaymentValidated" value="{{ $payments->subject }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.confirmation_time') }}</label>
            <input type="text" id="DisplayPaymentConfirmed" value="{{ $payments->confirmed }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.result') }}</label>
            <input type="text" id="DisplayPaymentResult" value="{{ $payments->result }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>
      

        <div>
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
            <input type="text" id="DisplayPaymentStatus" value="{{ $payments->status }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div class="flex justify-end">
            <div class="bg-gray-100 shadow-sm rounded-md border w-24 p-2 flex items-center justify-center">
                <a href="{{ route('delete_payment', $payments->id) }}" onclick="return confirm('Are you sure you want to delete this Contact?')" class="flex items-center justify-center">
                    <img src="{{ asset('images/delete.png') }}" alt="Delete" class="h-4 w-4 mr-1">
                    <span>{{ __('messages.delete') }}</span>
                </a>  
            </div>
        </div>
                    
    </div>
    
@endsection