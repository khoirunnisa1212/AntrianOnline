<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Antrian Online - Sistem Antrian Perusahaan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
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
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Header */
        .app-header {
            text-align: center;
            color: white;
            margin-bottom: 25px;
        }
        
        .app-header .logo {
            width: 90px;
            height: 90px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 36px;
        }
        
        .app-header h1 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 5px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .app-header p {
            opacity: 0.9;
            font-size: 1rem;
        }
        
        /* Main Card */
        .queue-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .card-header {
            background: var(--primary-color);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .card-header h4 {
            margin: 0;
            font-weight: 600;
        }
        
        .card-body {
            padding: 30px;
        }
        
        /* Current Number Display */
        .current-section {
            text-align: center;
            padding: 30px 0;
            border-bottom: 2px dashed #e0e0e0;
            margin-bottom: 25px;
        }
        
        .current-label {
            color: #6c757d;
            font-size: 1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }
        
        .current-number {
            font-size: 120px;
            font-weight: bold;
            color: var(--primary-color);
            line-height: 1;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.15);
        }
        
        .current-customer {
            color: #6c757d;
            font-size: 1.2rem;
            margin-top: 15px;
            font-weight: 500;
        }
        
        /* Status Section */
        .status-section {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .status-badge {
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .waiting-badge {
            background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
            color: #000;
        }
        
        .no-queue-badge {
            background: #e0e0e0;
            color: #666;
        }
        
        /* Queue List */
        .queue-list-section {
            border-top: 2px solid #e0e0e0;
            padding-top: 25px;
        }
        
        .queue-list-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }
        
        .queue-list {
            max-height: 280px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            background: #fafafa;
        }
        
        .queue-item {
            padding: 14px 18px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s;
        }
        
        .queue-item:last-child {
            border-bottom: none;
        }
        
        .queue-item:hover {
            background: #f0f0f0;
        }
        
        .queue-item.waiting {
            background: #fffde7;
        }
        
        .queue-item.called {
            background: #e8f5e9;
        }
        
        .queue-item.completed {
            background: #f5f5f5;
            opacity: 0.6;
        }
        
        .queue-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .queue-number {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.1rem;
        }
        
        .queue-name {
            color: #6c757d;
            font-size: 0.95rem;
        }
        
        .status-indicator {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .waiting-indicator {
            background: #ffc107;
            color: #000;
        }
        
        .called-indicator {
            background: #27ae60;
            color: #fff;
        }
        
        .completed-indicator {
            background: #95a5a6;
            color: #fff;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            opacity: 0.4;
            color: var(--primary-color);
        }
        
        .empty-state p {
            font-size: 1.1rem;
        }
        
        /* Footer */
        .footer-link {
            text-align: center;
            margin-top: 25px;
        }
        
        .footer-link a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 25px;
        }
        
        .footer-link a:hover {
            opacity: 1;
            background: rgba(255,255,255,0.1);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .app-header h1 {
                font-size: 1.6rem;
            }
            
            .app-header .logo {
                width: 70px;
                height: 70px;
                font-size: 28px;
            }
            
            .current-number {
                font-size: 80px;
            }
            
            .current-label {
                font-size: 0.9rem;
            }
            
            .card-body {
                padding: 20px;
            }
            
            .status-badge {
                padding: 10px 20px;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .current-number {
                font-size: 60px;
            }
            
            .queue-item {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .queue-info {
                flex-direction: column;
                gap: 5px;
            }
            
            .app-header h1 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="app-header">
            <div class="logo">
                <i class="fas fa-building"></i>
            </div>
            <h1>Sistem Antrian Online</h1>
            <p>Selamat Datang di Portal Antrian Perusahaan</p>
        </div>

        <!-- Main Card -->
        <div class="queue-card">
            <div class="card-header">
                <h4><i class="fas fa-clipboard-list me-2"></i>Informasi Antrian</h4>
            </div>
            
            <div class="card-body">
                <!-- Current Number Display -->
                <div class="current-section">
                    <div class="current-label">Nomor Antrian Saat Ini</div>
                    <div class="current-number" id="currentNumber">-</div>
                    <div class="current-customer" id="customerName"></div>
                </div>

                <!-- Status Badge -->
                <div class="status-section">
                    <span class="badge status-badge" id="statusBadge">
                        <i class="fas fa-clock"></i>
                        <span>Menunggu: <strong id="waitingCount">0</strong></span>
                    </span>
                </div>

                <!-- Queue List -->
                <div class="queue-list-section">
                    <h5 class="queue-list-title">
                        <i class="fas fa-list-ol"></i> Daftar Antrian
                    </h5>
                    <div class="queue-list" id="queueList">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Memuat data antrian...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Link -->
        <div class="footer-link">
            <a href="/admin/login">
                <i class="fas fa-user-shield"></i> Halaman Admin
            </a>
        </div>
        
        <div class="text-center mt-3 text-white-50 small">
            &copy; {{ date('Y') }} Sistem Antrian Online - All Rights Reserved
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
async function fetchQueues() {
    try {
        const response = await fetch('/api/queues');
        if (!response.ok) throw new Error('API error');

        const data = await response.json();

        const currentElement = document.getElementById('currentNumber');
        const customerNameElement = document.getElementById('customerName');
        const statusBadge = document.getElementById('statusBadge');
        const waitingCountElement = document.getElementById('waitingCount');
        const queueListElement = document.getElementById('queueList');

        // ===== DEFAULT SAFE VALUE =====
        const queues = Array.isArray(data.queues) ? data.queues : [];

        // ===== CURRENT QUEUE =====
        if (data.current_queue) {
            currentElement.textContent = data.current_queue.queue_number ?? '-';
            customerNameElement.textContent = data.current_queue.customer_name ?? '';
            statusBadge.className = 'badge status-badge waiting-badge';
            statusBadge.innerHTML =
                `<i class="fas fa-bell"></i> Dipanggil: <strong>${data.current_queue.queue_number}</strong>`;
        } else {
            currentElement.textContent = '-';
            customerNameElement.textContent = 'Tidak ada antrian aktif';
            statusBadge.className = 'badge status-badge no-queue-badge';
            statusBadge.innerHTML =
                `<i class="fas fa-clock"></i> Menunggu: <strong>${data.waiting_count ?? 0}</strong>`;
        }

        // ===== WAITING COUNT =====
        waitingCountElement.textContent = data.waiting_count ?? 0;

        // ===== QUEUE LIST =====
        if (queues.length === 0) {
            queueListElement.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <p>Tidak ada antrian saat ini</p>
                </div>
            `;
            return;
        }

        let html = '';

        queues.forEach(queue => {

    html += `
        <div class="queue-item">
            <div class="queue-info">
                <span class="queue-number">No. ${queue.queue_number ?? '-'}</span>
                ${queue.customer_name ? `<span class="queue-name">- ${queue.customer_name}</span>` : ''}
            </div>
        </div>
    `;
});

        queueListElement.innerHTML = html;

    } catch (error) {
    console.error('Fetch error:', error);
}
}

fetchQueues();
setInterval(fetchQueues, 3000);
</script>
</body>
</html>
