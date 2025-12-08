@extends('layouts.app')

@section('page-title', $task->title)

@section('content')
<div class="space-y-4">
    <!-- Breadcrumb and Actions -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('tasks.index') }}" 
               class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
            </div>
        </div>
        
        <!-- Created Info - Right Side -->
        <div class="text-right">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Created By</p>
            <p class="text-sm font-medium text-gray-900">{{ $task->creator->name }}</p>
            <p class="text-xs text-gray-500 mt-1">
                <i class="fas fa-clock mr-1"></i>{{ $task->created_at->format('M j, Y g:i A') }}
            </p>
        </div>
    </div>

    <!-- Main Layout: Left Content + Right Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Side: Description and Activities -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Description Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-base font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-align-left text-gray-400 mr-2"></i>
                        Description
                    </h3>
                </div>
                <div class="p-6">
                    @if($task->description)
                        <div class="prose prose-sm max-w-none text-gray-700">
                            {!! $task->description !!}
                        </div>
                    @else
                        <p class="text-gray-400 italic text-sm">No description provided.</p>
                    @endif
                </div>
                
                <!-- Acceptance Criteria Section -->
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <h4 class="text-sm font-semibold text-gray-900 mb-2">Acceptance Criteria</h4>
                    <p class="text-gray-400 italic text-sm">No acceptance criteria defined.</p>
                </div>
            </div>

            <!-- Activities Section with Tabs -->
            <div class="bg-white rounded-lg shadow-sm" 
                 x-data="{ 
                     activeTab: window.location.hash ? window.location.hash.substring(1) : 'comments',
                     switchTab(tab) {
                         this.activeTab = tab;
                         window.location.hash = tab;
                     }
                 }"
                 x-init="
                     // Listen for hash changes
                     window.addEventListener('hashchange', () => {
                         activeTab = window.location.hash ? window.location.hash.substring(1) : 'comments';
                     });
                 ">
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px">
                        <!-- Comments Tab -->
                        <button @click="switchTab('comments')" 
                                :class="activeTab === 'comments' ? 'border-indigo-600 text-indigo-600 bg-indigo-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                class="px-6 py-3 border-b-2 font-medium text-sm transition-all duration-200">
                            <i class="fas fa-comments mr-2"></i>
                            Comments
                        </button>

                        <!-- Documents Tab -->
                        <button @click="switchTab('documents')" 
                                :class="activeTab === 'documents' ? 'border-indigo-600 text-indigo-600 bg-indigo-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                class="px-6 py-3 border-b-2 font-medium text-sm transition-all duration-200">
                            <i class="fas fa-file mr-2"></i>
                            Documents
                        </button>
                        
                        <!-- Activities Tab -->
                        <button @click="switchTab('activities')" 
                                :class="activeTab === 'activities' ? 'border-indigo-600 text-indigo-600 bg-indigo-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                class="px-6 py-3 border-b-2 font-medium text-sm transition-all duration-200">
                            <i class="fas fa-history mr-2"></i>
                            Activities
                        </button>
                        
                        <!-- Time Card Tab -->
                        <button @click="switchTab('timecard')" 
                                :class="activeTab === 'timecard' ? 'border-indigo-600 text-indigo-600 bg-indigo-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                class="px-6 py-3 border-b-2 font-medium text-sm transition-all duration-200">
                            <i class="fas fa-clock mr-2"></i>
                            Time Card
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div class="p-6">
                    

                    <!-- Comments Tab Content -->
                    <div x-show="activeTab === 'comments'" x-cloak>
                        <!-- Add Comment Form with Rich Text Editor -->
                        @can('view', $task)
                        <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="mb-6" x-data="mentionHandler()">
                            @csrf
                            <div class="mb-4 relative">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Add Comment</label>
                                <textarea name="comment" 
                                          id="comment-editor"
                                          rows="4" 
                                          placeholder="Write your comment here... Use @ to mention team members" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          @input="handleInput($event)"
                                          @keydown="handleKeydown($event)"
                                          required></textarea>
                                
                                <!-- Mention Dropdown -->
                                <div x-show="showMentions" 
                                     x-cloak
                                     class="absolute z-10 mt-1 w-64 bg-white rounded-lg shadow-lg border border-gray-200 max-h-48 overflow-y-auto">
                                    <template x-for="(user, index) in filteredUsers" :key="user.id">
                                        <div @click="selectUser(user)"
                                             :class="{'bg-blue-50': index === selectedIndex}"
                                             class="px-4 py-2 hover:bg-blue-50 cursor-pointer flex items-center space-x-2">
                                            <img :src="user.avatar" :alt="user.name" class="w-6 h-6 rounded-full">
                                            <span class="text-sm text-gray-900" x-text="user.name"></span>
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="mt-2 text-xs text-gray-500">
                                    <span class="font-medium">Tip:</span> Type @ to mention project members
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium">
                                    <i class="fas fa-comment mr-2"></i>
                                    Add Comment
                                </button>
                            </div>
                        </form>
                        @endcan

                        <!-- Comments List -->
                        <div class="space-y-4">
                            @forelse($task->comments as $comment)
                                <div class="flex space-x-3 border-b border-gray-100 pb-4 last:border-b-0">
                                    <img src="{{ $comment->user->avatar_url }}" 
                                         alt="{{ $comment->user->name }}" 
                                         class="w-10 h-10 rounded-full flex-shrink-0">
                                    <div class="flex-1">
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-sm font-semibold text-gray-900">{{ $comment->user->name }}</span>
                                                <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $comment->comment }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <i class="fas fa-comments text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500">No comments yet. Be the first to comment!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Activities Tab Content -->
                    <div x-show="activeTab === 'activities'" x-cloak>
                        <div class="space-y-4">
                            @forelse($task->activities as $activity)
                                <div class="flex space-x-3 border-b border-gray-100 pb-4 last:border-b-0">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                                            <i class="fas {{ $activity->icon }} {{ $activity->color }}"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <p class="text-sm text-gray-900">
                                                    <span class="font-medium">{{ $activity->user->name }}</span>
                                                    <span class="text-gray-600">{{ $activity->description }}</span>
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <i class="fas fa-history text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500">No activities yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Documents Tab Content -->
                    <div x-show="activeTab === 'documents'" x-cloak>
                        <!-- Upload Form -->
                        @can('view', $task)
                        <form method="POST" 
                              action="{{ route('tasks.attachments.store', $task) }}" 
                              enctype="multipart/form-data" 
                              class="mb-6"
                              x-data="{ uploading: false, fileName: '' }"
                              @submit="uploading = true">
                            @csrf
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition"
                                 :class="{ 'border-blue-500 bg-blue-50': uploading }">
                                <input type="file" 
                                       name="file" 
                                       id="file-upload" 
                                       class="hidden" 
                                       @change="fileName = $event.target.files[0]?.name; if(fileName) $el.form.submit()"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png,.gif,.webp,.svg,.zip,.rar,.7z,.json,.xml"
                                       required>
                                <label for="file-upload" class="cursor-pointer block">
                                    <template x-if="!uploading">
                                        <div>
                                            <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                            <p class="text-sm text-gray-600 font-medium">Click to upload or drag and drop</p>
                                            <p class="text-xs text-gray-500 mt-1">Maximum file size: 200MB</p>
                                            <p class="text-xs text-gray-400 mt-1">Supported: PDF, DOC, XLS, PPT, Images, Archives</p>
                                        </div>
                                    </template>
                                    <template x-if="uploading">
                                        <div>
                                            <i class="fas fa-spinner fa-spin text-blue-500 text-3xl mb-2"></i>
                                            <p class="text-sm text-blue-600 font-medium">Uploading...</p>
                                            <p class="text-xs text-blue-500 mt-1" x-text="fileName"></p>
                                        </div>
                                    </template>
                                </label>
                            </div>
                            
                            @error('file')
                                <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg">
                                    <p class="text-sm text-red-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                </div>
                            @enderror
                        </form>
                        @endcan

                        <!-- Attachments List -->
                        <div class="space-y-3">
                            @forelse($task->attachments as $attachment)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                                    <div class="flex items-center space-x-3 flex-1">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-file text-gray-400 text-xl"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $attachment->original_filename }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $attachment->formatted_file_size }} • Uploaded by {{ $attachment->uploader->name }} • {{ $attachment->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('attachments.download', $attachment) }}" 
                                           class="text-blue-600 hover:text-blue-700" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        @if($attachment->uploaded_by === Auth::id() || Auth::user()->hasRole('admin'))
                                            <form method="POST" action="{{ route('tasks.attachments.destroy', [$task, $attachment]) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this attachment?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-700" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <i class="fas fa-file text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500">No attachments yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Time Card Tab Content -->
                    <div x-show="activeTab === 'timecard'" x-cloak>
                        <!-- Add Timecard Form -->
                        @can('view', $task)
                        <form method="POST" action="{{ route('tasks.timecards.store', $task) }}" class="mb-6 bg-gray-50 p-4 rounded-lg">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                                    <input type="date" 
                                           name="date" 
                                           value="{{ date('Y-m-d') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Hours</label>
                                    <input type="text" 
                                           name="hours" 
                                           placeholder="1.00"
                                           pattern="[0-9]+(\.[0-9]{1,2})?"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                           required>
                                    <p class="text-xs text-gray-500 mt-1">Format: 1.00 = 1 hour, 0.50 = 30 minutes, 0.25 = 15 minutes</p>
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" 
                                            class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium">
                                        <i class="fas fa-plus mr-2"></i>
                                        Add Entry
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea name="description" 
                                          rows="2" 
                                          placeholder="What did you work on?"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          required></textarea>
                            </div>
                        </form>
                        @endcan

                        <!-- Timecard Entries Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Team Member</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hours</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($task->timeLogs->where('is_running', false) as $timeLog)
                                        <tr x-data="{ 
                                            editing: false, 
                                            date: '{{ $timeLog->start_time->format('Y-m-d') }}',
                                            hours: '{{ number_format($timeLog->duration / 60, 2) }}',
                                            description: '{{ addslashes($timeLog->description ?? '') }}',
                                            originalData: {
                                                date: '{{ $timeLog->start_time->format('Y-m-d') }}',
                                                hours: '{{ number_format($timeLog->duration / 60, 2) }}',
                                                description: '{{ addslashes($timeLog->description ?? '') }}'
                                            },
                                            cancelEdit() {
                                                this.date = this.originalData.date;
                                                this.hours = this.originalData.hours;
                                                this.description = this.originalData.description;
                                                this.editing = false;
                                            }
                                        }" 
                                        class="hover:bg-gray-50" 
                                        :class="{ 'bg-blue-50': editing }">
                                            
                                            <!-- Team Member Column -->
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <img src="{{ $timeLog->user->avatar_url }}" 
                                                         alt="{{ $timeLog->user->name }}" 
                                                         class="w-6 h-6 rounded-full mr-2">
                                                    <span class="text-sm text-gray-900">{{ $timeLog->user->name }}</span>
                                                </div>
                                            </td>
                                            
                                            <!-- Date Column -->
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                <div x-show="!editing">
                                                    {{ $timeLog->start_time->format('M j, Y') }}
                                                </div>
                                                <div x-show="editing" x-cloak>
                                                    <input type="date" 
                                                           x-model="date"
                                                           class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                </div>
                                            </td>
                                            
                                            <!-- Description Column -->
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                <div x-show="!editing">
                                                    {{ $timeLog->description ?? 'No description' }}
                                                </div>
                                                <div x-show="editing" x-cloak>
                                                    <textarea x-model="description"
                                                              rows="2"
                                                              class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                              placeholder="Description"></textarea>
                                                </div>
                                            </td>
                                            
                                            <!-- Hours Column -->
                                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <div x-show="!editing">
                                                    {{ number_format($timeLog->duration / 60, 2) }}h
                                                </div>
                                                <div x-show="editing" x-cloak>
                                                    <input type="text" 
                                                           x-model="hours"
                                                           pattern="[0-9]+(\.[0-9]{1,2})?"
                                                           placeholder="1.00"
                                                           class="w-24 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                           oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                                    <p class="text-xs text-gray-500 mt-1">e.g., 1.00, 0.50</p>
                                                </div>
                                            </td>
                                            
                                            <!-- Actions Column -->
                                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                @if($timeLog->user_id === Auth::id())
                                                    <div class="flex items-center space-x-2">
                                                        <!-- Edit Mode Actions -->
                                                        <template x-if="editing">
                                                            <div class="flex items-center space-x-2">
                                                                <!-- Save Button -->
                                                                <form method="POST" 
                                                                      action="{{ route('tasks.timecards.update', [$task, $timeLog]) }}"
                                                                      @submit.prevent="
                                                                        if (!date || !hours || !description) {
                                                                            alert('Please fill in all fields');
                                                                            return;
                                                                        }
                                                                        if (parseFloat(hours) <= 0 || parseFloat(hours) > 24) {
                                                                            alert('Hours must be between 0.01 and 24');
                                                                            return;
                                                                        }
                                                                        $el.submit();
                                                                      ">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <input type="hidden" name="date" :value="date">
                                                                    <input type="hidden" name="hours" :value="hours">
                                                                    <input type="hidden" name="description" :value="description">
                                                                    <button type="submit" 
                                                                            class="text-green-600 hover:text-green-700 p-1" 
                                                                            title="Save">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </form>
                                                                
                                                                <!-- Cancel Button -->
                                                                <button @click="cancelEdit()" 
                                                                        class="text-gray-600 hover:text-gray-700 p-1" 
                                                                        title="Cancel">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </div>
                                                        </template>
                                                        
                                                        <!-- View Mode Actions -->
                                                        <template x-if="!editing">
                                                            <div class="flex items-center space-x-2">
                                                                <!-- Edit Button -->
                                                                <button @click="editing = true" 
                                                                        class="text-blue-600 hover:text-blue-700 p-1" 
                                                                        title="Edit">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                
                                                                <!-- Delete Button -->
                                                                <form method="POST" 
                                                                      action="{{ route('tasks.timecards.destroy', [$task, $timeLog]) }}" 
                                                                      onsubmit="return confirm('Are you sure you want to delete this timecard entry?')" 
                                                                      class="inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" 
                                                                            class="text-red-600 hover:text-red-700 p-1" 
                                                                            title="Delete">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </template>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center">
                                                <i class="fas fa-clock text-gray-300 text-4xl mb-3"></i>
                                                <p class="text-gray-500">No timecard entries yet.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Total Hours Summary -->
                        @if($task->timeLogs->where('is_running', false)->count() > 0)
                        <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Total Hours Logged:</span>
                                <span class="text-lg font-bold text-blue-600">
                                    {{ number_format($task->actual_time / 60, 2) }} hours
                                </span>
                            </div>
                        </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>

        <!-- Right Sidebar: Details Panel -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-black flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Task Details
                    </h3>
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" 
                           class="text-black hover:text-gray-100 transition-colors p-2 hover:bg-white hover:bg-opacity-20 rounded-lg"
                           title="Edit Task">
                            <i class="fas fa-edit"></i>
                        </a>
                    @endcan
                </div>
                <div class="p-6 space-y-4 text-sm">
                    
                    <!-- Project -->
                    <div class="pb-4 border-b border-gray-100">
                        <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Project</label>
                        <div class="flex items-center">
                            <i class="fas fa-folder text-indigo-600 mr-2"></i>
                            <span class="text-gray-900 font-semibold">{{ $task->project->name }}</span>
                        </div>
                    </div>

                    <!-- Assigned To -->
                    <div class="pb-4 border-b border-gray-100">
                        <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Assigned To</label>
                        @if($task->assignee)
                            <p class="text-gray-900 font-medium">{{ $task->assignee->name }}</p>
                        @else
                            <p class="text-gray-400 italic">Unassigned</p>
                        @endif
                    </div>

                    <!-- Reporter -->
                    <div class="pb-4 border-b border-gray-100">
                        <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Reporter</label>
                        @if($task->reporter)
                            <p class="text-gray-900 font-medium">{{ $task->reporter->name }}</p>
                        @else
                            <p class="text-gray-400 italic">Not set</p>
                        @endif
                    </div>

                    <!-- Priority and Status in one row -->
                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-100">
                        <div>
                            <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Priority</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $task->priority === 'critical' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $task->priority === 'major' ? 'bg-orange-100 text-orange-800' : '' }}
                                {{ $task->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $task->priority === 'low' ? 'bg-green-100 text-green-800' : '' }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Status</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $task->status === 'done' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $task->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $task->status === 'review' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $task->status === 'backlog' ? 'bg-gray-100 text-gray-800' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Estimated Time and Actual Time in one row -->
                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-100">
                        <div>
                            <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Estimated</label>
                            <div class="flex items-center text-gray-900 font-semibold">
                                <i class="fas fa-clock text-indigo-600 mr-2 text-sm"></i>
                                {{ $task->formatted_estimated_time }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Actual</label>
                            <div class="flex items-center text-gray-900 font-semibold">
                                <i class="fas fa-hourglass-half text-purple-600 mr-2 text-sm"></i>
                                {{ number_format($task->actual_time / 60, 2) }}h
                            </div>
                        </div>
                    </div>

                    <!-- Due Date -->
                    <div class="pb-4 border-b border-gray-100">
                        <label class="block text-gray-500 text-xs font-medium mb-2 uppercase tracking-wide">Due Date</label>
                        <div class="flex items-center text-gray-900 font-medium">
                            <i class="fas fa-calendar text-indigo-600 mr-2"></i>
                            @if($task->due_date)
                                {{ $task->due_date->format('M d, Y') }}
                            @else
                                <span class="text-gray-400 italic">Not set</span>
                            @endif
                        </div>
                    </div>

                    <!-- Progress Section -->
<div 
    x-data="{
        progress: {{ $task->progress_percentage ?? 0 }},
        steps: Array.from({ length: 10 }, (_, i) => (i + 1) * 10),
        saving: false,
        updateProgress() {
            this.saving = true;
            fetch('{{ route('tasks.update-progress', $task) }}', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    progress_percentage: this.progress
                })
            })
            .then(response => response.json())
            .then(data => {
                this.saving = false;
                if (data.success) {
                    console.log('Progress saved:', data.progress_percentage + '%');
                }
            })
            .catch(error => {
                this.saving = false;
                console.error('Error saving progress:', error);
            });
        }
    }"
    class="pt-4"
