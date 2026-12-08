<form method="GET" action="{{ url()->current() }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
    <input type="search" name="q" value="{{ $q }}" placeholder="{{ $placeholder }}" style="flex:1;min-width:200px;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
    <button type="submit" style="padding:9px 16px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Cari</button>
    @if($q !== '')
        <a href="{{ url()->current() }}" style="padding:9px 12px;color:#64748b;">Reset</a>
    @endif
</form>
