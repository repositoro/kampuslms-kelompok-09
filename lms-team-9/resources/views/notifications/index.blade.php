<x-layout title="Daftar Notifikasi">
    <x-page-header title="Daftar Notifikasi" subtitle="Pemberitahuan aktivitas perkuliahan Anda.">
        <x-slot:actions>
            @if ($notifications->whereNull('read_at')->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button class="button button--secondary" type="submit">Tandai semua sudah dibaca</button>
                </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    <x-card title="Notifikasi Saya">
        @forelse ($notifications as $notification)
            <div class="list-row notification-item {{ !$notification->read_at ? 'is-unread' : '' }}">
                <div class="notification-content">
                    <div class="notification-meta">
                        <x-badge :variant="$notification->read_at ? 'neutral' : 'info'">
                            {{ $notification->read_at ? 'Dibaca' : 'Baru' }}
                        </x-badge>
                        <span class="muted notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>

                    <h4 class="notification-title">{{ $notification->data['title'] ?? ($notification->data['message'] ?? 'Pemberitahuan') }}</h4>
                    <p class="muted notification-details">
                        {{ $notification->data['course_name'] ?? '' }}
                        @if (isset($notification->data['due_at']))
                            · Tenggat: {{ \Carbon\Carbon::parse($notification->data['due_at'])->translatedFormat('d M Y, H:i') }}
                        @endif
                    </p>
                </div>

                <div class="notification-actions">
                    @if (isset($notification->data['url']))
                        @php
                            $notificationUrl = match ($notification->data['type'] ?? null) {
                                'assignment_published', 'grade_recorded' => isset($notification->data['assignment_id'])
                                    ? route('mahasiswa.assignments.show', $notification->data['assignment_id'])
                                    : null,
                                default => $notification->data['url'],
                            };
                        @endphp
                        @if ($notificationUrl)
                            <a class="button button--secondary button--small" href="{{ $notificationUrl }}">Buka</a>
                        @endif
                    @endif

                    @if (!$notification->read_at)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="button button--primary button--small" type="submit">Tandai dibaca</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada notifikasi" />
        @endforelse

        <div class="notification-pagination">
            {{ $notifications->links() }}
        </div>
    </x-card>
</x-layout>
