@extends('layouts.app')

@section('page-title', 'Create Task')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 200px; max-height: 400px; }
    .ql-toolbar { background: #f8f9fa; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; }
    .ql-container { border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Create New Task</h1>
                    <p class="text-gray-600 mt-2">Define task details and assign to team members</p>
                </div>
                <a href="{{ route('tasks.index') }}" 
                   class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all duration-200 shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Tasks
                </a>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Main Information Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Task Information</h2>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Project -->
                    <div>
                        <label for="project_id" class="block text-sm font-medium text-gray-900 mb-2">
                            Project <span class="text-red-500">*</span>
                        </label>
                        <select id="project_id" 
                                name="project_id" 
                                class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('project_id') border-red-500 @enderror"
                                required>
                            <option value="">Select project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                        {{ (old('project_id', $selectedProject) == $project->id) ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-2">
                            Type <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" 
                                       name="type" 
                                       value="task" 
                                       {{ old('type', 'task') === 'task' ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                <span class="ml-2 text-gray-900">Task</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" 
                                       name="type" 
                                       value="bug" 
                                       {{ old('type') === 'bug' ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                <span class="ml-2 text-gray-900">Bug</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" 
                                           name="type" 
                                       value="user_story" 
                                       {{ old('type') === 'user_story' ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                <span class="ml-2 text-gray-900">User Story</span>
                            </label>
                        </div>
                        @error('type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Task Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-900 mb-2">
                            Task Title <span class="text-red-500">*</span>  
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="{{ old('title') }}"
                               class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('title') border-red-500 @enderror"
                               placeholder="Enter a clear and concise task title"
                               required>
                        @error('title')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description with Rich Text Editor -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-900 mb-2">
                            Description
                        </label>
                        <div id="editor" class="bg-white border border-gray-300 rounded-lg"></div>
                        <textarea id="description" name="description" class="hidden">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Assignment & Classification Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Assignment & Classification</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Assignee -->
                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-gray-900 mb-2">
                                Assignee
                            </label>
                            <select id="assigned_to" 
                                    name="assigned_to" 
                                    class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('assigned_to') border-red-500 @enderror">
                                <option value="">Unassigned</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reporter -->
                        <div>
                            <label for="reporter_id" class="block text-sm font-medium text-gray-900 mb-2">
                                Reporter
                            </label>
                            <select id="reporter_id" 
                                    name="reporter_id" 
                                    class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('reporter_id') border-red-500 @enderror">
                                <option value="">Select Reporter</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ old('reporter_id', Auth::id()) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('reporter_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-900 mb-2">
                                Priority <span class="text-red-500">*</span>
                            </label>
                            <select id="priority" 
                                    name="priority" 
                                    class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('priority') border-red-500 @enderror"
                                    required>
                                <option value="blocker" {{ old('priority') === 'blocker' ? 'selected' : '' }}>Blocker</option>
                                <option value="critical" {{ old('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
                                <option value="major" {{ old('priority', 'major') === 'major' ? 'selected' : '' }}>Major</option>
                                <option value="minor" {{ old('priority') === 'minor' ? 'selected' : '' }}>Minor</option>
                                <option value="trivial" {{ old('priority') === 'trivial' ? 'selected' : '' }}>Trivial</option>
                            </select>
                            @error('priority')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-900 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select id="status" 
                                    name="status" 
                                    class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('status') border-red-500 @enderror"
                                    required>
                                <option value="to_do" {{ old('status', 'to_do') === 'to_do' ? 'selected' : '' }}>To Do</option>
                                <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="qa_review" {{ old('status') === 'qa_review' ? 'selected' : '' }}>QA Review</option>
                                <option value="pass" {{ old('status') === 'pass' ? 'selected' : '' }}>Pass</option>
                                <option value="client_review" {{ old('status') === 'client_review' ? 'selected' : '' }}>Client Review</option>
                                <option value="on_hold" {{ old('status') === 'on_hold' ? 'selected' : '' }}>On Hold</option>
                                <option value="on_staging" {{ old('status') === 'on_staging' ? 'selected' : '' }}>On Staging</option>
                                <option value="ready_for_live" {{ old('status') === 'ready_for_live' ? 'selected' : '' }}>Ready For Live</option>
                                <option value="on_live" {{ old('status') === 'on_live' ? 'selected' : '' }}>On Live</option>
                                <option value="done" {{ old('status') === 'done' ? 'selected' : '' }}>Done</option>
                                <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="discussion" {{ old('status') === 'discussion' ? 'selected' : '' }}>Discussion</option>
                                <option value="deferred" {{ old('status') === 'deferred' ? 'selected' : '' }}>Deferred</option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-900">Timeline</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Estimated Time -->
                        <div>
                            <label for="estimated_hours" class="block text-sm font-medium text-gray-900 mb-2">
                                Estimated Time (hours)
                            </label>
                            <input type="text" 
                                   id="estimated_hours" 
                                   name="estimated_hours" 
                                   value="{{ old('estimated_hours') }}"
                                   pattern="[0-9]+(\.[0-9]{1,2})?"
                                   placeholder="2.00"
                                   class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('estimated_hours') border-red-500 @enderror"
                                   oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                            <p class="mt-1.5 text-xs text-gray-500">Format: 1.00 = 1 hour, 0.50 = 30 minutes, 0.25 = 15 minutes</p>
                            @error('estimated_hours')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label for="due_date" class="block text-sm font-medium text-gray-900 mb-2">
                                Due Date
                            </label>
                            <input type="date" 
                                   id="due_date" 
                                   name="due_date" 
                                   value="{{ old('due_date') }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   class="w-full px-4 py-3 text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('due_date') border-red-500 @enderror">
                            <p class="mt-1.5 text-xs text-gray-500">Target completion date</p>
                            @error('due_date')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('tasks.index') }}" 
                   class="px-6 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all duration-200">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-3 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-sm hover:shadow-md">
                    Create Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['blockquote', 'code-block'],
                ['link', 'image'],
                ['clean']
            ]
        },
        placeholder: 'Provide detailed information about the task...'
    });

    const descField = document.getElementById('description');
    const form = document.querySelector('form');
    
    // Load existing content
    if (descField.value) {
        quill.root.innerHTML = descField.value;
    }

    // Update hidden field whenever content changes
    quill.on('text-change', function() {
        const content = quill.root.innerHTML;
        const isEmpty = content === '<p><br></p>' || quill.getText().trim().length === 0;
        descField.value = isEmpty ? '' : content;
    });

    // Also update on form submit (backup)
    form.addEventListener('submit', function(e) {
        const content = quill.root.innerHTML;
        const isEmpty = content === '<p><br></p>' || quill.getText().trim().length === 0;
        descField.value = isEmpty ? '' : content;
        
        // Debug log
        console.log('Form submitting with description:', descField.value);
    });
</script>
@endpush
