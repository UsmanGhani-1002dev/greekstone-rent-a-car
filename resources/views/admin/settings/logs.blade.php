@extends('layouts.adminmenu')

@section('full_content')
<style>
    .highlight {
        background-color: yellow;
        font-weight: bold;
    }
</style>

<x-navigation title="{{ __('messages.system_logs') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="Classification" />

<div class="mx-auto bg-white mt-6">
    <!-- Filter Form -->
    <form method="GET" class="flex gap-4 mb-6 justify-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search logs..."
            class="border px-3 py-2 rounded-md shadow-sm w-full md:w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <select name="type" class="border px-3 py-2 rounded-md shadow-sm w-full md:w-1/5">
            <option value="">{{ __('messages.all_types') }}</option>
            <option value="INFO" {{ request('type') == 'INFO' ? 'selected' : '' }}>{{ __('messages.info') }}</option>
            <option value="ERROR" {{ request('type') == 'ERROR' ? 'selected' : '' }}>{{ __('messages.error') }}</option>
            <option value="WARNING" {{ request('type') == 'WARNING' ? 'selected' : '' }}>{{ __('messages.warning') }}</option>
        </select>

        <input type="text" name="date" value="{{ request('date') }}" placeholder="e.g. 2025-04-18"
            class="border px-3 py-2 rounded-md shadow-sm w-full md:w-1/4">

        <button type="submit" class="bg-[#1F2937] text-white px-4 py-2 rounded-md hover:bg-blue-700">{{ __('messages.filter') }}</button>
    </form>

    <!-- Logs Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-700 border border-gray-300 rounded">
            <thead class="bg-gray-200 text-gray-800">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">{{ __('messages.date') }}</th>
                    <th class="px-4 py-2 border">{{ __('messages.type') }}</th>
                    <th class="px-4 py-2 border">{{ __('messages.message') }}</th>
                    <th class="px-4 py-2 border">{{ __('messages.actions') }}</th> <!-- New column -->
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="border-b hover:bg-gray-50 transition duration-150">
                        <td class="px-4 py-2 border">{{ $log['index'] }}</td>
                        <td class="px-4 py-2 border">{{ $log['date'] }}</td>
                        <td class="px-4 py-2 border font-semibold text-{{ $log['type'] === 'ERROR' ? 'red-600' : ($log['type'] === 'WARNING' ? 'yellow-600' : 'green-600') }}">
                            {{ $log['type'] }}
                        </td>
                        <td class="px-4 py-2 border">
                            {!! request('search') 
                                ? str_ireplace(request('search'), "<span class='highlight'>" . request('search') . "</span>", e($log['message']))
                                : e($log['message']) !!}
                        </td>
                        <td class="px-4 py-2 border text-center">
                            <form method="POST" action="{{ route('admin.setting.logs.deleteLine') }}" onsubmit="return confirm('Are you sure you want to delete this log entry?')">
                                @csrf
                                <input type="hidden" name="index" value="{{ $log['index'] }}">
                                <button type="submit" class="text-red-600 hover:underline">
                                    <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="inline-block mr-1" style="width: 16px; height: 16px;">
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-4 text-gray-500">No logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $logs->links('pagination::tailwind') }}
    </div>
</div>
@endsection
