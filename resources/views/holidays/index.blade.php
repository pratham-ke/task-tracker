@extends('layouts.app')

@section('page-title', 'Holidays')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Holidays</h1>
            <p class="text-gray-600 mt-1">
                @can('manage holidays')
                    Manage company holidays and observances
                @else
                    View company holidays and observances
                @endcan
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('time-logs.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-clock mr-2"></i>
                Time Tracker
            </a>
            @can('manage holidays')
            <button onclick="openAddHolidayModal()" 
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add Holiday
            </button>
            @endcan
        </div>
    </div>

    <!-- Year Filter -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('holidays.index') }}" class="flex items-center space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Year</label>
                <select name="year" onchange="this.form.submit()" 
                        class="w-full md:w-64 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                    @if(!$years->contains(now()->year + 1))
                        <option value="{{ now()->year + 1 }}" {{ $year == now()->year + 1 ? 'selected' : '' }}>{{ now()->year + 1 }}</option>
                    @endif
                </select>
            </div>
        </form>
    </div>

    <!-- Holidays Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Holiday List for {{ $year }}</h3>
            <p class="text-sm text-gray-600 mt-1">Total: {{ $holidays->count() }} holidays</p>
        </div>
        
        @if($holidays->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Title
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Description
                            </th>
                            @can('manage holidays')
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($holidays as $holiday)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-day text-green-600 mr-3"></i>
                                        <span class="text-sm font-medium text-gray-900">{{ $holiday->title }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ $holiday->date->format('D, M d, Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">{{ $holiday->description ?? '-' }}</span>
                                </td>
                                @can('manage holidays')
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <button onclick="editHoliday({{ $holiday->id }})" 
                                            class="text-blue-600 hover:text-blue-800 mr-3 transition-colors">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteHoliday({{ $holiday->id }})" 
                                            class="text-red-600 hover:text-red-800 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <i class="fas fa-calendar-times text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No holidays found</h3>
                <p class="text-gray-600 mb-6">No holidays have been added for {{ $year }} yet.</p>
                @can('manage holidays')
                <button onclick="openAddHolidayModal()" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    <i class="fas fa-plus mr-2"></i>
                    Add First Holiday
                </button>
                @endcan
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Holiday Modal -->
<div id="holidayModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Add Holiday</h3>
            <button onclick="closeHolidayModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="holidayForm" onsubmit="saveHoliday(event)">
            <input type="hidden" id="holidayId" name="holiday_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                    <input type="text" id="holidayTitle" name="title" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                    <input type="date" id="holidayDate" name="date" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="holidayDescription" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"></textarea>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end space-x-3">
                <button type="button" onclick="closeHolidayModal()" 
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Save Holiday
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openAddHolidayModal() {
    document.getElementById('modalTitle').textContent = 'Add Holiday';
    document.getElementById('holidayForm').reset();
    document.getElementById('holidayId').value = '';
    document.getElementById('holidayModal').classList.remove('hidden');
}

function closeHolidayModal() {
    document.getElementById('holidayModal').classList.add('hidden');
}

function editHoliday(id) {
    // Fetch holiday data and populate modal
    fetch(`/holidays/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Holiday';
            document.getElementById('holidayId').value = data.id;
            document.getElementById('holidayTitle').value = data.title;
            document.getElementById('holidayDate').value = data.date;
            document.getElementById('holidayDescription').value = data.description || '';
            document.getElementById('holidayModal').classList.remove('hidden');
        });
}

function saveHoliday(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const holidayId = document.getElementById('holidayId').value;
    const url = holidayId ? `/holidays/${holidayId}` : '/holidays';
    const method = holidayId ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function deleteHoliday(id) {
    if (confirm('Are you sure you want to delete this holiday?')) {
        fetch(`/holidays/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endpush
@endsection