>
    <!-- Label with Percentage -->
    <div class="flex items-center justify-between mb-3">
        <label class="text-gray-500 text-xs font-medium uppercase tracking-wide">Progress</label>
        <div class="flex items-center gap-2">
            <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent" x-text="progress + '%'"></span>
            <span x-show="saving" class="text-indigo-600 text-xs">
                <i class="fas fa-spinner fa-spin"></i>
            </span>
        </div>
    </div>

    <!-- Progress Bar Background -->
    <div class="relative h-3 bg-gray-200 rounded-full overflow-hidden mb-2">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full transition-all duration-300 ease-out"
             :style="`width: ${progress}%`">
        </div>
    </div>

    <!-- Slider with Custom Styling -->
    <div class="relative">
        <input type="range"
            x-model="progress"
            min="0"
            max="100"
            step="10"
            class="w-full appearance-none cursor-pointer bg-transparent slider-modern-v2"
            @input="$el.style.setProperty('--value', $el.value)"
            @change="updateProgress()"
            x-init="$el.style.setProperty('--value', progress)"
        >
    </div>
</div>


                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js for tab switching and @ mentions -->
<style>
    [x-cloak] { display: none !important; }
    
    /* Modern Slider Styling */
    .slider-modern {
        --value: 0;
        height: 6px;
        outline: none;
        -webkit-appearance: none;
        position: relative;
    }
    
    /* Track styling */
    .slider-modern::-webkit-slider-runnable-track {
        width: 100%;
        height: 6px;
        background: linear-gradient(to right, 
            rgba(255, 255, 255, 0.9) 0%, 
            rgba(255, 255, 255, 0.9) calc(var(--value) * 1%), 
            rgba(255, 255, 255, 0.2) calc(var(--value) * 1%), 
            rgba(255, 255, 255, 0.2) 100%);
        border-radius: 10px;
    }
    
    .slider-modern::-moz-range-track {
        width: 100%;
        height: 6px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }
    
    .slider-modern::-moz-range-progress {
        height: 6px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
    }
    
    /* Thumb styling */
    .slider-modern::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: white;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        margin-top: -7px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .slider-modern::-webkit-slider-thumb:hover {
        transform: scale(1.1);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
    }
    
    .slider-modern::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: white;
        cursor: pointer;
        border: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .slider-modern::-moz-range-thumb:hover {
        transform: scale(1.1);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
    }
    
    /* Active state */
    .slider-modern:active::-webkit-slider-thumb {
        transform: scale(1.05);
    }
    
    .slider-modern:active::-moz-range-thumb {
        transform: scale(1.05);
    }

    /* New Modern Slider V2 Styling */
    .slider-modern-v2 {
        --value: 0;
        height: 6px;
        outline: none;
        -webkit-appearance: none;
        position: relative;
    }
    
    .slider-modern-v2::-webkit-slider-runnable-track {
        width: 100%;
        height: 6px;
        background: transparent;
        border-radius: 10px;
    }
    
    .slider-modern-v2::-moz-range-track {
        width: 100%;
        height: 6px;
        background: transparent;
        border-radius: 10px;
    }
    
    .slider-modern-v2::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        cursor: pointer;
        box-shadow: 0 3px 8px rgba(102, 126, 234, 0.4);
        margin-top: -8px;
        transition: all 0.2s ease;
        border: 3px solid white;
    }
    
    .slider-modern-v2::-webkit-slider-thumb:hover {
        transform: scale(1.15);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.6);
    }
    
    .slider-modern-v2::-moz-range-thumb {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        cursor: pointer;
        border: 3px solid white;
        box-shadow: 0 3px 8px rgba(102, 126, 234, 0.4);
        transition: all 0.2s ease;
    }
    
    .slider-modern-v2::-moz-range-thumb:hover {
        transform: scale(1.15);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.6);
    }
    
    .slider-modern-v2:active::-webkit-slider-thumb {
        transform: scale(1.05);
    }
    
    .slider-modern-v2:active::-moz-range-thumb {
        transform: scale(1.05);
    }
