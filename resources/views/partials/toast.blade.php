@if (session('toast'))
    <div class="toast" role="status">{{ session('toast') }}</div>
@endif