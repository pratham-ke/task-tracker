@extends('layouts.app')

@section('page-title', 'Calendar')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Calendar</h1>
            <p class="text-gray-600">View task deadlines and project milestones</p>
        </div>
        <div class="flex items-center space-x-3">
            <select id="projectFilter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Projects</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Calendar -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div id="calendar"></div>
    </div>

    <!-- Legend -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Legend</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-red-500 rounded"></div>
                <span class="text-sm text-gray-700">Critical Priority</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-orange-500 rounded"></div>
                <span class="text-sm text-gray-700">Major Priority</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-yellow-500 rounded"></div>
                <span class="text-sm text-gray-700">Medium Priority</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-green-500 rounded"></div>
                <span class="text-sm text-gray-700">Low Priority</span>
            </div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div id="eventModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900"></h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="modalContent" class="space-y-3">
                    <!-- Content will be populated by JavaScript -->
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Close
                    </button>
                    <a id="modalViewLink" href="#" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
@endpush

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const projectFilter = document.getElementById('projectFilter');
    
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            const projectId = projectFilter.value;
            const url = new URL('{{ route("calendar.events") }}');
            if (projectId) {
                url.searchParams.append('project_id', projectId);
            }
            
            fetch(url)
                .then(response => response.json())
                .then(data => successCallback(data))
                .catch(error => failureCallback(error));
        },
        eventClick: function(info) {
            showEventModal(info.event);
        },
        eventMouseEnter: function(info) {
            info.el.style.cursor = 'pointer';
        },
        height: 'auto',
        eventDisplay: 'block',
        dayMaxEvents: 3,
        moreLinkClick: 'popover'
    });
    
    calendar.render();
    
    // Project filter change
    projectFilter.addEventListener('change', function() {
        calendar.refetchEvents();
    });
    
    function showEventModal(event) {
        const modal = document.getElementById('eventModal');
        const title = document.getElementById('modalTitle');
        const content = document.getElementById('modalContent');
        const viewLink = document.getElementById('modalViewLink');
        
        title.textContent = event.title;
        viewLink.href = event.extendedProps.url;
        
        let contentHtml = '';
        
        if (event.extendedProps.type === 'project_deadline') {
            contentHtml = `
                <div class="flex items-center space-x-2">
                    <i class="fas fa-folder text-gray-500"></i>
                    <span class="text-sm text-gray-600">Project Deadline</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-calendar text-gray-500"></i>
                    <span class="text-sm text-gray-900">${event.startStr}</span>
                </div>
                ${event.extendedProps.description ? `
                    <div class="text-sm text-gray-600">${event.extendedProps.description}</div>
                ` : ''}
            `;
        } else {
            contentHtml = `
                <div class="flex items-center space-x-2">
                    <i class="fas fa-tasks text-gray-500"></i>
                    <span class="text-sm text-gray-600">Task Due Date</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-folder text-gray-500"></i>
                    <span class="text-sm text-gray-900">${event.extendedProps.project}</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user text-gray-500"></i>
                    <span class="text-sm text-gray-900">${event.extendedProps.assignee}</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-flag text-gray-500"></i>
                    <span class="text-sm text-gray-900 capitalize">${event.extendedProps.priority} Priority</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-info-circle text-gray-500"></i>
                    <span class="text-sm text-gray-900 capitalize">${event.extendedProps.status.replace('_', ' ')}</span>
                </div>
                ${event.extendedProps.description ? `
                    <div class="text-sm text-gray-600">${event.extendedProps.description}</div>
                ` : ''}
            `;
        }
        
        content.innerHTML = contentHtml;
        modal.classList.remove('hidden');
    }
    
    window.closeModal = function() {
        document.getElementById('eventModal').classList.add('hidden');
    }
    
    // Close modal on outside click
    document.getElementById('eventModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
});
</script>
@endpush