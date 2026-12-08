@if(session('success'))
    <div style="background:#dcfce7;color:#15803d;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div style="background:#fee2e2;color:#dc2626;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div style="background:#fee2e2;color:#dc2626;padding:12px 16px;border-radius:10px;margin-bottom:16px;">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif
