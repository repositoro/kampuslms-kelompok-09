<x-layout title="Notifikasi">
    <x-page-header title="Notifikasi" subtitle="Pemberitahuan aktivitas perkuliahan Anda.">
        <x-slot:actions>
            @if ($notifications->whereNull('read_at')->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button class="button button--secondary" type="submit">Tandai semua dibaca</button>
                </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    @php
        $notificationGroups = $notifications->getCollection()->groupBy(function ($notification) {
            if ($notification->created_at->isToday()) {
                return 'Hari ini';
            }

            if ($notification->created_at->isYesterday()) {
                return 'Kemarin';
            }

            return $notification->created_at->locale('id')->translatedFormat('l, d F Y');
        });
    @endphp

    @forelse ($notificationGroups as $day => $groupNotifications)
        <section class="notification-groups" aria-labelledby="notification-day-{{ $loop->index }}">
            <div>
                <h2 id="notification-day-{{ $loop->index }}">{{ $day }}</h2>
                <div class="calendar-agenda-card">
                    @foreach ($groupNotifications as $notification)
                        <article class="notification-row {{ !$notification->read_at ? 'is-unread' : '' }}">
                            @if (!$notification->read_at)
                                <span class="unread-dot" aria-label="Belum dibaca"></span>
                            @else
                                <span aria-hidden="true"></span>
                            @endif
                            <div>
                                <h3>{{ $notification->data['title'] ?? ($notification->data['message'] ?? 'Pemberitahuan') }}</h3>
                                <p>
                                    {{ $notification->data['course_name'] ?? '' }}
                                    @if (isset($notification->data['due_at']))
                                        · Tenggat {{ \Carbon\Carbon::parse($notification->data['due_at'])->translatedFormat('d M Y, H:i') }}
                                    @endif
                                </p>
                                <p>{{ $notification->created_at->translatedFormat('H:i') }} · {{ $notification->read_at ? 'Dibaca' : 'Belum dibaca' }}</p>
                            </div>
                            <div class="notification-actions cluster">
                                @if (isset($notification->data['url']))
                                    <a class="button button--secondary button--small" href="{{ $notification->data['url'] }}">Buka</a>
                                @endif
                                @if (!$notification->read_at)
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="button button--secondary button--small" type="submit">Tandai dibaca</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @empty
        <x-empty-state title="Belum ada notifikasi" description="Pemberitahuan baru akan muncul di sini." />
    @endforelse

    <div class="notification-pagination">
        {{ $notifications->links() }}
    </div>
</x-layout>
