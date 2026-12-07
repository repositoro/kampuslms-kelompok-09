<x-layout title="Kalender Akademik">
    <x-page-header title="Kalender" subtitle="Tenggat tugas dan acara akademik dalam satu tampilan.">
        <x-slot:actions>
            <a class="button button--primary" href="{{ route('calendar.export.excel', request()->query()) }}">Ekspor ke Excel</a>
            <a class="button button--secondary" href="{{ route('calendar.export') }}">Ekspor .ics</a>
            @if (auth()->user()->role === 'admin')
                <a class="button button--primary" href="{{ route('admin.academic-events.create') }}">Acara baru</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <section class="calendar" aria-label="Kalender akademik">
        <div class="calendar-toolbar">
            <form class="calendar-filter" action="{{ route('calendar.index') }}" method="GET">
                <div class="calendar-control">
                    <label for="calendar-course">Mata kuliah</label>
                    <select class="form-control" id="calendar-course" name="course_id">
                        <option value="">Semua mata kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) $selectedCourseId === (string) $course->id)>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="calendar-control">
                    <label for="calendar-view">Tampilan</label>
                    <select class="form-control" id="calendar-view" name="view">
                        <option value="month" @selected($view === 'month')>Bulanan</option>
                        <option value="day" @selected($view === 'day')>Harian</option>
                    </select>
                </div>
                <div class="calendar-control">
                    <label for="calendar-date">Tanggal</label>
                    <input class="form-control" id="calendar-date" name="date" type="date" value="{{ $selectedDate->format('Y-m-d') }}">
                </div>
                <div class="calendar-control">
                    <label for="calendar-month">Bulan dan tahun</label>
                    <input class="form-control" id="calendar-month" name="month" type="month" value="{{ $month->format('Y-m') }}">
                </div>
                <button class="button button--secondary" type="submit">Terapkan</button>
            </form>

            <nav class="calendar-month-nav" aria-label="Navigasi kalender">
                <a href="{{ route('calendar.index', $previousPeriodQuery) }}">
                    <span aria-hidden="true">&larr;</span> {{ $previousPeriodTitle }}
                </a>
                <h2>{{ $periodTitle }}</h2>
                <a href="{{ route('calendar.index', $nextPeriodQuery) }}">
                    {{ $nextPeriodTitle }} <span aria-hidden="true">&rarr;</span>
                </a>
            </nav>
        </div>

        <div class="calendar-scroll">
            <div class="calendar-grid {{ $view === 'day' ? 'calendar-grid--day' : '' }}" role="grid" aria-label="{{ $periodTitle }}">
                @if ($view === 'month')
                    @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $weekday)
                        <div class="calendar-weekday" role="columnheader">{{ $weekday }}</div>
                    @endforeach
                @endif

                @foreach ($days as $day)
                    @php
                        $date = $day['date'];
                        $isCurrentMonth = $date->month === $month->month;
                        $isToday = $date->isToday();
                        $isSelectedDate = $date->isSameDay($selectedDate);
                    @endphp
                    <div
                        class="calendar-day {{ $isCurrentMonth ? '' : 'calendar-day--outside' }} {{ $isToday ? 'calendar-day--today' : '' }} {{ $isSelectedDate ? 'calendar-day--selected' : '' }}"
                        role="gridcell"
                        @if ($isToday) aria-current="date" @endif
                    >
                        <a class="calendar-day-link" href="{{ route('calendar.index', ['view' => 'day', 'date' => $date->toDateString(), 'month' => $month->format('Y-m'), 'course_id' => $selectedCourseId]) }}" aria-label="Lihat agenda {{ $date->locale('id')->translatedFormat('l, d F Y') }}" @if($isSelectedDate) aria-current="date" @endif>
                            <time class="calendar-date" datetime="{{ $date->toDateString() }}">{{ $date->day }}</time>
                        </a>
                        <ul class="calendar-events">
                            @foreach ($day['assignments'] as $assignment)
                                @php
                                    $dotClass = $assignment->due_at->isPast()
                                        ? 'calendar-event-dot--urgent'
                                        : ($assignment->due_at->lessThanOrEqualTo(now()->addDays(3)) ? 'calendar-event-dot--soon' : '');
                                @endphp
                                <li>
                                    <a class="calendar-event" href="{{ route($assignmentRoute, $assignment) }}">
                                        <span class="calendar-event-dot {{ $dotClass }}" aria-hidden="true"></span>
                                        <span class="calendar-event-content">
                                            <span class="calendar-event-title">{{ $assignment->title }}</span>
                                            <span class="calendar-event-course">{{ $assignment->course->code }} · {{ $assignment->due_at->translatedFormat('H:i') }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                            @foreach ($day['events'] as $event)
                                <li>
                                    <div class="calendar-event calendar-event--academic" title="{{ $event->description }}">
                                        <span class="calendar-event-dot" aria-hidden="true"></span>
                                        <span class="calendar-event-content">
                                            <span class="calendar-event-title">{{ $event->title }}</span>
                                            <span class="calendar-event-course">
                                                {{ $event->start_at->translatedFormat('H:i') }}
                                                @if ($event->location) · {{ $event->location }} @endif
                                            </span>
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
        @if ($assignments->isEmpty() && $events->isEmpty())
            <p class="calendar-empty">
                {{ $courses->isEmpty() ? 'Belum ada mata kuliah atau acara untuk ditampilkan.' : ($view === 'day' ? 'Tidak ada agenda pada tanggal ini.' : 'Tidak ada agenda pada rentang tanggal ini.') }}
            </p>
        @endif
    </section>

    @php
        $selectedAssignments = $assignments->get($selectedDate->toDateString(), collect());
        $selectedEvents = $events->get($selectedDate->toDateString(), collect());
    @endphp
    <section class="calendar-agenda" aria-labelledby="selected-agenda-title">
        <h2 id="selected-agenda-title">Agenda · {{ $selectedDate->locale('id')->translatedFormat('l, d F Y') }}</h2>
        <div class="calendar-agenda-card agenda-list">
            @forelse ($selectedAssignments as $assignment)
                <a class="agenda-row" href="{{ route($assignmentRoute, $assignment) }}">
                    <div>
                        <span class="course-code">{{ $assignment->course->code }}</span>
                        <h3>{{ $assignment->title }}</h3>
                        <p>{{ $assignment->course->name }} · Tenggat {{ $assignment->due_at->translatedFormat('H:i') }}</p>
                    </div>
                    <span class="status-indicator {{ $assignment->due_at->isPast() ? 'status-indicator--urgent' : ($assignment->due_at->lessThanOrEqualTo(now()->addDays(3)) ? 'status-indicator--soon' : '') }}">
                        {{ $assignment->due_at->isPast() ? 'Terlewat' : 'Tenggat tugas' }}
                    </span>
                </a>
            @empty
                @if ($selectedEvents->isEmpty())
                    <p class="muted">Tidak ada agenda pada tanggal ini.</p>
                @endif
            @endforelse
            @foreach ($selectedEvents as $event)
                <div class="agenda-row">
                    <div>
                        <span class="course-code">Acara akademik</span>
                        <h3>{{ $event->title }}</h3>
                        <p>{{ $event->start_at->translatedFormat('H:i') }}@if($event->location) · {{ $event->location }}@endif</p>
                    </div>
                    <span class="status-indicator">Agenda</span>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
