
<style>
    .upload-form { background: #fff; padding: 2rem; border-radius: 8px; max-width: 400px; }
    .form-group { margin-bottom: 1.25rem; }
    input[type="file"] { width: 100%; padding: 0.5rem; border: 2px dashed #cbd5e1; border-radius: 6px; }
    input[type="file"]::file-selector-button { background-color: #2563eb; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; }
    button[type="submit"] { width: 100%; padding: 0.75rem; background-color: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; }
</style>

<form class="upload-form" action="{{route('store-document3')}}" method="POST" enctype="multipart/form-data" >
    @csrf
    <div class="form-group">
        <label for="document">Upload File</label>
        <input type="file" id="document" name="document" >
    </div>
    @error('document')
    <span>{{$message}}</span>
    @enderror
    <button type="submit">Submit Form</button>
</form>

