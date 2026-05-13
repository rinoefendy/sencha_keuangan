@if (session('status'))
    <div class="sencha-alert sencha-alert-status" role="status">{{ session('status') }}</div>
@endif
@if (session('success'))
    <div class="sencha-alert sencha-alert-success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="sencha-alert sencha-alert-danger" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="sencha-alert sencha-alert-danger" role="alert">
        <strong>Periksa kembali input Anda.</strong>
        <ul class="sencha-alert-list">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
