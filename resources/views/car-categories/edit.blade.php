@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.edit_category') }}: {{ $category->name }}" backLink="{{ route('car_category') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="{{ __('save_return') }}" />


<form action="{{ route('update_category', $category->id) }}" method="POST">
    @csrf
    @method("PATCH")
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name') }}</label>
            <input type="text" id="name" name="name" value="{{$category->name}}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('name')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
                @enderror
        </div>

        <div>
            <label for="credit_card_discount" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.credit card % discount') }}</label>
            <input type="number" step="0.01" id="credit_card_discount" name="credit_card_discount" value="{{$category->credit_card_discount}}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('credit_card_discount')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
                @enderror
        </div>

        <div>
            <label for="cash_discount" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.discount % cash') }}</label>
            <input type="number" step="0.01" id="cash_discount" name="cash_discount" value="{{$category->cash_discount}}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('cash_discount')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
                @enderror
        </div>

       <!-- Stop Sales Section -->
        <div class="col-span-1 md:col-span-2 border-t pt-4">
            <h3 class="text-lg font-semibold mb-2">{{ __('messages.stop_sales_dates') }}</h3>
            <button type="button" id="addDate" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                + {{ __('messages.add_stop_sales_date') }}
            </button>
        
            <!-- Date Picker Form -->
            <div id="datePickerContainer" class="mt-4 p-4 bg-gray-50 border rounded-lg shadow-inner hidden">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="startDate" class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.from_date') }}</label>
                        <input type="date" id="startDate" class="w-full px-3 py-2 border rounded shadow-sm focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="endDate" class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.to_date') }}</label>
                        <input type="date" id="endDate" class="w-full px-3 py-2 border rounded shadow-sm focus:border-indigo-500">
                    </div>
                </div>
                <div class="mt-4 text-right">
                    <button type="button" id="confirmDate" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                        {{ __('messages.add_date_range') }}
                    </button>
                </div>
            </div>
        
            <!-- Added Ranges -->
            <div id="dateRangesContainer" class="mt-4 space-y-2">
                @if (!empty($category->stopSales))
                    @foreach($category->stopSales as $range)
                        <div class="flex items-center gap-2 bg-white p-2 rounded shadow border date-range-row">
                            <div class="flex gap-2 w-full">
                                <input type="date" name="stop_sales_from[]" class="stop-from border px-3 py-2 rounded w-full"
                                    value="{{ \Carbon\Carbon::parse($range->stop_sales_from)->format('Y-m-d') }}">
                                <input type="date" name="stop_sales_to[]" class="stop-to border px-3 py-2 rounded w-full"
                                    value="{{ \Carbon\Carbon::parse($range->stop_sales_to)->format('Y-m-d') }}">
                            </div>
                            <button type="button" class="p-4 remove-range"><img src="{{ asset('/images/trash.png') }}"></button>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>


        <div class="col-span-1 md:col-span-2 flex justify-end space-x-4">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-3 h-12 rounded-md hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-5 w-5 mr-2">
                <span>{{ __('messages.update') }}</span>
            </button>

            <div class="bg-red-600 text-white shadow-sm rounded-md border w-28 h-12 px-8 flex items-center justify-center hover:bg-red-700 transition duration-300">
                <a href="{{ route('delete_category', $category->id) }}" onclick="return confirm('Are you sure you want to delete this Category?')" class="flex items-center justify-center">
                    <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="h-4 w-4 mr-1" style="filter: invert(1);">
                    <span>{{ __('messages.delete') }}</span>
                </a>
            </div>
        </div>
    </div>
</form>

<script>
    document.getElementById('addDate').addEventListener('click', () => {
  document.getElementById('datePickerContainer').classList.remove('hidden');
});

document.getElementById('confirmDate').addEventListener('click', () => {
  const from = document.getElementById('startDate').value;
  const to = document.getElementById('endDate').value;

  if (from && to && from <= to) {
    const container = document.getElementById('dateRangesContainer');

    const html = `
      <div class="flex items-center gap-2 bg-white p-2 rounded shadow border date-range-row">
        <div class="flex gap-2 w-full">
          <input type="date" name="stop_sales_from[]" class="stop-from border px-3 py-2 rounded w-full" value="${from}">
          <input type="date" name="stop_sales_to[]" class="stop-to border px-3 py-2 rounded w-full" value="${to}">
        </div>
        <button type="button" class="p-4 remove-range"><img src="{{ asset('images/trash.png') }}"></button>
      </div>
    `;
    container.insertAdjacentHTML('beforeend', html);

    document.getElementById('startDate').value = '';
    document.getElementById('endDate').value = '';
    document.getElementById('datePickerContainer').classList.add('hidden');
  } else {
    alert("Please select valid From and To dates.");
  }
});

document.addEventListener('click', (e) => {
  const removeBtn = e.target.closest('.remove-range');
  if (removeBtn) {
    removeBtn.closest('.date-range-row').remove();
  }
});
</script>



@endsection