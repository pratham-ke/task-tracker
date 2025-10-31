<div class="inline-flex items-center space-x-2">
    <select wire:model.live="status" 
            wire:change="updateStatus"
            class="text-xs px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        <option value="backlog">Backlog</option>
        <option value="in_progress">In Progress</option>
        <option value="review">Review</option>
        <option value="done">Done</option>
    </select>
    
    <div wire:loading wire:target="updateStatus" class="text-xs text-gray-500">
        <i class="fas fa-spinner fa-spin"></i>
    </div>
</div>