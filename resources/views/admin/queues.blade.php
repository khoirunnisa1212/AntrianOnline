<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Panel Admin - Sistem Antrian</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #16a085;
            --light-bg: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .main-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header-title {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header-title i {
            font-size: 1.5rem;
        }
        
        .header-title h4 {
            margin: 0;
            font-weight: 600;
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-outline-light {
            border-width: 2px;
            font-weight: 500;
        }
        
        .admin-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        .card-header {
            background: var(--primary-color);
            color: white;
            padding: 20px 25px;
            text-align: center;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Current Queue Display */
        .current-queue-section {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px dashed #e0e0e0;
            margin-bottom: 25px;
        }
        
        .current-label {
            color: #6c757d;
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .current-number {
            font-size: 100px;
            font-weight: bold;
            color: var(--primary-color);
            line-height: 1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .current-customer {
            color: #6c757d;
            font-size: 1.1rem;
            margin-top: 10px;
        }
        
        /* Navigation Buttons */
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .btn-nav {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid;
            transition: all 0.3s;
        }
        
        .btn-prev {
            background: var(--warning-color);
            border-color: var(--warning-color);
            color: white;
        }
        
        .btn-prev:hover {
            background: #e67e22;
            transform: scale(1.05);
        }
        
        .btn-next {
            background: var(--success-color);
            border-color: var(--success-color);
            color: white;
        }
        
        .btn-next:hover {
            background: #229954;
            transform: scale(1.05);
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .btn-add {
            background: var(--secondary-color);
            border: none;
            color: white;
        }
        
        .btn-add:hover {
            background: #2980b9;
        }
        
        .btn-reset {
            background: var(--danger-color);
            border: none;
            color: white;
        }
        
        .btn-reset:hover {
            background: #c0392b;
        }
        
        /* Stats */
        .stats-section {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .stat-badge {
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
        }
        
        /* Queue List */
        .queue-list-section {
            border-top: 2px solid #e0e0e0;
            padding-top: 20px;
        }
        
        .queue-list-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .queue-list {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
        }
        
        .queue-item {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }
        
        .queue-item:last-child {
            border-bottom: none;
        }
        
        .queue-item:hover {
            background: #f8f9fa;
        }
        
        .queue-item.waiting {
            background: #fff8e1;
        }
        
        .queue-item.called {
            background: #d5f5e3;
        }
        
        .queue-item.completed {
            background: #f8f9fa;
            opacity: 0.7;
        }
        
        .queue-number {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .queue-name {
            color: #6c757d;
            margin-left: 10px;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .waiting-badge {
            background: #ffc107;
            color: #000;
        }
        
        .called-badge {
            background: #27ae60;
            color: #fff;
        }
        
        .completed-badge {
            background: #95a5a6;
            color: #fff;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .current-number {
                font-size: 70px;
            }
            
            .btn-nav {
                width: 60px;
                height: 60px;
                font-size: 18px;
            }
            
            .nav-buttons {
                gap: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .current-number {
                font-size: 50px;
            }
            
            .btn-nav {
                width: 50px;
                height: 50px;
                font-size: 16px;
            }
            
            .queue-item {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <div class="header-title">
                <i class="fas fa-tasks"></i>
                <h4>Panel Admin - Sistem Antrian</h4>
            </div>
            <div class="header-actions">
                <a href="/" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-home me-1"></i> Lihat Halaman Utama
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Card -->
        <div class="admin-card">
            <div class="card-header">
                <h5><i class="fas fa-clipboard-list me-2"></i>Pengelolaan Antrian</h5>
            </div>
            
            <div class="card-body">
                <!-- Current Queue Display -->
                <div class="current-queue-section">
                    <div class="current-label">Nomor Antrian Saat Ini</div>
                    <div class="current-number" id="currentNumber">-</div>
                    <div class="current-customer" id="customerName"></div>
                </div>

                <!-- Navigation Buttons -->
                <div class="nav-buttons">
                    <button class="btn btn-nav btn-prev" onclick="prevQueue()" title="Antrian Sebelumnya">
                        <i class="fas fa-step-backward"></i>
                    </button>
                    <button class="btn btn-nav btn-next" onclick="nextQueue()" title="Panggil Berikutnya">
                        <i class="fas fa-step-forward"></i>
                    </button>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="btn btn-action btn-add" onclick="addQueue()">
                        <i class="fas fa-plus-circle"></i> Tambah Antrian
                    </button>
                    <button class="btn btn-action btn-reset" onclick="resetQueues()">
                        <i class="fas fa-redo"></i> Reset Semua
                    </button>
                </div>

                <!-- Stats -->
                <div class="stats-section">
                    <span class="badge stat-badge bg-warning" id="waitingCount">
                        <i class="fas fa-clock me-1"></i> Menunggu: 0
                    </span>
                </div>

                <!-- Queue List -->
                <div class="queue-list-section">
                    <h6 class="queue-list-title">
                        <i class="fas fa-list"></i> Daftar Antrian
                    </h6>
                    <div class="queue-list" id="queueList">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Memuat data antrian...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3 text-white-50 small">
            &copy; {{ date('Y') }} Sistem Antrian Online - Portal Admin
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Get CSRF token from meta tag
        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        }

        // Fetch queue data
        async function fetchQueues() {
            try {
                const response = await fetch('/api/queues');
                const data = await response.json();

                // Update current number
                const currentElement = document.getElementById('currentNumber');
                const customerNameElement = document.getElementById('customerName');

                if (data.current_queue) {
                    currentElement.textContent = data.current_queue.queue_number;
                    customerNameElement.textContent = data.current_queue.customer_name || '';
                } else {
                    currentElement.textContent = '-';
                    customerNameElement.textContent = 'Tidak ada antrian aktif';
                }

                // Update waiting count
                document.getElementById('waitingCount').innerHTML = 
                    `<i class="fas fa-clock me-1"></i> Menunggu: ${data.waiting_count}`;

                // Update queue list
                const queueListElement = document.getElementById('queueList');

                if (data.queues.length === 0) {
                    queueListElement.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Tidak ada antrian</p>
                        </div>
                    `;
                } else {
                    let html = '';
                    data.queues.forEach(queue => {
                        let badge = '';
                        let statusClass = '';

                        switch(queue.status) {
                            case 'waiting':
                                badge = '<span class="badge status-badge waiting-badge">Menunggu</span>';
                                statusClass = 'waiting';
                                break;
                            case 'called':
                                badge = '<span class="badge status-badge called-badge">Dipanggil</span>';
                                statusClass = 'called';
                                break;
                            case 'completed':
                                badge = '<span class="badge status-badge completed-badge">Selesai</span>';
                                statusClass = 'completed';
                                break;
                        }

                        html += `
                            <div class="queue-item ${statusClass}">
                                <div>
                                    <span class="queue-number">No. ${queue.queue_number}</span>
                                    ${queue.customer_name ? `<span class="queue-name">- ${queue.customer_name}</span>` : ''}
                                </div>
                                ${badge}
                            </div>
                        `;
                    });
                    queueListElement.innerHTML = html;
                }
            } catch (error) {
                console.error('Error fetching queues:', error);
            }
        }

        // Next queue
        async function nextQueue() {
            try {
                const response = await fetch('/api/queues/next', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    }
                });
                const data = await response.json();
                alert(data.message);
                fetchQueues();
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memanggil antrian');
            }
        }

        // Previous queue
        async function prevQueue() {
            try {
                const response = await fetch('/api/queues/prev', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    }
                });
                const data = await response.json();
                alert(data.message);
                fetchQueues();
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat kembali ke antrian sebelumnya');
            }
        }

        // Add queue
        async function addQueue() {
            const name = prompt('Masukkan nama pelanggan (opsional):');
            try {
                const response = await fetch('/api/queues', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ customer_name: name || '' })
                });
                const data = await response.json();
                alert(data.message);
                fetchQueues();
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menambah antrian');
            }
        }

        // Reset queues
        async function resetQueues() {
            if (confirm('Apakah Anda yakin ingin mereset semua antrian? Semua data akan dihapus.')) {
                try {
                    const response = await fetch('/api/queues/reset', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken()
                        }
                    });
                    const data = await response.json();
                    alert(data.message);
                    fetchQueues();
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mereset antrian');
                }
            }
        }

        // Initial fetch
        fetchQueues();

        // Poll every 3 seconds for real-time updates
        setInterval(fetchQueues, 3000);
    </script>
</body>
</html>
