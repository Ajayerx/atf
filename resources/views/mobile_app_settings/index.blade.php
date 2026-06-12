@push('scripts')
    <script>
        $(document).ready(function(event) {
            var $this = $('.tabslink .nav-item').find('a.active');
            loadurl = "{{ route('app-settings-layout') }}?page={{ $page }}";

            targ = $this.attr('data-target');

            id = this.id || '';

            $.post(loadurl, {
                '_token': $('meta[name=csrf-token]').attr('content')
            }, function(data) {
                $(targ).html(data);
            });

            $this.tab('show');
            return false;
        });
    </script>
@endpush

<x-app-layout :assets="$assets ?? []">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-block card-stretch">
                <div class="card-body p-0">
                    <div class="d-flex justify-content-between align-items-center p-3">
                        <h5 class="font-weight-bold">{{ $pageTitle ?? __('message.mobile_app_settings') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12">
                            <ul class="nav flex-column nav-pills me-3 tabslink" id="tabs-text" role="tablist">
                                <li class="nav-item">
                                    <a href="javascript:void(0)"
                                        data-href="{{ route('app-settings-layout') }}?page=home-page-banner-settings"
                                        data-target=".paste_here"
                                        class="nav-link {{ $page == 'home-page-banner-settings' ? 'active' : '' }}"
                                        data-toggle="tabajax" rel="tooltip">
                                        {{ __('message.mobile_home_page_banner') }} </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12">
                            <div class="tab-content" id="pills-tabContent-1">
                                <div class="tab-pane active p-1">
                                    <div class="paste_here"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
