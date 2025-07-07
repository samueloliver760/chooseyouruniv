<ul class="list-group">
    <li class="list-group-item" {{ \Request::segment(1) == 'home' ? 'active' : '' }}>
        <a href="{{ url('/') }}">
            <span class="fa fa-home" data-toggle="tooltip" title="Dashboard"></span>
            <span class="list-group-item-value">{{ __('navsidebar.dashboard') }}</span>
        </a>
    </li>
    @if (auth()->user() && auth()->user()->authorize('master_data'))
        <li class="list-group-item secondary-nav-item-pf {{ in_array(\Request::segment(1), ['university', 'category', 'score', 'student']) ? 'active' : '' }}"
        data-target: "#master-data">
        <a>
            <span class="fa fa-bookmark" data-toggle="tooltip" title="Master Data"></span>
            <span class="list-group-item-value">{{ __('navsidebar.masterdata') }}</span>
        </a>
        <div id="master-data" class="nav-pf-secondary-nav">
            <div class="nav-item-pf-header">
                <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                <span>{{ __('navsidebar.masterdata') }}</span>
            </div>
            <ul class="list-group">
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#user">
                    <a>
                        <span class="list-group-item-value">{{ __('navsidebar.user') }}</span>
                    </a>

                    <div id="user" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>{{ __('navsidebar.user') }}</span>
                        </div>

                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('student.index'))
                            <li class="list-group-item {{ \Request::segment(1) == 'student' ? 'active' : '' }}">
                                <a href="{{ url('/student') }}">
                                    <span class="list-group-item-value">{{ __('navsidebar.student') }}</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('teacher.index'))
                            <li class="list-group-item {{ \Request::segment(1) == 'teacher' ? 'active' : '' }}">
                                <a href="{{ url('/teacher') }}">
                                    <span class="list-group-item-value">{{ __('navsidebar.teacher') }}</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#location">
                    <a>
                        <span class="list-group-item-value">{{ __('navsidebar.location') }}</span>
                    </a>

                    <div id="location" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>{{ __('navsidebar.location') }}</span>
                        </div>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('province.index'))
                            <li class="list-group-item {{ \Request::segment(1) == 'region' ? 'active' : '' }}">
                                <a href="{{ url('/province') }}">
                                    <span class="list-group-item-value">{{ __('navsidebar.province') }}</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('city.index'))
                            <li class="list-group-item {{ \Request::segment(1) == 'city' ? 'active' : '' }}">
                                <a href="{{ url('/city') }}">
                                    <span class="list-group-item-value">{{ __('navsidebar.city') }}</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                <li class="list-group-item tertiary-nav-item-pf {{ in_array(\Request::segment(1), ['configuration']) ? 'active' : '' }}"
                    data-target="#university">
                    <a>
                        <span class="list-group-item-value">{{ __('navsidebar.university') }}</span>
                    </a>
                    <div id="user" class="nav-pf-tertiary-nav">
                        <div class="nav-item-pf-header">
                            <a class="tertiary-collapse-toggle-pf" data-toggle="collapse-tertiary-nav"></a>
                            <span>{{ __('navsidebar.university') }}</span>
                        </div>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('university.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'university' ? 'active' : '' }}">
                                    <a href="{{ url('/university') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.university') }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('major.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'major' ? 'active' : '' }}">
                                    <a href="{{ url('/major') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.major') }}</span>
                                    </a>
                                </li>
                            @endif                           
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('univ_major.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'univ_major' ? 'active' : '' }}">
                                    <a href="{{ url('/univ_major') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.univ_major') }}</span>
                                    </a>
                                </li>
                            @endif                           
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('scholarship.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'scholarship' ? 'active' : '' }}">
                                    <a href="{{ url('/scholarship') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.scholarship') }}</span>
                                    </a>
                                </li>
                            @endif                           
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('univ_scholarship.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'univ_scholarship' ? 'active' : '' }}">
                                    <a href="{{ url('/univ_scholarship') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.univ_scholarship') }}</span>
                                    </a>
                                </li>
                            @endif                           
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('admission_path.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'admission_path' ? 'active' : '' }}">
                                    <a href="{{ url('/admission_path') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.admission_path') }}</span>
                                    </a>
                                </li>
                            @endif                           
                        </ul>
                        <ul class="list-group">
                            @if (auth()->user() && auth()->user()->authorize('univ_admission_path.index'))
                                <li class="list-group-item {{ \Request::segment(1) == 'univ_admission_path' ? 'active' : '' }}">
                                    <a href="{{ url('/univ_admission_path') }}">
                                        <span class="list-group-item-value">{{ __('navsidebar.univ_admission_path') }}</span>
                                    </a>
                                </li>
                            @endif                           
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        </li>
    @endif

    @if (auth()->user() && auth()->user()->authorize('recommendation'))
        <li class="list-group-item secondary-nav-item-pf {{ in_array(\Request::segment(1), ['calculation_rs', 'result_report']) ? 'active' : '' }}"
        data-target: "#master-data">
            <a>
                <span class="fa fa-university data-toggle="tooltip" title="Recommendation"></span>
                <span class="list-group-item-value">{{ __('navsidebar.recommendation_system') }}</span>
            </a>
            <div id="master-data" class="nav-pf-secondary-nav">
                <div class="nav-item-pf-header">
                    <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                    <span>{{ __('navsidebar.recommendation_system') }}</span>
                </div>

                <ul class="list-group">
                    @if (auth()->user() && auth()->user()->authorize('calculation_rs.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'calculation_rs' ? 'active' : '' }}">
                            <a href="{{ url('/calculation_rs') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.calculation_rs') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user() && auth()->user()->authorize('result_recommendation.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'result_report' ? 'active' : '' }}">
                            <a href="{{ url('/calculation_rs/result_report') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.result_report') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user() && auth()->user()->authorize('log_awal.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'log_awal' ? 'active' : '' }}">
                            <a href="{{ url('/calculation_rs/log_awal') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.log_awal') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user() && auth()->user()->authorize('log_haversine.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'log_haversine' ? 'active' : '' }}">
                            <a href="{{ url('/calculation_rs/log_haversine') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.log_haversine') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user() && auth()->user()->authorize('log_topsis.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'log_topsis' ? 'active' : '' }}">
                            <a href="{{ url('/calculation_rs/log_topsis') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.log_topsis') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (auth()->user() && auth()->user()->authorize('student_preference.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'student_preference' ? 'active' : '' }}">
                            <a href="{{ url('/calculation_rs/log_student_preference') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.student_preference') }}</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </ul>
    @endif

    @if (auth()->user() && auth()->user()->authorize('consult_schedule'))
        <li class="list-group-item secondary-nav-item-pf {{ in_array(\Request::segment(1), ['availability', 'schedule']) ? 'active' : '' }}"
        data-target: "#consult_schedule-data">
            <a>
                <span class="fa fa-calendar data-toggle="tooltip" title="Schedule"></span>
                <span class="list-group-item-value">{{ __('navsidebar.schedule') }}</span>
            </a>
            <div id="master-data" class="nav-pf-secondary-nav">
                <div class="nav-item-pf-header">
                    <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                    <span>{{ __('navsidebar.schedule') }}</span>
                </div>

                <ul class="list-group">
                    @if (auth()->user() && auth()->user()->authorize('schedule_availability.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'schedule_availability' ? 'active' : '' }}">
                            <a href="{{ url('/schedule_availability') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.schedule_availability') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user() && auth()->user()->authorize('consult_schedule.index'))
                        <li class="list-group-item {{ \Request::segment(1) == 'schedule_list' ? 'active' : '' }}">
                            <a href="{{ url('/consult_schedule') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.schedule_list') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user() && auth()->user()->authorize('consult_schedule.scheduled'))
                        <li class="list-group-item {{ \Request::segment(1) == 'schedule_list' ? 'active' : '' }}">
                            <a href="{{ url('/scheduled_consult') }}">
                                <span class="list-group-item-value">{{ __('navsidebar.scheduled_consult') }}</span>
                            </a>
                        </li>
                    @endif

                </ul>
            </div>
        </ul>
    @endif

    @if (auth()->user() && auth()->user()->authorize('consult_note'))
        <li class="list-group-item" {{ \Request::segment(1) == 'consult_note' ? 'active' : '' }}>
            <a href="{{ url('/consult_note') }}">
                <span class="fa fa-sticky-note" data-toggle="tooltip" title="Dashboard"></span>
                <span class="list-group-item-value">{{ __('navsidebar.consult_note') }}</span>
            </a>
        </li>
    @endif

    @if (auth()->user() && auth()->user()->authorize('configuration'))
        <li class="list-group-item secondary-nav-item-pf {{ in_array(\Request::segment(1), ['university', 'category', 'score', 'student']) ? 'active' : '' }}"
        data-target: "#configuration">
        <a>
            <span class="fa fa-cog" data-toggle="tooltip" title="Master Data"></span>
            <span class="list-group-item-value">{{ __('navsidebar.configuration') }}</span>
        </a>
        <div id="master-data" class="nav-pf-secondary-nav">
            <div class="nav-item-pf-header">
                <a data-toggle="collapse-secondary-nav" class="secondary-collapse-toggle-pf"></a>
                <span>{{ __('navsidebar.configuration') }}</span>
            </div>

            <ul class="list-group">
                    @if (auth()->user() && auth()->user()->authorize('configuration.index'))
                    <li class="list-group-item {{ \Request::segment(1) == 'configuration' ? 'active' : '' }}">
                        <a href="{{ url('/configuration') }}">
                            <span class="list-group-item-value">{{ __('navsidebar.configuration') }}</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user() && auth()->user()->authorize('user.index'))
                    <li class="list-group-item {{ \Request::segment(1) == 'user' ? 'active' : '' }}">
                        <a href="{{ url('/user') }}">
                            <span class="list-group-item-value">{{ __('navsidebar.user') }}</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user() && auth()->user()->authorize('role.index'))
                    <li class="list-group-item {{ \Request::segment(1) == 'role' ? 'active' : '' }}">
                        <a href="{{ url('/role') }}">
                            <span class="list-group-item-value">{{ __('navsidebar.role') }}</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        </li>
    @endif
</ul>