<form method="POST" id="createproduct_brandsForm" action="{{ url('api/v1/product-brands') }}" enctype="multipart/form-data">
    @csrf
    @method('POST')
    <div class="row">
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter Name..." id="create_name" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="code">Code</label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="Enter Code..." id="create_code" required>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="supplier_id">Supplier Id</label>
        <input type="number" name="supplier_id" min="0" class="form-control @error('supplier_id') is-invalid @enderror" value="{{ old('supplier_id') }}" placeholder="Enter Supplier Id..." id="create_supplier_id" required>
        @error('supplier_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="sequence">Sequence</label>
        <input type="number" step="any" name="sequence" min="0" class="form-control @error('sequence') is-invalid @enderror" value="{{ old('sequence') }}" placeholder="Enter Sequence..." id="create_sequence" required>
        @error('sequence')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="image">Image</label>
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image') }}" id="create_image" required>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="release date">Release Date</label>
        <input type="date" name="release date" class="form-control @error('release date') is-invalid @enderror" value="{{ old('release date') }}" id="create_release date" required>
        @error('release date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="release time">Release Time</label>
        <input type="time" name="release time" class="form-control @error('release time') is-invalid @enderror" value="{{ old('release time') }}" id="create_release time" required>
        @error('release time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
    <div class="form-group">
        <label for="is_active">Is Active</label>
        <input type="radio" name="is_active" id="create_is_active_yes" value="1" {{ old('is_active') == 1 ? "checked" : "" }} checked> 
                            <label for="create_is_active_yes">Is Active Yes</label>
<input type="radio" name="is_active" id="create_is_active_no" value="0" {{ old('is_active') == 0 ? "checked" : "" }}> 
                            <label for="create_is_active_no">Is Active No</label>
        @error('is_active')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
        <div class="mb-3 text-right">
            <a type="button" class="btn bg-danger text-white" href="{{ route('admin.product-brands.index') }}">Cancel</a>
            <button type="submit" id="submitButton" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>