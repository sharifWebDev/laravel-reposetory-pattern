<form><div class="row"><div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="name">Name</label><br><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $query->name ?? "") }}" placeholder="Enter Name..." id="view_name" disabled>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="code">Code</label><br><input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $query->code ?? "") }}" placeholder="Enter Code..." id="view_code" disabled>@error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier Id</label><br><input type="number" name="supplier_id" min="0" class="form-control @error('supplier_id') is-invalid @enderror" value="{{ old('supplier_id', $query->supplier_id ?? "") }}" placeholder="Enter Supplier Id..." id="view_supplier_id" disabled>@error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="sequence">Sequence</label><br><input type="number" step="any" name="sequence" min="0" class="form-control @error('sequence') is-invalid @enderror" value="{{ old('sequence', $query->sequence ?? "") }}" placeholder="Enter Sequence..." id="view_sequence" disabled>@error('sequence')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="image">Image</label><br><input type="file" name="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image', $query->image ?? "") }}" id="view_image" disabled>@error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="release date">Release Date</label><br><input type="date" name="release date" class="form-control @error('release date') is-invalid @enderror" value="{{ old('release date', $query->release date ?? "") }}" placeholder="Enter Release Date..." id="view_release date" disabled>@error('release date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="release time">Release Time</label><br><input type="time" name="release time" class="form-control @error('release time') is-invalid @enderror" value="{{ old('release time', $query->release time ?? "") }}" placeholder="Enter Release Time..." id="view_release time" disabled>@error('release time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div>
<div class="mb-3 col-12 col-md-4 col-lg-3">
                                    <div class="form-group">
                                        <label for="is_active">Is Active</label><br><input type="radio" name="is_active" id="view_is_active_yes" value="1" {{ old('is_active', $query->is_active ?? "") == 1 ? "checked" : "" }} disabled> 
                                           <label for="editis_active_yes" disabled>Is Active Yes </label>
                                           <input type="radio" name="is_active" id="view_is_active_no" value="0" {{ old('is_active', $query->is_active ?? "") == 0 ? "checked" : "" }} disabled> 
                                           <label for="editis_active_no" disabled>Is Active No </label>@error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    </div><div class="mb-3 text-right">
                              <a type="button" class="btn bg-danger text-white" href="{{ route('admin.product-brands.index') }}">Close</a>
                          </div>
                      </div>
                  </form>