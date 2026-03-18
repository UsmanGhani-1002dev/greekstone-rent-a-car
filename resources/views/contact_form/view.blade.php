@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.communications') }}: {{ $contacts->created_at }}" backLink="{{ route('contact_index') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="{{ __('messages.storage') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">

        <div>
            <label for="createdat" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.date') }}</label>
            <input type="text" id="DisplayContactCreated" value="{{ $contacts->created_at->format('d.m.Y,H:i') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-context-menu" readonly>
        </div>

        <div>
            <label for="created_ip" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.ip_address') }}</label>
            <input type="text" id="DisplayContactCreatedIp" value="{{ $contacts->created_ip }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>
        </div>

        <div>
            <label for="recipient_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.recipient_email') }}</label>
            <input type="text" id="DisplayContactRecipientEmail" value="{{ $contacts->recipient_email }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>      
        </div>

        <div>
            <label for="sender_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.sender_email') }}</label>
            <input type="text" id="DisplayContactSenderEmail" value="{{ $contacts->sender_email }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>           
        </div>
    
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name') }}</label>
            <input type="text" id="DisplayContactName" value="{{ $contacts->name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>        
        </div>  

        <div>
            <label for="surname" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.surname') }}</label>
            <input type="text" id="DisplayContactSurname" value="{{ $contacts->surname }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.address') }}</label>
            <input type="text" id="DisplayContactAddress" value="{{ $contacts->address }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="town" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.city') }}</label>
            <input type="text" id="DisplayContactTown" value="{{ $contacts->town }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.postal_code') }}</label>
            <input type="text" id="DisplayContactZip" value="{{ $contacts->zip }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.phone') }}</label>
            <input type="text" id="DisplayContactPhone" value="{{ $contacts->phone }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <!--<div>-->
        <!--    <label for="fax" class="block text-sm font-medium text-gray-700 mb-1">FAX</label>-->
        <!--    <input type="text" id="DisplayContactFax" value="{{ $contacts->fax }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  -->
        <!--</div>-->

        <div>
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subject') }}</label>
            <input type="text" id="DisplayContactSubject" value="{{ $contacts->subject }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly>  
        </div>

        <div>
            <label for="DisplayContactMessage" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.message') }}</label>
            <textarea id="DisplayContactMessage" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm bg-gray-100 cursor-context-menu" readonly >{{ $contacts->message }}</textarea>  
        </div>        

        <div class="flex justify-end">
            <div class="bg-gray-100 shadow-sm rounded-md border w-24 p-2 flex items-center justify-center">
                <a href="{{ route('delete_contact', $contacts->id) }}" onclick="return confirm('Are you sure you want to delete this Contact?')" class="flex items-center justify-center">
                    <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="h-4 w-4 mr-1">
                    <span>{{ __('messages.delete') }}</span>
                </a>  
            </div>
        </div>
                    
    </div>
    
@endsection