</style>

<script>
    // Alpine.js component for @ mention functionality
    function mentionHandler() {
        return {
            showMentions: false,
            filteredUsers: [],
            selectedIndex: 0,
            mentionStart: -1,
            projectUsers: @json($projectUsers->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar' => $user->avatar_url
                ];
            })),
            
            handleInput(event) {
                const textarea = event.target;
                const text = textarea.value;
                const cursorPos = textarea.selectionStart;
                
                // Find the last @ before cursor
                let lastAtPos = -1;
                for (let i = cursorPos - 1; i >= 0; i--) {
                    if (text[i] === '@') {
                        lastAtPos = i;
                        break;
                    }
                    if (text[i] === ' ' || text[i] === '\n') {
                        break;
                    }
                }
                
                if (lastAtPos !== -1) {
                    const searchText = text.substring(lastAtPos + 1, cursorPos).toLowerCase();
                    this.mentionStart = lastAtPos;
                    this.filteredUsers = this.projectUsers.filter(user => 
                        user.name.toLowerCase().includes(searchText)
                    );
                    this.showMentions = this.filteredUsers.length > 0;
                    this.selectedIndex = 0;
                } else {
                    this.showMentions = false;
                }
            },
            
            handleKeydown(event) {
                if (!this.showMentions) return;
                
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    this.selectedIndex = (this.selectedIndex + 1) % this.filteredUsers.length;
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    this.selectedIndex = this.selectedIndex === 0 ? this.filteredUsers.length - 1 : this.selectedIndex - 1;
                } else if (event.key === 'Enter' && this.showMentions) {
                    event.preventDefault();
                    this.selectUser(this.filteredUsers[this.selectedIndex]);
                } else if (event.key === 'Escape') {
                    this.showMentions = false;
                }
            },
            
            selectUser(user) {
                const textarea = document.getElementById('comment-editor');
                const text = textarea.value;
                const beforeMention = text.substring(0, this.mentionStart);
                const afterCursor = text.substring(textarea.selectionStart);
                
                textarea.value = beforeMention + '@' + user.name + ' ' + afterCursor;
                textarea.focus();
                
                const newCursorPos = beforeMention.length + user.name.length + 2;
                textarea.setSelectionRange(newCursorPos, newCursorPos);
                
                this.showMentions = false;
            }
        }
    }
</script>

@endsection
