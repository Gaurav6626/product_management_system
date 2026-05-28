<div class="card">
    <form method="POST" action="{{ $action }}" class="form-stack">
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $category?->name) }}" required>
        <label class="checkbox-row">
            <input type="checkbox" name="status" value="1" @checked(old('status', $category?->status ?? true))>
            <span>Active</span>
        </label>
        <div class="form-actions">
            <button type="submit" class="primary-btn">Save</button>
            <a href="{{ route('admin.categories.index') }}" class="secondary-btn">Cancel</a>
        </div>
    </form>
</div>
