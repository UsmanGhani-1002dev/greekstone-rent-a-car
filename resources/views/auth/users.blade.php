@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.users') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="{{ route('cmsuser_create') }}"  button2Image="/images/sort_edit.png"  button2Text="{{ __('messages.classification') }}"/>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <form id="deleteMultipleForm" action="{{ route('bulk_delete_cmsuser') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete selected Users?');">
        @csrf
        @method('DELETE')

        <table class="min-w-full table-auto bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">#</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                        {{ __('messages.username') }}
                        <div class="mt-1">
                            <input type="text" id="username" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.email') }}
                        <div class="mt-1">
                            <input type="text" id="useremail" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.group') }}
                        <select id="groups" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                            <option value=""></option>
                            <option value="Site Administrators">{{ __('messages.site_administrators') }}</option>
                            <option value="Site Managers">{{ __('messages.site_managers') }}</option>
                            <option value="Staff">{{ __('messages.staff') }}</option>
                            <option value="Privileged Users">{{ __('messages.privileged_users') }}</option>
                            <option value="Registered Users">{{ __('messages.registered_users') }}</option>
                        </select>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.recording') }}
                        <div class="mt-1">
                            <input type="date" id="loggedin" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-center text-sm font-semibold text-gray-700">{{ __('messages.situation') }}
                        <select id="situationSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                            <option value=""></option>
                            <option value="Active">{{ __('messages.active') }}</option>
                            <option value="Inactive">{{ __('messages.inactive') }}</option>
                            <option value="Temporary">{{ __('messages.temporary') }}</option>
                            <option value="Waiting for Activation">{{ __('messages.waiting_for_activation') }}</option>
                            <option value="Waiting for Verification">{{ __('messages.waiting_for_verification') }}</option>
                        </select>
                    </th>
                    
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        <input type="checkbox" id="selectAll">
                    </th>
                </tr>
            </thead>
            <tbody id="UserTableBody">
                @if ($cmsusers->isNotEmpty())
                    @foreach ($cmsusers as $user)
                        <tr class="border-t border-gray-200 hover:bg-cyan-50">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $user->id }}</div>
                            </td>
                            <td class="px-4 py-3" >
                                <div class="text-sm text-gray-900">{{ $user->username }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $user->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">
                                    @foreach($user->groups as $group)
                                        {{ $group->name }}@if(!$loop->last), @endif
                                    @endforeach
                                </div>
                            </td>   
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($user->logged)->format('d/m/Y, H:m') }}
                                </div>
                            </td>
                                                    
                            <td class="px-4 py-4 ">
                                <div class="text-sm font-semibold py-1
                                    @if($user->status === 'Active')
                                        text-green-600 font-semibold capitalize bg-green-100 text-center rounded-[5px]
                                        @elseif($user->status === 'Temporary')
                                        text-red-500 bg-red-100 text-center rounded-[5px]
                                        @elseif($user->status === 'Inactive')
                                        text-slate-500 bg-slate-100 text-center rounded-[5px]
                                        @elseif($user->status === 'Waiting for Verification')
                                        text-slate-500 bg-slate-100 text-center rounded-[5px]
                                        @elseif($user->status === 'Waiting for Activation')
                                        text-slate-500 bg-slate-100 text-center rounded-[5px]
                                    @endif">
                                    {{ $user->status }}
                                </div>
                            </td>
                            <td class="py-3">
                                <a href="{{ route('edit_cmsuser',$user->id) }}" title="Edit">
                                    <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="py-3">
                                <a href="{{ route('delete_cmsuser', $user->id) }}" onclick="return confirm('Are you sure you want to delete this User?')">
                                    <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                                </a>
                            </td>
                             
                            <td class="px-4 py-3">
                                <input type="checkbox" name="users_ids[]" value="{{ $user->id }}" class="usersCheckbox">
                            </td>                               
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                            No User available.
                        </td>
                    </tr>
                @endif
                
            </tbody>
        </table>

        <button id="deleteSelectedBtn" type="submit" class="mt-3 px-4 float-right py-2 bg-red-500 text-white rounded hover:bg-red-600 hidden">{{ __('messages.delete_selected') }}</button>
   </form>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAllCheckbox = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.usersCheckbox');
            const deleteButton = document.getElementById('deleteSelectedBtn');
    
            function toggleDeleteButton() {
                const anyChecked = [...checkboxes].some(checkbox => checkbox.checked);
                deleteButton.classList.toggle('hidden', !anyChecked);
            }
    
            selectAllCheckbox.addEventListener('change', function () {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                toggleDeleteButton();
            });
    
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', toggleDeleteButton);
            });
        });
    </script>
    
    <script>
        document.getElementById('username').addEventListener('keyup', filterTable);
        document.getElementById('useremail').addEventListener('keyup', filterTable);
        document.getElementById('groups').addEventListener('change', filterTable);
        document.getElementById('loggedin').addEventListener('change', filterTable); 
        document.getElementById('situationSearch').addEventListener('change', filterTable);

        function filterTable() {
            const usernameInput = document.getElementById('username').value.toLowerCase().trim();
            const emailInput = document.getElementById('useremail').value.toLowerCase().trim();
            const groupInput = document.getElementById('groups').value.toLowerCase().trim();
            const dateInput = document.getElementById('loggedin').value.trim();  // The format is yyyy-mm-dd
            const situationInput = document.getElementById('situationSearch').value.toLowerCase().trim();
            const table = document.getElementById('UserTableBody');
            const rows = table.getElementsByTagName('tr');
            let visibleRows = 0;

            // Remove any existing "No Results" row
            const existingNoResultsRow = document.getElementById('noResultsRow');
            if (existingNoResultsRow) {
                existingNoResultsRow.remove();
            }

            for (let i = 0; i < rows.length; i++) {
                const username = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase().trim();
                const email = rows[i].getElementsByTagName('td')[2].textContent.toLowerCase().trim();
                const group = rows[i].getElementsByTagName('td')[3].textContent.toLowerCase().trim();
                const dateText = rows[i].getElementsByTagName('td')[4].textContent.trim();  // Format: dd/mm/yyyy, H:m
                const situation = rows[i].getElementsByTagName('td')[5].textContent.toLowerCase().trim();

                // Convert the table date to yyyy-mm-dd format for comparison
                const [day, month, year] = dateText.split(',')[0].split('/');
                const formattedTableDate = `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;

                const isUsernameMatch = username.includes(usernameInput);
                const isEmailMatch = email.includes(emailInput);
                const isGroupMatch = group.includes(groupInput);
                const isDateMatch = !dateInput || formattedTableDate === dateInput;
                const isSituationMatch = situation.includes(situationInput);

                if (isUsernameMatch && isEmailMatch && isGroupMatch && isDateMatch && isSituationMatch) {
                    rows[i].style.display = '';
                    visibleRows++;
                } else {
                    rows[i].style.display = 'none';
                }
            }

            // Show "No Results" if no rows are visible
            if (visibleRows === 0) {
                const noResultsRow = document.createElement('tr');
                noResultsRow.id = 'noResultsRow';
                noResultsRow.innerHTML = `<td colspan="9" class="px-4 py-3 text-center text-gray-500">No results found</td>`;
                table.appendChild(noResultsRow);
            }
        }
    </script>

    

@endsection