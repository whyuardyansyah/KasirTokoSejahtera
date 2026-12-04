@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">{{ session('error') }}</div>
@endif

@if (session('status'))
    <div class="alert alert-info" role="status">{{ session('status') }}</div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-error" role="alert">
        <div>
            <strong>Periksa kembali data berikut:</strong>
            <ul class="alert-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
