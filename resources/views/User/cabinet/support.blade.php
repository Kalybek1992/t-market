<div class="tm-cabinet-panel tm-page-support" data-cabinet-panel="support" @if(($activeTab ?? 'orders') !== 'support') hidden @endif>
    @include('Support.chat')
</div>
