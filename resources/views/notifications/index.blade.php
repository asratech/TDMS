@extends('layouts.sneat')

@section('title', 'Notifikasi - Peminjaman Test Drive')

@push('styles')
<style>
.notification-item {
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.notification-item:hover {
    background-color: #f8f9fc;
    transform: translateX(2px);
}

.notification-item.unread {
    background-color: #f8f9ff;
    border-left-color: #696cff;
}

.notification-item.overdue {
    border-left-color: #ff3e1d;
    background-color: #fff5f5;
}

.notification-item.overdue:hover {
    background-color: #ffebee;
}

.notification-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.priority-urgent {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 62, 29, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 62, 29, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 62, 29, 0);
    }
}

.filter-tabs .nav-link {
    border-radius: 20px;
    margin-right: 0.5rem;
    font-weight: 500;
}

.filter-tabs .nav-link.active {
    background-color: #696cff;
    border-color: #696cff;
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.notification-icon.overdue {
    background-color: #ffebee;
    color: #d32f2f;
}

.notification-icon.reminder {
    background-color: #e3f2fd;
    color: #1976d2;
}

.notification-icon.general {
    background-color: #f3e5f5;
    color: #7b1fa2;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-bell me-2"></i>
                    Notifikasi
                </h5>
                <div class="d-flex gap-2">
                    <span class="badge bg-info">{{ $counts['total'] }} Total</span>
                    @if($counts['unread'] > 0)
                        <span class="badge bg-warning">{{ $counts['unread'] }} Belum Dibaca</span>
                    @endif
                    @if($counts['overdue'] > 0)
                        <span class="badge bg-danger priority-urgent">{{ $counts['overdue'] }} Terlambat</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Filter Tabs -->
                <ul class="nav nav-pills filter-tabs mb-4" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ !request('type') && !request('status') ? 'active' : '' }}" 
                           href="{{ route('notifications.index') }}">
                            <i class="fas fa-list me-1"></i>
                            Semua
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('status') == 'unread' ? 'active' : '' }}" 
                           href="{{ route('notifications.index', ['status' => 'unread']) }}">
                            <i class="fas fa-envelope me-1"></i>
                            Belum Dibaca
                            @if($counts['unread'] > 0)
                                <span class="badge bg-warning ms-1">{{ $counts['unread'] }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('type') == 'overdue_reminder' ? 'active' : '' }}" 
                           href="{{ route('notifications.index', ['type' => 'overdue_reminder']) }}">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Terlambat
                            @if($counts['overdue'] > 0)
                                <span class="badge bg-danger ms-1">{{ $counts['overdue'] }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('type') == 'return_reminder' ? 'active' : '' }}" 
                           href="{{ route('notifications.index', ['type' => 'return_reminder']) }}">
                            <i class="fas fa-clock me-1"></i>
                            Pengingat
                        </a>
                    </li>
                </ul>

                <!-- Action Buttons -->
                @if($counts['unread'] > 0)
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="markAllAsRead()">
                            <i class="fas fa-check-double me-1"></i>
                            Tandai Semua Sebagai Dibaca
                        </button>
                    </div>
                @endif

                <!-- Notifications List -->
                @if($notifications->count() > 0)
                    <div class="list-group">
                        @foreach($notifications as $notification)
                            <div class="list-group-item notification-item {{ !$notification->isRead() ? 'unread' : '' }} {{ $notification->isOverdue() ? 'overdue' : '' }}">
                                <div class="d-flex align-items-start">
                                    <!-- Notification Icon -->
                                    <div class="notification-icon {{ $notification->type == 'overdue_reminder' ? 'overdue' : ($notification->type == 'return_reminder' ? 'reminder' : 'general') }} me-3">
                                        @switch($notification->type)
                                            @case('overdue_reminder')
                                                <i class="fas fa-exclamation-triangle"></i>
                                                @break
                                            @case('return_reminder')
                                                <i class="fas fa-clock"></i>
                                                @break
                                            @default
                                                <i class="fas fa-bell"></i>
                                        @endswitch
                                    </div>

                                    <!-- Notification Content -->
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="mb-1 {{ !$notification->isRead() ? 'fw-bold' : '' }}">
                                                {{ $notification->title }}
                                            </h6>
                                            <div class="d-flex gap-1">
                                                <span class="badge {{ $notification->priority_badge }} notification-badge">
                                                    {{ ucfirst($notification->priority) }}
                                                </span>
                                                @if(!$notification->isRead())
                                                    <span class="badge bg-primary notification-badge">Baru</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <p class="mb-2 text-muted">{{ $notification->message }}</p>
                                        
                                        @if($notification->loanRequest)
                                            <div class="mb-2">
                                                <small class="text-info">
                                                    <i class="fas fa-car me-1"></i>
                                                    {{ $notification->loanRequest->vehicle->vehicle_type ?? 'N/A' }} 
                                                    ({{ $notification->loanRequest->vehicle->license_plate ?? 'N/A' }})
                                                    - No. {{ $notification->loanRequest->transaction_number }}
                                                </small>
                                            </div>
                                        @endif

                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $notification->time_ago }}
                                            </small>
                                            
                                            <div class="btn-group btn-group-sm">
                                                @if(!$notification->isRead())
                                                    <button type="button" class="btn btn-outline-primary" 
                                                            onclick="markAsRead({{ $notification->id }})">
                                                        <i class="fas fa-check me-1"></i>
                                                        Tandai Dibaca
                                                    </button>
                                                @endif
                                                
                                                @if($notification->loanRequest)
                                                    <a href="{{ route('loans.show', $notification->loanRequest) }}" 
                                                       class="btn btn-outline-info">
                                                        <i class="fas fa-eye me-1"></i>
                                                        Lihat Detail
                                                    </a>
                                                @endif
                                                
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="deleteNotification({{ $notification->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($notifications->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $notifications->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada notifikasi</h5>
                        <p class="text-muted">
                            @if(request('status') == 'unread')
                                Semua notifikasi sudah dibaca.
                            @elseif(request('type'))
                                Tidak ada notifikasi dengan tipe ini.
                            @else
                                Anda belum memiliki notifikasi.
                            @endif
                        </p>
                        @if(request()->hasAny(['type', 'status']))
                            <a href="{{ route('notifications.index') }}" class="btn btn-primary">
                                <i class="fas fa-list me-1"></i>
                                Lihat Semua Notifikasi
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Mark single notification as read
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-as-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            throw new Error(data.error || 'Terjadi kesalahan yang tidak diketahui.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menandai notifikasi sebagai dibaca: ' + error.message);
    });
}

// Mark all notifications as read
function markAllAsRead() {
    if (confirm('Tandai semua notifikasi sebagai dibaca?')) {
        // Show loading state
        const button = event.target;
        const originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memproses...';

        fetch('/notifications/mark-all-as-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success message
                alert(data.message || 'Semua notifikasi berhasil ditandai sebagai dibaca.');
                location.reload();
            } else {
                throw new Error(data.error || 'Terjadi kesalahan yang tidak diketahui.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menandai semua notifikasi sebagai dibaca: ' + error.message);

            // Restore button state
            button.disabled = false;
            button.innerHTML = originalText;
        });
    }
}

// Delete notification
function deleteNotification(notificationId) {
    if (confirm('Hapus notifikasi ini?')) {
        fetch(`/notifications/${notificationId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus notifikasi.');
        });
    }
}

// Auto-refresh notification count every 30 seconds
setInterval(function() {
    fetch('/notifications/unread-count')
        .then(response => response.json())
        .then(data => {
            // Update notification badge in navbar if exists
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error fetching notification count:', error);
        });
}, 30000);
</script>
@endpush
