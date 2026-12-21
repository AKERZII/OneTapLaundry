@if(session('success'))
    <div class="skin-alert skin-alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="skin-alert skin-alert-error">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="skin-alert skin-alert-error">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
